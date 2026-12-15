<?php

namespace App\Infrastructure\Csv;

use RuntimeException;

final class MovieCsvReader
{
    /**
     * @return list<array{year: int, title: string, studios: list<string>, producers: string, winner: bool}>
     */
    public function read(string $path): array
    {
        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RuntimeException("Unable to open the movie CSV at [{$path}].");
        }

        try {
            $header = fgetcsv($handle, 0, ';', '"', '\\');

            if (! is_array($header)) {
                throw new RuntimeException("The movie CSV at [{$path}] has no header.");
            }

            $columns = $this->columns($header);
            $rows = [];

            while (($line = fgetcsv($handle, 0, ';', '"', '\\')) !== false) {
                if ($line === [null] || $line === []) {
                    continue;
                }

                $rows[] = [
                    'year' => (int) trim((string) ($line[$columns['year']] ?? '')),
                    'title' => trim((string) ($line[$columns['title']] ?? '')),
                    'studios' => $this->studios((string) ($line[$columns['studios']] ?? '')),
                    'producers' => trim((string) ($line[$columns['producers']] ?? '')),
                    'winner' => strtolower(trim((string) ($line[$columns['winner']] ?? ''))) === 'yes',
                ];
            }

            return $rows;
        } finally {
            fclose($handle);
        }
    }

    /**
     * @param  list<string|null>  $header
     * @return array<string, int>
     */
    private function columns(array $header): array
    {
        $columns = [];

        foreach ($header as $index => $name) {
            $columns[strtolower(trim((string) $name))] = $index;
        }

        foreach (['year', 'title', 'studios', 'producers', 'winner'] as $required) {
            if (! array_key_exists($required, $columns)) {
                throw new RuntimeException("The movie CSV is missing the [{$required}] column.");
            }
        }

        return $columns;
    }

    /**
     * @return list<string>
     */
    private function studios(string $raw): array
    {
        $parts = preg_split('/\s*,\s*/', $raw, -1, PREG_SPLIT_NO_EMPTY);

        if ($parts === false) {
            return [];
        }

        $names = [];

        foreach ($parts as $part) {
            $name = trim($part);

            if ($name !== '') {
                $names[] = $name;
            }
        }

        return array_values(array_unique($names));
    }
}
