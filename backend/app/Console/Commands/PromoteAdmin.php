<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class PromoteAdmin extends Command
{
    protected $signature = 'admin:promote {email}';

    protected $description = 'Promote an existing user account to admin access.';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('No user found with that email address.');

            return self::FAILURE;
        }

        $user->update(['is_admin' => true]);

        $this->info($user->email . ' can now access the admin panel.');

        return self::SUCCESS;
    }
}
