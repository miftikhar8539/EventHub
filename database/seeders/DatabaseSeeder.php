<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\DemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * No password lives in this file. The demo accounts use EVENTHUB_DEMO_PASSWORD,
 * or a random one that is printed once.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (config('eventhub.admin_email') && config('eventhub.admin_password')) {
            $admin = User::firstOrNew(['email' => config('eventhub.admin_email')], ['name' => 'Admin']);
            $admin->password = config('eventhub.admin_password');
            $admin->role = 'admin';
            $admin->is_approved = true;
            $admin->save();
        }

        $password = config('eventhub.demo_password') ?: Str::password(16, symbols: false);
        DemoData::reset($password);

        if (! config('eventhub.demo_password')) {
            $this->command?->info("Demo accounts: organiser@eventhub.test and guest@eventhub.test, password {$password}");
        }
    }
}
