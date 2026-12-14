<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pilihan tampil anonim. Nama asli tetap tersimpan; yang disembunyikan hanya tampilannya
 * untuk mahasiswa lain (pemilik, moderator mata kuliah, dan admin tetap melihat nama).
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['materials' => 'uploader_id', 'material_requests' => 'user_id', 'reviews' => 'user_id'] as $table => $after) {
            Schema::table($table, function (Blueprint $t) use ($after) {
                $t->boolean('is_anonymous')->default(false)->after($after);
            });
        }

        Schema::table('users', function (Blueprint $t) {
            $t->boolean('anonymous_by_default')->default(false)->after('status');
            $t->boolean('hide_from_leaderboard')->default(false)->after('anonymous_by_default');
        });
    }

    public function down(): void
    {
        foreach (['materials', 'material_requests', 'reviews'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn('is_anonymous'));
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['anonymous_by_default', 'hide_from_leaderboard']));
    }
};
