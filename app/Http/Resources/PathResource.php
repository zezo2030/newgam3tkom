<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PathResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'label' => $this->label,
            'emoji' => $this->emoji,
            'brand_colors' => [
                'a' => $this->brand_color_a,
                'b' => $this->brand_color_b,
                'c' => $this->brand_color_c,
            ],
            'title' => $this->title,
            'intro' => $this->intro,
            'popular' => $this->popular ?? [],
            'steps' => $this->steps ?? [],
        ];
    }
}
