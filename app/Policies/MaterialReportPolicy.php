<?php

namespace App\Policies;

use App\Models\MaterialReport;
use App\Models\User;

class MaterialReportPolicy
{
    public function handle(User $user, MaterialReport $report): bool
    {
        return $report->material !== null && $user->canModerateCourse($report->material->course_id);
    }
}
