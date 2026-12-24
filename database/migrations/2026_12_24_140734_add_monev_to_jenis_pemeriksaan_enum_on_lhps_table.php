<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE lhp
            MODIFY jenis_pemeriksaan
            ENUM('PKPT', 'PDTT', 'KASUS', 'KINERJA', 'KETAATAN', 'MONEV')
            NULL DEFAULT NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE lhp
            MODIFY jenis_pemeriksaan
            ENUM('PKPT', 'PDTT', 'KASUS', 'KINERJA', 'KETAATAN')
            NULL DEFAULT NULL
        ");
    }
};
