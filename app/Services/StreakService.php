<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;

class StreakService
{
    /**
     * Update the user's daily streak based on today's completion.
     *
     * Rules (Clarification Q2):
     * - Completing on the same calendar day as last_activity_date: no change.
     * - Completing the calendar day after last_activity_date: increment streak by 1.
     * - Completing after a gap of >1 day: reset streak to 1.
     * - First ever completion (null last_activity_date): set streak to 1.
     *
     * Saves user model but does not commit a transaction — callers wrap in DB::transaction.
     */
    public function update(User $user): void
    {
        $today = Carbon::today();

        if ($user->last_activity_date === null) {
            $user->current_streak = 1;
            $user->last_activity_date = $today;

            return;
        }

        $lastDate = Carbon::instance($user->last_activity_date)->startOfDay();

        if ($lastDate->isSameDay($today)) {
            // Same day — already counted; nothing to change.
            return;
        }

        if ($lastDate->copy()->addDay()->isSameDay($today)) {
            // Consecutive calendar day — extend streak.
            $user->current_streak++;
        } else {
            // Gap > 1 day — reset.
            $user->current_streak = 1;
        }

        $user->last_activity_date = $today;
    }
}
