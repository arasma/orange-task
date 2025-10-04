<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Console\ConfirmableTrait;
use Illuminate\Support\Facades\Process;

//use Spatie\Permission\Models\Role;

class InstallApp extends Command
{
    use ConfirmableTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:install {--demo}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install and init app';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (! $this->confirmToProceed()) {
            return 1;
        }

        if (! file_exists('.env')) {
            $this->info('Create .env file');
            copy('.env.example', '.env');
            $this->warn('The .env file has been created. Please run the command again.');

            return 0;
        }

        if (! env('APP_KEY')) {
            $this->info('Set the application key');
            $this->call('key:generate');
        }

        if (! file_exists('public/storage')) {
            $this->info('Create a symbolic link from "public/storage" to "storage/app/public"');
            $this->call('storage:link');
        }

        $result = Process::run('npm install')->throw();
        echo $result->output();
        echo $result->errorOutput();

        $result = Process::run('npm run build')->throw();
        echo $result->output();
        echo $result->errorOutput();

        if ($this->option('demo')) {
            $this->info('Create demo');

            $this->info('Refresh database');
            $this->call('migrate:refresh', [
                '--seed' => 1,
            ]);

            $this->call('db:seed', [
                '--class' => 'DemoData',
            ]);

            $this->info('Demo has been created.');
        } else {
            $this->info('Run the database migrations');
            $this->call('migrate');
        }

        $this->call('optimize:clear');

        return 0;
    }
}
