<?php

namespace App\Policies;

use App\Models\MaterialRequest;
use App\Models\User;

class MaterialRequestPolicy
{
    public function vote(User $user, MaterialRequest $request): bool
    {
        return $request->status === 'open' && $request->user_id !== $user->id;
    }

    /**
     * Siapa pun boleh memenuhi permintaan yang masih terbuka dengan menautkan materi yang sudah disetujui.
     */
    public function fulfill(User $user, MaterialRequest $request): bool
    {
        return $request->status === 'open';
    }

    public function close(User $user, MaterialRequest $request): bool
    {
        return $request->status === 'open'
            && ($request->user_id === $user->id || $user->canModerateCourse($request->course_id));
    }
}
