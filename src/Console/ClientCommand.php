<?php

namespace TarsierSso\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use TarsierSso\Models\SsoClient;

class ClientCommand extends Command
{
    protected $signature = 'tarsier:client
        {--name= : Nama aplikasi client}
        {--id= : Client ID unik (slug)}
        {--redirect= : Redirect URI callback (pisahkan dengan koma jika lebih dari satu)}
        {--sector= : Sector identifier untuk isolasi Pairwise ID (PPID)}
        {--no-dpop : Nonaktifkan kewajiban DPoP}
        {--no-pkce : Nonaktifkan kewajiban PKCE S256}';

    protected $description = 'Create or update a Zero-Trust OAuth 2.1 client for TarsierSSO';

    public function handle(): int
    {
        $clientModel = config('tarsier.client_model', SsoClient::class);

        if (! class_exists($clientModel)) {
            $this->components->error("Model [$clientModel] tidak ditemukan.");

            return self::FAILURE;
        }

        $name = $this->option('name') ?: $this->ask('Nama aplikasi client', 'My App');
        $defaultId = Str::slug((string) $name) ?: 'app-'.Str::lower(Str::random(6));
        $clientId = $this->option('id') ?: $this->ask('Client ID', $defaultId);
        $redirectInput = $this->option('redirect') ?: $this->ask('Redirect URI callback', 'http://localhost:3000/callback');

        $redirectUris = array_values(array_filter(array_map('trim', explode(',', (string) $redirectInput))));
        $defaultSector = parse_url($redirectUris[0] ?? '', PHP_URL_HOST) ?: 'localhost';
        $sector = $this->option('sector') ?: $this->ask('Sector identifier (untuk isolasi PPID)', $defaultSector);

        $requireDpop = ! $this->option('no-dpop');
        $requirePkce = ! $this->option('no-pkce');

        $client = $clientModel::updateOrCreate(
            ['client_id' => $clientId],
            [
                'name' => $name,
                'redirect_uris' => $redirectUris,
                'sector_identifier' => $sector,
                'require_dpop' => $requireDpop,
                'require_pkce' => $requirePkce,
                'is_active' => true,
            ]
        );

        $this->newLine();
        $this->components->info("Client [{$client->client_id}] berhasil disimpan.");
        $this->table(
            ['Field', 'Value'],
            [
                ['Name', $client->name],
                ['Client ID', $client->client_id],
                ['Redirect URIs', implode(', ', $client->redirect_uris ?? [])],
                ['Sector (PPID)', $client->sector_identifier],
                ['DPoP Required', $client->require_dpop ? 'Yes' : 'No'],
                ['PKCE S256 Required', $client->require_pkce ? 'Yes' : 'No'],
            ]
        );

        $this->newLine();
        $this->line('Tambahkan ke <fg=yellow>.env</> aplikasi client:');
        $this->line('  TARSIER_SSO_URL='.config('app.url', 'http://localhost:8090'));
        $this->line("  TARSIER_CLIENT_ID={$client->client_id}");
        $this->line('  TARSIER_REDIRECT_URI='.($redirectUris[0] ?? ''));
        $this->newLine();

        return self::SUCCESS;
    }
}
