<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIzinTable extends Migration
{
    public function up()
    {
        Schema::create('izin', function (Blueprint $table) {
            $table->id();
            $table->string('nik');
            $table->date('tgl_izin');
            $table->enum('status', ['i', 's']); // i: izin, s: sakit
            $table->text('keterangan')->nullable();
            $table->tinyInteger('status_approved')->default(0); // 0: pending
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('izin');
    }
}
