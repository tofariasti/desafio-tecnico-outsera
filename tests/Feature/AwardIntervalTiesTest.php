<?php

namespace Tests\Feature;

use App\Application\ImportMovieCatalog;
use App\Models\Movie;
use Tests\TestCase;

class AwardIntervalTiesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app->make(ImportMovieCatalog::class)->replaceWith(
            base_path('tests/Fixtures/section-four.csv'),
        );
    }

    public function test_ties_list_every_producer_at_both_extremes(): void
    {
        $this->getJson('/api/producers/award-intervals')
            ->assertOk()
            ->assertExactJson([
                'min' => [
                    ['producer' => 'Duda', 'interval' => 1, 'previousWin' => 1980, 'followingWin' => 1981],
                    ['producer' => 'Bruno', 'interval' => 1, 'previousWin' => 1990, 'followingWin' => 1991],
                ],
                'max' => [
                    ['producer' => 'Eva', 'interval' => 19, 'previousWin' => 1980, 'followingWin' => 1999],
                    ['producer' => 'Bruno', 'interval' => 19, 'previousWin' => 1991, 'followingWin' => 2010],
                ],
            ]);
    }

    public function test_a_single_win_stays_out_of_both_lists(): void
    {
        $payload = $this->getJson('/api/producers/award-intervals')->assertOk()->json();
        $producers = array_column([...$payload['min'], ...$payload['max']], 'producer');

        $this->assertNotContains('Diana', $producers);
    }

    public function test_co_producers_keep_separate_histories(): void
    {
        $this->getJson('/api/producers/award-intervals')
            ->assertOk()
            ->assertJsonFragment([
                'producer' => 'Bruno',
                'interval' => 19,
                'previousWin' => 1991,
                'followingWin' => 2010,
            ]);

        $this->assertSame([2001, 2010], $this->winYears('Caio'));
        $this->assertSame([1990, 1991, 2010], $this->winYears('Bruno'));
    }

    public function test_three_wins_do_not_skip_the_middle_prize(): void
    {
        $payload = $this->getJson('/api/producers/award-intervals')->assertOk()->json();

        foreach ([...$payload['min'], ...$payload['max']] as $interval) {
            $this->assertNotSame(20, $interval['interval']);
            $this->assertNotSame('Ana', $interval['producer']);
        }

        $this->assertSame(19, $payload['max'][0]['interval']);
    }

    public function test_two_wins_in_the_same_year_have_interval_zero(): void
    {
        $this->app->make(ImportMovieCatalog::class)->replaceWith(
            base_path('tests/Fixtures/nilo.csv'),
        );

        $this->getJson('/api/producers/award-intervals')
            ->assertOk()
            ->assertExactJson([
                'min' => [
                    ['producer' => 'Nilo', 'interval' => 0, 'previousWin' => 2012, 'followingWin' => 2012],
                ],
                'max' => [
                    ['producer' => 'Nilo', 'interval' => 2, 'previousWin' => 2012, 'followingWin' => 2014],
                ],
            ]);
    }

    /**
     * @return list<int>
     */
    private function winYears(string $producer): array
    {
        return Movie::query()
            ->where('winner', true)
            ->whereHas('producers', fn ($query) => $query->where('name', $producer))
            ->orderBy('year')
            ->orderBy('id')
            ->pluck('year')
            ->map(fn ($year): int => (int) $year)
            ->all();
    }
}
