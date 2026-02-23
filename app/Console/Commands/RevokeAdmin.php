<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class RevokeAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:revoke-admin {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Revoke admin access from a user by email';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = $this->argument('email');

        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User with email '{$email}' not found.");
            return self::FAILURE;
        }

        if (!$user->is_admin) {
            $this->info("User '{$email}' is not an admin.");
            return self::SUCCESS;
        }

        $user->update(['is_admin' => false]);

        $this->info("Admin access has been revoked from user '{$email}'.");
        return self::SUCCESS;
    }
}

