<?php

namespace Tests\Feature;

use App\Application\ImportMovieCatalog;
use Tests\TestCase;

class ProducerAwardIntervalsTest extends TestCase
{
    public function test_official_catalog_returns_the_extreme_intervals(): void
    {
        $this->app->make(ImportMovieCatalog::class)->replaceWith(
            base_path('database/data/Movielist.csv'),
        );

        $this->getJson('/api/producers/award-intervals')
            ->assertOk()
            ->assertExactJson([
                'min' => [
                    ['producer' => 'Joel Silver', 'interval' => 1, 'previousWin' => 1990, 'followingWin' => 1991],
                ],
                'max' => [
                    ['producer' => 'Matthew Vaughn', 'interval' => 13, 'previousWin' => 2002, 'followingWin' => 2015],
                ],
            ]);
    }
}
