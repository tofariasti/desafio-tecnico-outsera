<?php

namespace App\Domain\Awards;

final readonly class ProducerWin
{
    public function __construct(
        public string $name,
        public int $year,
        public int $movieId,
    ) {}
}
