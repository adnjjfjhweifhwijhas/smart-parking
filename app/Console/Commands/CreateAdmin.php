<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Create an admin account';

    public function handle()
    {
        User::updateOrCreate(
            ['email' => 'admin@smartparking.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin12345'),
                'role' => 'admin',
            ]
        );

        $this->info('Admin created successfully!');
        
        return self::SUCCESS;
    }
}