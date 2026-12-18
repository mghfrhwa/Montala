<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop dulu CHECK constraint lama sebelum ubah enum
        DB::statement("ALTER TABLE `user` DROP CONSTRAINT `chk_user_role_wilayah`");

        DB::statement("ALTER TABLE `user` MODIFY COLUMN `role` ENUM('KPH','KRPH','ADMIN') NOT NULL");

        // Constraint baru: KRPH wajib punya id_rph, KPH & ADMIN boleh NULL
        DB::statement("
            ALTER TABLE `user`
            ADD CONSTRAINT `chk_user_role_wilayah`
            CHECK ((`role` = 'KRPH' AND `id_rph` IS NOT NULL) OR (`role` IN ('KPH','ADMIN')))
        ");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `user` DROP CONSTRAINT `chk_user_role_wilayah`");

        DB::statement("ALTER TABLE `user` MODIFY COLUMN `role` ENUM('KPH','KRPH') NOT NULL");

        DB::statement("
            ALTER TABLE `user`
            ADD CONSTRAINT `chk_user_role_wilayah`
            CHECK ((`role` = 'KRPH' AND `id_rph` IS NOT NULL) OR (`role` = 'KPH'))
        ");
    }
};