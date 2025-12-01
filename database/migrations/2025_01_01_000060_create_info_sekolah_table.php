<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('info_sekolah', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah');
            $table->string('npsn', 20)->unique();
            $table->text('alamat');
            $table->string('telepon', 20);
            $table->string('email');
            $table->string('website')->nullable();
            $table->string('kepala_sekolah');
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->string('logo_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('info_sekolah');
    }
};
