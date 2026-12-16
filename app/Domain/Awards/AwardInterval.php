<?php

namespace App\Domain\Awards;

final readonly class AwardInterval
{
    public function __construct(
        public string $producer,
        public int $interval,
        public int $previousWin,
        public int $followingWin,
    ) {}
}
