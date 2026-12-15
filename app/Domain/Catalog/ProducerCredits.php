<?php

namespace App\Domain\Catalog;

final class ProducerCredits
{
    /**
     * ", and" entra junto: a vírgula sozinha deixaria um produtor "and Tom Hooper".
     *
     * @return list<string>
     */
    public function split(string $raw): array
    {
        $parts = preg_split('/\s*,\s*and\s*|\s+and\s+|\s*,\s*/', $raw, -1, PREG_SPLIT_NO_EMPTY);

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
