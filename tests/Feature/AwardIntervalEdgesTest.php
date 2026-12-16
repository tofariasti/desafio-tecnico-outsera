<?php

namespace Tests\Feature;

use App\Application\ImportMovieCatalog;
use App\Models\Producer;
use Tests\TestCase;

class AwardIntervalEdgesTest extends TestCase
{
    public function test_a_different_csv_changes_the_result(): void
    {
        $this->replaceCatalog('tests/Fixtures/other-catalog.csv');

        $this->getJson('/api/producers/award-intervals')
            ->assertOk()
            ->assertExactJson([
                'min' => [
                    ['producer' => 'Zelda Fontes', 'interval' => 5, 'previousWin' => 2000, 'followingWin' => 2005],
                ],
                'max' => [
                    ['producer' => 'Zelda Fontes', 'interval' => 5, 'previousWin' => 2000, 'followingWin' => 2005],
                ],
            ]);
    }

    public function test_a_catalog_without_pairs_returns_empty_lists(): void
    {
        $this->replaceCatalog('tests/Fixtures/single-wins.csv');

        $this->getJson('/api/producers/award-intervals')
            ->assertOk()
            ->assertExactJson([
                'min' => [],
                'max' => [],
            ]);
    }

    public function test_comma_and_does_not_invent_a_producer(): void
    {
        $this->replaceCatalog('tests/Fixtures/comma-and.csv');

        $this->getJson('/api/producers/award-intervals')
            ->assertOk()
            ->assertExactJson([
                'min' => [
                    ['producer' => 'Otto Campos', 'interval' => 10, 'previousWin' => 1990, 'followingWin' => 2000],
                ],
                'max' => [
                    ['producer' => 'Otto Campos', 'interval' => 10, 'previousWin' => 1990, 'followingWin' => 2000],
                ],
            ]);

        $this->assertTrue(Producer::query()->where('name', 'Otto Campos')->exists());
        $this->assertTrue(Producer::query()->where('name', 'Lia Pires')->exists());
        $this->assertFalse(Producer::query()->where('name', 'and Otto Campos')->exists());
    }

    private function replaceCatalog(string $path): void
    {
        $this->app->make(ImportMovieCatalog::class)->replaceWith(base_path($path));
    }
}
