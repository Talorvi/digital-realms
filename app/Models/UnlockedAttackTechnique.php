<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UnlockedAttackTechnique extends Model
{
    use HasFactory;

    protected $table = 'unlocked_attack_techniques';

    protected $fillable = [
        'user_id',
        'attack_technique_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function attackTechnique(): BelongsTo
    {
        return $this->belongsTo(AttackTechnique::class);
    }
}
