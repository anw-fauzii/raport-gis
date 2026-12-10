<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStandarLulusanSubKompetensiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('standar_lulusan_sub_kompetensi', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('standar_lulusan_kategori_id');
            $table->string('standar_lulusan_kompetensi_id');
            $table->string('sub_kompetensi');
            $table->integer('jenjang');
            $table->integer('semester');
            $table->timestamps();
            $table->foreign('standar_lulusan_kategori_id', 'fk_sub_kategori')
                ->references('id')
                ->on('standar_lulusan_kategori')
                ->onDelete('cascade');
            $table->foreign('standar_lulusan_kompetensi_id', 'fk_sub_kompetensi')
                ->references('id')
                ->on('standar_lulusan_kompetensi')
                ->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('standar_lulusan_sub_kompetensi');
    }
}
