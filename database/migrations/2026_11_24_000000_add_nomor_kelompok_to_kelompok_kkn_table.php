<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelompok_kkn', function (Blueprint $table) {
            $table->unsignedInteger('nomor_kelompok')->nullable()->after('nama_kelompok');
        });

        // Backfill hanya untuk kelompok yang namanya sudah berformat
        // "Kelompok <nomor> - ..." (mis. gelombang KKN 23). Nama lama
        // yang tidak memakai format itu dibiarkan tanpa nomor.
        DB::table('kelompok_kkn')
            ->select('id', 'nama_kelompok')
            ->orderBy('id')
            ->get()
            ->each(function ($row) {
                if (preg_match('/^Kelompok\s+(\d+)\b/u', trim($row->nama_kelompok), $m)) {
                    DB::table('kelompok_kkn')
                        ->where('id', $row->id)
                        ->update(['nomor_kelompok' => (int) $m[1]]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('kelompok_kkn', function (Blueprint $table) {
            $table->dropColumn('nomor_kelompok');
        });
    }
};
