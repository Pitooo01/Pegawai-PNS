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
        Schema::create('unit_kerja', function (Blueprint $table) {
            $table->id('id_unit_kerja');
            $table->string('nama_unit', 100);
            $table->unsignedBigInteger('id_parent')->nullable();
            $table->string('tempat_tugas', 100)->nullable();
            $table->timestamps();

            // buat foreign key setelah kolom didefinisikan
            $table->foreign('id_parent')
                ->references('id_unit_kerja')
                ->on('unit_kerja')
                ->onDelete('set null')
                ->onUpdate('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unit_kerjas');
    }
};
