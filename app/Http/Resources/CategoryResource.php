<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'icon' => $this->icon,
            'name' => $this->name,
            'color_from' => $this->color_from,
            'color_to' => $this->color_to,
            'badge' => $this->badge,
            'players_label' => $this->players_label,
        ];
    }
}
