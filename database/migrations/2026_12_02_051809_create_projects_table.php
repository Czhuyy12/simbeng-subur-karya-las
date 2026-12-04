<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('kode_proyek')->unique();
            $table->string('nama_proyek');

            $table->string('nama_pelanggan');
            $table->string('no_hp', 20);
            $table->text('alamat_pelanggan')->nullable();

            $table->text('deskripsi')->nullable();
            $table->string('lokasi');

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();

            $table->string('status')->default('Perencanaan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
