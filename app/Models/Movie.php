<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['year', 'title', 'winner'])]
class Movie extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'winner' => 'boolean',
        ];
    }

    /**
     * @return BelongsToMany<Studio, $this>
     */
    public function studios(): BelongsToMany
    {
        return $this->belongsToMany(Studio::class);
    }

    /**
     * @return BelongsToMany<Producer, $this>
     */
    public function producers(): BelongsToMany
    {
        return $this->belongsToMany(Producer::class);
    }
}
