<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminQuestionController extends Controller
{
    /**
     * Contract: GET /api/admin/questions → 200 { data: [ Question ] }
     * Admin response includes correct_index (FR-007 restriction applies only to public endpoints).
     */
    public function index(): JsonResponse
    {
        $questions = Question::with('game:id,title')->orderBy('game_id')->orderBy('sort_order')->get();

        return response()->json(['data' => $questions->makeVisible('correct_index')]);
    }

    /**
     * Contract: POST /api/admin/questions → 201 { data: Question }
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'game_id' => 'required|integer|exists:games,id',
            'text' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'correct_index' => 'required|integer|min:0',
            'points' => 'nullable|integer|min:0',
            'time_limit' => 'nullable|integer|min:1',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $this->validateCorrectIndex($validated['options'], $validated['correct_index']);

        $question = Question::create($validated);

        return response()->json(
            ['data' => $question->makeVisible('correct_index')],
            201
        );
    }

    /**
     * Contract: GET /api/admin/questions/{id} → 200 { data: Question }
     */
    public function show(int $id): JsonResponse
    {
        $question = Question::with('game:id,title')->findOrFail($id);

        return response()->json(['data' => $question->makeVisible('correct_index')]);
    }

    /**
     * Contract: PUT /api/admin/questions/{id} → 200 { data: Question }
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $question = Question::findOrFail($id);

        $validated = $request->validate([
            'game_id' => 'sometimes|required|integer|exists:games,id',
            'text' => 'sometimes|required|string',
            'options' => 'sometimes|required|array|min:2',
            'options.*' => 'required_with:options|string',
            'correct_index' => 'sometimes|required|integer|min:0',
            'points' => 'nullable|integer|min:0',
            'time_limit' => 'nullable|integer|min:1',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $options = $validated['options'] ?? $question->options;
        $correctIndex = $validated['correct_index'] ?? $question->correct_index;
        $this->validateCorrectIndex($options, $correctIndex);

        $question->update($validated);

        return response()->json(['data' => $question->fresh()->makeVisible('correct_index')]);
    }

    /**
     * Contract: DELETE /api/admin/questions/{id} → 200 { data: { deleted_id } }
     */
    public function destroy(int $id): JsonResponse
    {
        Question::findOrFail($id)->delete();

        return response()->json(['data' => ['deleted_id' => $id]]);
    }

    private function validateCorrectIndex(array $options, int $correctIndex): void
    {
        if ($correctIndex >= count($options)) {
            abort(422, 'correct_index must be less than the number of options.');
        }
    }
}
