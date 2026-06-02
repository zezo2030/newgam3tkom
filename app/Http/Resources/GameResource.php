<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GameResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'icon' => $this->icon,
            'points' => $this->points,
            'type' => $this->type,
            'type_label' => $this->type_label,
            'is_playable' => $this->is_playable,
        ];
    }
}
