<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk membuat tabel.
     */
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('judul'); // Judul buku
            $table->string('penulis'); // Penulis buku
            $table->string('penerbit')->nullable(); // Bisa kosong
            $table->integer('tahun_terbit')->nullable(); // Bisa kosong
            $table->integer('stok')->default(1); // Default stok = 1
            $table->timestamps(); // Kolom created_at & updated_at
        });
    }

    /**
     * Balikkan migration (hapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};