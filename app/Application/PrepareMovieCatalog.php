<?php

namespace App\Application;

use App\Models\Movie;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

final class PrepareMovieCatalog
{
    public function __construct(private readonly ImportMovieCatalog $importer) {}

    public function prepare(): void
    {
        if (! Schema::hasTable('movies')) {
            Artisan::call('migrate', ['--force' => true]);
        }

        if (Schema::hasTable('movies') && Movie::query()->doesntExist()) {
            $this->importer->import();
        }
    }
}
