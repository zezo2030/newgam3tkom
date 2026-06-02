<?php

namespace App\Http\Requests;

use App\Models\Game;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class SubmitGameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Auth is optional for submit (anonymous users allowed)
    }

    public function rules(): array
    {
        return [
            'answers' => ['required', 'array'],
            'answers.*.question_id' => ['required', 'integer'],
            'answers.*.selected_index' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /** Validate that every question_id in the payload belongs to the game (FR-009). */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $game = $this->route('game') ?? Game::find($this->route('id'));

            if (! $game) {
                return;
            }

            $validIds = $game->questions()->pluck('id')->all();
            $submitted = collect($this->input('answers', []))->pluck('question_id');

            foreach ($submitted as $qid) {
                if (! in_array((int) $qid, $validIds, true)) {
                    $v->errors()->add('answers', "Question ID {$qid} does not belong to this game.");
                }
            }
        });
    }
}
