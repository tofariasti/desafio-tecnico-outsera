<?php

namespace App\Providers;

use App\Application\PrepareMovieCatalog;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(PrepareMovieCatalog $catalog): void
    {
        if ($this->app->runningInConsole() && $this->isMigrationCommand()) {
            return;
        }

        $catalog->prepare();
    }

    private function isMigrationCommand(): bool
    {
        $command = $_SERVER['argv'][1] ?? '';

        return str_starts_with($command, 'migrate');
    }
}
