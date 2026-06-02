<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * correct_index is hidden on the Question model (FR-007) and therefore
 * never present in this resource's output on public GET responses.
 */
class QuestionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'text' => $this->text,
            'options' => $this->options,
            'points' => $this->points,
            'time_limit' => $this->time_limit,
        ];
    }
}
