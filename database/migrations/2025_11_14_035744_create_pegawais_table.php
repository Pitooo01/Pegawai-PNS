<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id('id_pegawai');
            $table->string('nip', 20)->unique();
            $table->string('nama', 100);
            $table->string('tempat_lahir', 50)->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->text('alamat')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('npwp', 30)->nullable();
            $table->string('foto', 255)->nullable();

            // Foreign key (pastikan semua unsignedBigInteger)
            $table->unsignedBigInteger('id_agama')->nullable();
            $table->unsignedBigInteger('id_golongan')->nullable();
            $table->unsignedBigInteger('id_eselon')->nullable();
            $table->unsignedBigInteger('id_jabatan')->nullable();
            $table->unsignedBigInteger('id_unit_kerja')->nullable();

            // Foreign key constraint
            $table->foreign('id_agama')->references('id_agama')->on('agama')->onDelete('set null');
            $table->foreign('id_golongan')->references('id_golongan')->on('golongan')->onDelete('set null');
            $table->foreign('id_eselon')->references('id_eselon')->on('eselon')->onDelete('set null');
            $table->foreign('id_jabatan')->references('id_jabatan')->on('jabatan')->onDelete('set null');
            $table->foreign('id_unit_kerja')->references('id_unit_kerja')->on('unit_kerja')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
