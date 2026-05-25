<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetAdmin extends Command
{
    protected $signature = 'user:set-admin {email}';
    protected $description = 'Set a user as admin';

    public function handle()
    {
        $email = $this->argument('email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("User dengan email $email tidak ditemukan.");
            return 1;
        }

        $user->is_admin = true;
        $user->save();

        $this->info("✅ User $email sudah di-set sebagai admin!");
        return 0;
    }
}
