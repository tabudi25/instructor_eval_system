<?php

namespace App\Support;

use App\Models\Evaluation;

/**
 * Central helpers for evaluation pipeline flags (Guidance → Admin → Dean → Teacher).
 */
class EvaluationWorkflow
{
    public static function markAllSubmittedForwardedToAdmin(): int
    {
        return Evaluation::query()
            ->where('submitted', true)
            ->update(['forwarded_to_admin' => true]);
    }

    public static function markAdminForwardedToDeans(): int
    {
        return Evaluation::query()
            ->where('submitted', true)
            ->where('forwarded_to_admin', true)
            ->update(['forwarded_to_dean' => true]);
    }

    public static function teacherCanViewResult(Evaluation $evaluation): bool
    {
        if (!$evaluation->submitted) {
            return false;
        }

        return $evaluation->forwarded_to_teacher || $evaluation->sent_to_teacher;
    }
}
