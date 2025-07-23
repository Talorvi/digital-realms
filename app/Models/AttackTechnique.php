<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AttackTechnique extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'power',
        'accuracy',
        'energy_cost',
        'type',
    ];

    public function digimons(): BelongsToMany
    {
        return $this->belongsToMany(Digimon::class)
            ->withPivot('required_level')
            ->withTimestamps();
    }
}
