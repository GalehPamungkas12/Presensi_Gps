<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyPasswordColumnInKaryawanTable extends Migration
{
    public function up()
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->string('password', 255)->change(); // Menyesuaikan panjang kolom password
        });
    }

    public function down()
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->string('password', 60)->change(); // Kembalikan ukuran kolom ke 60 jika rollback
        });
    }
}

