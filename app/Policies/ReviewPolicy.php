<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function delete(User $user, Review $review): bool
    {
        return $review->user_id === $user->id || $user->canModerateCourse($review->material->course_id);
    }
}
