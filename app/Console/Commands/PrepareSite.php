<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

/** Runs on every Vercel build: new tables first, then the first accounts and sample events. */
class PrepareSite extends Command
{
    protected $signature = 'eventhub:prepare';

    protected $description = 'Update the tables and fill an empty database';

    public function handle(): int
    {
        $connection = config('database.default');
        if ($connection === 'pgsql' && ! config('database.connections.pgsql.url')) {
            $this->warn('No database is connected yet, so nothing was changed.');

            return self::SUCCESS;
        }

        if ($this->call('migrate', ['--force' => true]) !== self::SUCCESS) {
            return self::FAILURE;
        }

        $adminMissing = config('eventhub.admin_email') && config('eventhub.admin_password')
            && User::where('role', 'admin')->doesntExist();

        return $adminMissing || User::doesntExist()
            ? $this->call('db:seed', ['--force' => true])
            : self::SUCCESS;
    }
}
