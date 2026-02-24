<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create temporary new column
        Schema::table('students', function (Blueprint $table) {
            $table->enum('status_new', ['active', 'graduated', 'dropped_out', 'moved'])->default('active')->after('status');
        });

        // 2. Copy and map data using SQL CASE
        DB::statement("UPDATE students SET status_new = 
            CASE 
                WHEN status = 'aktif' THEN 'active'
                WHEN status = 'lulus' THEN 'graduated'
                WHEN status = 'pindah' THEN 'moved'
                WHEN status = 'drop_out' THEN 'dropped_out'
                ELSE 'active'
            END");

        // 3. Drop old and rename
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->renameColumn('status_new', 'status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->enum('status_old', ['aktif', 'lulus', 'drop_out', 'pindah'])->default('aktif')->after('status');
        });

        DB::statement("UPDATE students SET status_old = 
            CASE 
                WHEN status = 'active' THEN 'aktif'
                WHEN status = 'graduated' THEN 'lulus'
                WHEN status = 'moved' THEN 'pindah'
                WHEN status = 'dropped_out' THEN 'drop_out'
                ELSE 'aktif'
            END");

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->renameColumn('status_old', 'status');
        });
    }
};
