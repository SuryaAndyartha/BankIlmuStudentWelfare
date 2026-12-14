<?php

namespace App\Policies;

use App\Models\Material;
use App\Models\User;

class MaterialPolicy
{
    /**
     * Materi yang disetujui bisa dilihat semua pengguna. Selain itu hanya pengunggah
     * dan moderator mata kuliahnya (admin selalu boleh).
     */
    public function view(User $user, Material $material): bool
    {
        if ($material->trashed()) {
            return $user->isAdmin();
        }

        return $material->isApproved()
            || $material->uploader_id === $user->id
            || $user->canModerateCourse($material->course_id);
    }

    public function create(User $user): bool
    {
        return $user->isActive();
    }

    /**
     * Mahasiswa hanya boleh mengubah materinya sendiri selama masih pending
     * (atau ditolak, supaya bisa diperbaiki lalu diajukan ulang).
     */
    public function update(User $user, Material $material): bool
    {
        if ($user->canModerateCourse($material->course_id)) {
            return true;
        }

        return $material->uploader_id === $user->id
            && in_array($material->status, [Material::STATUS_PENDING, Material::STATUS_REJECTED], true);
    }

    public function delete(User $user, Material $material): bool
    {
        return $this->update($user, $material);
    }

    public function moderate(User $user, Material $material): bool
    {
        return $user->canModerateCourse($material->course_id);
    }

    public function download(User $user, Material $material): bool
    {
        return $this->view($user, $material);
    }

    public function review(User $user, Material $material): bool
    {
        return $material->isApproved() && $material->uploader_id !== $user->id;
    }

    public function report(User $user, Material $material): bool
    {
        return $material->isApproved() && $material->uploader_id !== $user->id;
    }

    public function restore(User $user, Material $material): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Material $material): bool
    {
        return $user->isAdmin();
    }
}
