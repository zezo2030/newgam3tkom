<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameRoom extends Model
{
    protected $fillable = [
        'game_id',
        'code',
        'status',
        'current_question_index',
        'started_at',
        'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'current_question_index' => 'integer',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(GameRoomParticipant::class)->orderByDesc('score')->orderBy('joined_at');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(GameRoomAnswer::class);
    }
}
