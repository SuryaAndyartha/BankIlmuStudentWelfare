<?php

namespace App\Support;

use App\Models\Course;
use App\Models\User;

/**
 * Siapa yang boleh melihat nama asli di balik konten anonim:
 * pemiliknya sendiri, admin, dan moderator mata kuliah terkait.
 */
class Identity
{
    public static function visibleTo(?User $viewer, ?User $author, bool $anonymous, ?Course $course = null): bool
    {
        if (! $anonymous) {
            return true;
        }
        if (! $viewer || ! $author) {
            return false;
        }
        if ($viewer->id === $author->id || $viewer->isAdmin()) {
            return true;
        }

        return $course !== null && $viewer->isModerator() && in_array($course->id, $viewer->moderatedCourseIds(), true);
    }
}
