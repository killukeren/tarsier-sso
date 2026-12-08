<?php

namespace TarsierSso\Console;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class UserCommand extends Command
{
    protected $signature = 'tarsier:user
        {--name= : Nama lengkap user}
        {--email= : Alamat email user}
        {--password= : Password user}';

    protected $description = 'Create or update a user account for TarsierSSO';

    public function handle(): int
    {
        $userModel = config('tarsier.user_model', User::class);

        if (! class_exists($userModel)) {
            $this->components->error("Model [$userModel] tidak ditemukan.");

            return self::FAILURE;
        }

        $name = $this->option('name') ?: $this->ask('Nama lengkap', 'Tarsier User');
        $email = $this->option('email') ?: $this->ask('Email');
        $password = $this->option('password') ?: $this->secret('Password');

        if (! $email || ! $password) {
            $this->components->error('Email dan password wajib diisi.');

            return self::FAILURE;
        }

        $user = $userModel::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make((string) $password),
            ]
        );

        $this->components->info("User [{$user->email}] berhasil disimpan dan siap digunakan untuk login SSO.");

        return self::SUCCESS;
    }
}
