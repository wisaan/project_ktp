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
        Schema::create('guru', function (Blueprint $table) {
            $table->id('nik');
            $table->string('nama');
            $table->string('tempat lahir');
            $table->date('tanggal lahir');
            $table->enum('jenis kelamin',['L','P']);
            $table->string('alamat');
            $table->integer('RT/RW');
            $table->string('kel/desa');
            $table->string('kecamatan');
            $table->string('agama');
            $table->enum('status perkawinan',['belum kawin','kawin'],);
            $table->string('perkerjaan');
            $table->string('kewarganegaraan');
            $table->string('berlaku hingga');   
            $table->timestamps();
        }); 
    }

    /** 
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guru');
    }
};
