<?php

namespace App\Support;

use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Mengirim notifikasi di dalam aplikasi.
 */
class Notifier
{
    /**
     * @param  User|int|iterable<User|int>  $users
     */
    public static function send(User|int|iterable $users, string $type, string $message, ?string $link = null): void
    {
        $ids = Collection::wrap(is_iterable($users) ? $users : [$users])
            ->map(fn ($u) => $u instanceof User ? $u->id : (int) $u)
            ->unique()
            ->filter();

        $now = now();
        $rows = $ids->map(fn ($id) => [
            'user_id' => $id,
            'type' => $type,
            'message' => mb_strimwidth($message, 0, 255, '…'),
            'link' => $link,
            'created_at' => $now,
            'updated_at' => $now,
        ])->values()->all();

        if ($rows) {
            AppNotification::insert($rows);
        }
    }
}
