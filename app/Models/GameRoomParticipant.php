<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameRoomParticipant extends Model
{
    protected $fillable = [
        'game_room_id',
        'user_id',
        'name',
        'score',
        'answered_count',
        'joined_at',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'answered_count' => 'integer',
            'joined_at' => 'datetime',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(GameRoom::class, 'game_room_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(GameRoomAnswer::class);
    }
}
