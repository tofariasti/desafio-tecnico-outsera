<?php

namespace App\Application;

use App\Domain\Catalog\ProducerCredits;
use App\Infrastructure\Csv\MovieCsvReader;
use App\Models\Movie;
use App\Models\Producer;
use App\Models\Studio;
use Illuminate\Support\Facades\DB;

final class ImportMovieCatalog
{
    public function __construct(
        private readonly MovieCsvReader $reader,
        private readonly ProducerCredits $credits,
    ) {}

    public function import(?string $path = null): void
    {
        $rows = $this->reader->read($this->resolvePath($path));

        DB::transaction(function () use ($rows): void {
            foreach ($rows as $row) {
                $movie = Movie::query()->create([
                    'year' => $row['year'],
                    'title' => $row['title'],
                    'winner' => $row['winner'],
                ]);

                $movie->studios()->sync($this->ids(Studio::class, $row['studios']));
                $movie->producers()->sync($this->ids(Producer::class, $this->credits->split($row['producers'])));
            }
        });
    }

    public function replaceWith(string $path): void
    {
        DB::transaction(function () use ($path): void {
            DB::table('movie_producer')->delete();
            DB::table('movie_studio')->delete();
            Movie::query()->delete();
            Producer::query()->delete();
            Studio::query()->delete();

            $this->import($path);
        });
    }

    /**
     * @param  class-string<Studio|Producer>  $model
     * @param  list<string>  $names
     * @return list<int>
     */
    private function ids(string $model, array $names): array
    {
        $ids = [];

        foreach ($names as $name) {
            $ids[] = $model::query()->firstOrCreate(['name' => $name])->getKey();
        }

        return array_values(array_unique($ids));
    }

    private function resolvePath(?string $path): string
    {
        $path ??= (string) config('movies.csv_path');

        if ($path === '' || str_starts_with($path, DIRECTORY_SEPARATOR)) {
            return $path;
        }

        return base_path($path);
    }
}
