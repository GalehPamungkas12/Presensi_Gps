<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tambahkan kolom created_at dan updated_at jika belum ada
        Schema::table('departemen', function (Blueprint $table) {
            if (!Schema::hasColumn('departemen', 'created_at') && !Schema::hasColumn('departemen', 'updated_at')) {
                $table->timestamps();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('departemen', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
};
