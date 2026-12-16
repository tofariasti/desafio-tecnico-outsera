<?php

namespace App\Application;

use App\Domain\Awards\AwardInterval;
use App\Domain\Awards\ConsecutiveAwardIntervals;
use App\Domain\Awards\ProducerWin;
use App\Models\Movie;

final class ListProducerAwardIntervals
{
    public function __construct(private readonly ConsecutiveAwardIntervals $intervals) {}

    /**
     * @return array{min: list<array{producer: string, interval: int, previousWin: int, followingWin: int}>, max: list<array{producer: string, interval: int, previousWin: int, followingWin: int}>}
     */
    public function list(): array
    {
        $wins = Movie::query()
            ->join('movie_producer', 'movies.id', '=', 'movie_producer.movie_id')
            ->join('producers', 'producers.id', '=', 'movie_producer.producer_id')
            ->where('movies.winner', true)
            ->orderBy('producers.name')
            ->orderBy('movies.year')
            ->orderBy('movies.id')
            ->get([
                'producers.name as producer_name',
                'movies.year as win_year',
                'movies.id as movie_id',
            ])
            ->map(fn (Movie $movie): ProducerWin => new ProducerWin(
                name: (string) $movie->getAttribute('producer_name'),
                year: (int) $movie->getAttribute('win_year'),
                movieId: (int) $movie->getAttribute('movie_id'),
            ))
            ->all();

        $result = $this->intervals->calculate($wins);

        return [
            'min' => $this->present($result['min']),
            'max' => $this->present($result['max']),
        ];
    }

    /**
     * @param  list<AwardInterval>  $intervals
     * @return list<array{producer: string, interval: int, previousWin: int, followingWin: int}>
     */
    private function present(array $intervals): array
    {
        return array_map(fn (AwardInterval $interval): array => [
            'producer' => $interval->producer,
            'interval' => $interval->interval,
            'previousWin' => $interval->previousWin,
            'followingWin' => $interval->followingWin,
        ], $intervals);
    }
}
