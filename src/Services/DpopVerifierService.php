<?php

namespace TarsierSso\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class DpopVerifierService
{
    /**
     * Verify a DPoP proof JWT (RFC 9449) and return its RFC 7638 JWK thumbprint (jkt).
     */
    public function verify(Request $request, ?string $accessToken = null): string
    {
        $proof = $request->header('DPoP');
        if (! is_string($proof) || $proof === '') {
            throw new RuntimeException('Missing DPoP proof header.');
        }

        $parts = explode('.', $proof);
        if (count($parts) !== 3) {
            throw new RuntimeException('Malformed DPoP JWT.');
        }

        [$headerB64, $payloadB64, $sigB64] = $parts;
        $header = $this->decodeJson($headerB64, 'header');
        $payload = $this->decodeJson($payloadB64, 'payload');

        if (($header['typ'] ?? null) !== 'dpop+jwt') {
            throw new RuntimeException('Invalid DPoP typ header.');
        }

        $alg = $header['alg'] ?? '';
        if (! in_array($alg, ['ES256', 'RS256'], true)) {
            throw new RuntimeException('Unsupported DPoP algorithm.');
        }

        $jwk = $header['jwk'] ?? null;
        if (! is_array($jwk)) {
            throw new RuntimeException('Missing JWK in DPoP header.');
        }

        $this->verifySignature("{$headerB64}.{$payloadB64}", $sigB64, $jwk, $alg);
        $this->verifyClaims($payload, $request, $accessToken);

        return $this->computeThumbprint($jwk);
    }

    private function verifyClaims(array $payload, Request $request, ?string $accessToken): void
    {
        $jti = $payload['jti'] ?? null;
        $htm = $payload['htm'] ?? null;
        $htu = $payload['htu'] ?? null;
        $iat = $payload['iat'] ?? null;

        if (! is_string($jti) || $jti === '') {
            throw new RuntimeException('Missing DPoP jti.');
        }

        if (strtoupper((string) $htm) !== strtoupper($request->method())) {
            throw new RuntimeException('DPoP htm mismatch.');
        }

        $expectedHtu = $request->getSchemeAndHttpHost().$request->getPathInfo();
        if ($htu !== $expectedHtu) {
            throw new RuntimeException('DPoP htu mismatch.');
        }

        if (! is_int($iat) || abs(time() - $iat) > 60) {
            throw new RuntimeException('DPoP iat expired or outside clock skew.');
        }

        if ($accessToken !== null) {
            $expectedAth = $this->base64UrlEncode(hash('sha256', $accessToken, true));
            if (($payload['ath'] ?? null) !== $expectedAth) {
                throw new RuntimeException('DPoP ath mismatch.');
            }
        }

        if (! Cache::add("dpop:jti:{$jti}", 1, 120)) {
            throw new RuntimeException('DPoP jti replay detected.');
        }
    }

    private function verifySignature(string $signingInput, string $sigB64, array $jwk, string $alg): void
    {
        $pem = $this->jwkToPem($jwk, $alg);
        $rawSig = $this->base64UrlDecode($sigB64);

        if ($alg === 'ES256') {
            // Convert raw R||S (64 bytes) to ASN.1 DER for OpenSSL
            if (strlen($rawSig) === 64) {
                $rawSig = $this->rawEcdsaToDer($rawSig);
            }
        }

        $ok = openssl_verify($signingInput, $rawSig, $pem, OPENSSL_ALGO_SHA256);
        if ($ok !== 1) {
            throw new RuntimeException('Invalid DPoP signature.');
        }
    }

    public function computeThumbprint(array $jwk): string
    {
        $kty = $jwk['kty'] ?? '';
        $canonical = match ($kty) {
            'EC' => ['crv' => $jwk['crv'] ?? '', 'kty' => 'EC', 'x' => $jwk['x'] ?? '', 'y' => $jwk['y'] ?? ''],
            'RSA' => ['e' => $jwk['e'] ?? '', 'kty' => 'RSA', 'n' => $jwk['n'] ?? ''],
            default => throw new RuntimeException('Unsupported JWK kty.'),
        };

        $json = json_encode($canonical, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

        return $this->base64UrlEncode(hash('sha256', $json, true));
    }

    private function jwkToPem(array $jwk, string $alg): string
    {
        if ($alg === 'ES256' && ($jwk['kty'] ?? '') === 'EC' && ($jwk['crv'] ?? '') === 'P-256') {
            $x = str_pad($this->base64UrlDecode((string) ($jwk['x'] ?? '')), 32, "\x00", STR_PAD_LEFT);
            $y = str_pad($this->base64UrlDecode((string) ($jwk['y'] ?? '')), 32, "\x00", STR_PAD_LEFT);
            $ecPoint = "\x04".$x.$y;

            // SubjectPublicKeyInfo ASN.1 header for EC P-256 (prime256v1)
            $derHeader = hex2bin('3059301306072a8648ce3d020106082a8648ce3d030107034200');
            $der = $derHeader.$ecPoint;

            return "-----BEGIN PUBLIC KEY-----\n".chunk_split(base64_encode($der), 64, "\n")."-----END PUBLIC KEY-----\n";
        }

        if ($alg === 'RS256' && ($jwk['kty'] ?? '') === 'RSA') {
            $n = $this->asn1Integer($this->base64UrlDecode((string) ($jwk['n'] ?? '')));
            $e = $this->asn1Integer($this->base64UrlDecode((string) ($jwk['e'] ?? '')));
            $rsaPub = $this->asn1Sequence($n.$e);
            $algId = hex2bin('300d06092a864886f70d0101010500');
            $bitString = "\x03".$this->asn1Length(strlen($rsaPub) + 1)."\x00".$rsaPub;
            $der = $this->asn1Sequence($algId.$bitString);

            return "-----BEGIN PUBLIC KEY-----\n".chunk_split(base64_encode($der), 64, "\n")."-----END PUBLIC KEY-----\n";
        }

        throw new RuntimeException('JWK does not match algorithm.');
    }

    private function rawEcdsaToDer(string $raw): string
    {
        $r = $this->asn1Integer(substr($raw, 0, 32));
        $s = $this->asn1Integer(substr($raw, 32, 32));

        return $this->asn1Sequence($r.$s);
    }

    private function asn1Integer(string $bytes): string
    {
        $bytes = ltrim($bytes, "\x00");
        if ($bytes === '' || (ord($bytes[0]) & 0x80) !== 0) {
            $bytes = "\x00".$bytes;
        }

        return "\x02".$this->asn1Length(strlen($bytes)).$bytes;
    }

    private function asn1Sequence(string $bytes): string
    {
        return "\x30".$this->asn1Length(strlen($bytes)).$bytes;
    }

    private function asn1Length(int $len): string
    {
        if ($len < 0x80) {
            return chr($len);
        }
        $temp = '';
        while ($len > 0) {
            $temp = chr($len & 0xFF).$temp;
            $len >>= 8;
        }

        return chr(0x80 | strlen($temp)).$temp;
    }

    private function decodeJson(string $b64, string $part): array
    {
        $decoded = json_decode($this->base64UrlDecode($b64), true);
        if (! is_array($decoded)) {
            throw new RuntimeException("Invalid DPoP {$part} JSON.");
        }

        return $decoded;
    }

    private function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder !== 0) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        $decoded = base64_decode(strtr($data, '-_', '+/'), true);
        if ($decoded === false) {
            throw new RuntimeException('Invalid base64url encoding.');
        }

        return $decoded;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
