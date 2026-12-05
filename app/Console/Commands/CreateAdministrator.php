<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

#[Signature('admin:create {--name=} {--email=}')]
#[Description('Create an administrator account without storing credentials in source code')]
class CreateAdministrator extends Command
{
    public function handle(): int
    {
        $name = $this->option('name') ?: text('Administrator name', required: true);
        $email = $this->option('email') ?: text('Administrator email', required: true);

        $validator = Validator::make(
            ['name' => $name, 'email' => $email],
            ['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', 'unique:users,email']],
        );

        if ($validator->fails()) {
            $this->components->error($validator->errors()->first());

            return self::FAILURE;
        }

        $firstPassword = password('Password (minimum 12 characters)', required: true);
        $confirmedPassword = password('Confirm password', required: true);

        if (strlen($firstPassword) < 12 || ! hash_equals($firstPassword, $confirmedPassword)) {
            $this->components->error('Password harus minimal 12 karakter dan kedua input harus sama.');

            return self::FAILURE;
        }

        User::query()->create([
            'name' => $name,
            'email' => Str::lower($email),
            'password' => Hash::make($firstPassword),
            'is_admin' => true,
        ]);

        $this->components->info('Akun administrator berhasil dibuat.');

        return self::SUCCESS;
    }
}
