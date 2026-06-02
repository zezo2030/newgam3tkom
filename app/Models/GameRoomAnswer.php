<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameRoomAnswer extends Model
{
    protected $fillable = [
        'game_room_id',
        'game_room_participant_id',
        'question_id',
        'selected_index',
        'is_correct',
        'points_awarded',
    ];

    protected function casts(): array
    {
        return [
            'selected_index' => 'integer',
            'is_correct' => 'boolean',
            'points_awarded' => 'integer',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(GameRoom::class, 'game_room_id');
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(GameRoomParticipant::class, 'game_room_participant_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
