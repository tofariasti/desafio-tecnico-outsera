<?php

namespace App\Domain\Awards;

final class ConsecutiveAwardIntervals
{
    /**
     * @param  list<ProducerWin>  $wins
     * @return array{min: list<AwardInterval>, max: list<AwardInterval>}
     */
    public function calculate(array $wins): array
    {
        $intervals = $this->intervals($wins);

        if ($intervals === []) {
            return ['min' => [], 'max' => []];
        }

        $smallest = min(array_map(fn (AwardInterval $interval): int => $interval->interval, $intervals));
        $largest = max(array_map(fn (AwardInterval $interval): int => $interval->interval, $intervals));

        return [
            'min' => $this->sorted(array_values(array_filter(
                $intervals,
                fn (AwardInterval $interval): bool => $interval->interval === $smallest,
            ))),
            'max' => $this->sorted(array_values(array_filter(
                $intervals,
                fn (AwardInterval $interval): bool => $interval->interval === $largest,
            ))),
        ];
    }

    /**
     * @param  list<ProducerWin>  $wins
     * @return list<AwardInterval>
     */
    private function intervals(array $wins): array
    {
        $groups = [];

        foreach ($wins as $win) {
            $groups[$win->name][] = $win;
        }

        $intervals = [];

        foreach ($groups as $producerWins) {
            $count = count($producerWins);

            // O intervalo é entre vitórias vizinhas, não da primeira à última.
            for ($index = 0; $index < $count - 1; $index++) {
                $previous = $producerWins[$index];
                $following = $producerWins[$index + 1];

                $intervals[] = new AwardInterval(
                    producer: $previous->name,
                    interval: $following->year - $previous->year,
                    previousWin: $previous->year,
                    followingWin: $following->year,
                );
            }
        }

        return $intervals;
    }

    /**
     * @param  list<AwardInterval>  $intervals
     * @return list<AwardInterval>
     */
    private function sorted(array $intervals): array
    {
        usort(
            $intervals,
            fn (AwardInterval $left, AwardInterval $right): int => $left->previousWin <=> $right->previousWin
                ?: $left->producer <=> $right->producer,
        );

        return $intervals;
    }
}
