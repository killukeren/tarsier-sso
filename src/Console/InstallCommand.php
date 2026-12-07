<?php

namespace TarsierSso\Console;

use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'tarsier:install
        {--force : Timpa file konfigurasi yang sudah ada}
        {--migrate : Langsung jalankan php artisan migrate tanpa konfirmasi}
        {--idle-timeout= : Batas waktu idle (menit) sebelum auto logout, 0 untuk nonaktif}';

    protected $description = 'Install TarsierSSO configuration and prepare the Zero-Trust SSO server';

    public function handle(): int
    {
        $this->components->info('Installing TarsierSSO...');

        $this->call('vendor:publish', [
            '--tag' => 'tarsier-config',
            '--force' => (bool) $this->option('force'),
        ]);

        $this->call('vendor:publish', [
            '--tag' => 'tarsier-assets',
            '--force' => true,
        ]);

        $idleTimeout = $this->option('idle-timeout');
        if ($idleTimeout === null && $this->input->isInteractive()) {
            $idleTimeout = $this->ask('Auto logout jika tidak ada aktivitas (menit, 0 = nonaktif)', '15');
        }

        if ($idleTimeout !== null) {
            $minutes = max(0, (int) $idleTimeout);
            $this->writeEnv('TARSIER_IDLE_TIMEOUT_MINUTES', (string) $minutes);
            $this->components->info("Idle auto-logout diset ke {$minutes} menit.");
        }

        if ($this->option('migrate') || ($this->input->isInteractive() && $this->components->confirm('Jalankan database migration sekarang?', true))) {
            $this->call('migrate');
        }

        $this->newLine();
        $this->components->info('TarsierSSO siap digunakan.');
        $this->line('  Buat OAuth client pertama dengan:');
        $this->line('  <fg=yellow>php artisan tarsier:client</>');
        $this->newLine();

        return self::SUCCESS;
    }

    private function writeEnv(string $key, string $value): void
    {
        $envPath = base_path('.env');
        if (! file_exists($envPath)) {
            return;
        }

        $content = (string) file_get_contents($envPath);
        $line = "{$key}={$value}";

        if (preg_match("/^{$key}=.*/m", $content)) {
            $content = (string) preg_replace("/^{$key}=.*/m", $line, $content);
        } else {
            $content = rtrim($content).PHP_EOL.$line.PHP_EOL;
        }

        file_put_contents($envPath, $content);
    }
}
