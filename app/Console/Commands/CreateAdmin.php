<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create-admin {email?} {password?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user with email and password';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // Get email from argument or ask
        $email = $this->argument('email') ?? $this->ask('Enter admin email');

        // Validate email
        $validator = Validator::make(['email' => $email], [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            $this->error('Invalid email format.');
            return self::FAILURE;
        }

        // Check if user already exists
        if (User::where('email', $email)->exists()) {
            $this->error("User with email '{$email}' already exists.");

            if ($this->confirm('Would you like to make this user an admin instead?', true)) {
                $user = User::where('email', $email)->first();
                $user->update(['is_admin' => true]);
                $this->info("User '{$email}' has been granted admin access.");
                return self::SUCCESS;
            }

            return self::FAILURE;
        }

        // Get password from argument or ask
        $password = $this->argument('password') ?? $this->secret('Enter password');

        // Validate password length
        if (strlen($password) < 8) {
            $this->error('Password must be at least 8 characters long.');
            return self::FAILURE;
        }

        // Confirm password if not provided as argument
        if (!$this->argument('password')) {
            $passwordConfirm = $this->secret('Confirm password');

            if ($password !== $passwordConfirm) {
                $this->error('Passwords do not match.');
                return self::FAILURE;
            }
        }

        // Get name
        $name = $this->ask('Enter admin name', 'Admin User');

        // Create admin user
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'is_admin' => true,
        ]);

        $this->info("Admin user '{$email}' has been created successfully!");
        $this->line('');
        $this->line('User Details:');
        $this->table(
            ['Field', 'Value'],
            [
                ['Name', $user->name],
                ['Email', $user->email],
                ['Admin', $user->is_admin ? 'Yes' : 'No'],
                ['Created', $user->created_at->format('Y-m-d H:i:s')],
            ]
        );

        return self::SUCCESS;
    }
}

