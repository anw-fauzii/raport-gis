<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePenilaianStandarLulusanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('penilaian_standar_lulusan', function (Blueprint $table) {
            $table->id();
            $table->string('standar_lulusan_kompetensi_id');
            $table->unsignedBigInteger('anggota_kelas_id')->unsigned();
            $table->integer('nilai');
            $table->timestamps();

            $table->foreign('standar_lulusan_kompetensi_id', 'fks_nilai_kompetensi')
                ->references('id')
                ->on('standar_lulusan_kompetensi')
                ->onDelete('cascade');
            $table->foreign('anggota_kelas_id')->references('id')->on('anggota_kelas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('penilaian_standar_lulusan');
    }
}
