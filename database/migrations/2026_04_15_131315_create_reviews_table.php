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
        Schema::create('reviews', function (Blueprint $table) {
        $table->id();
        
        // Relasi ke tabel places (jika tempat dihapus, review juga terhapus)
        $table->foreignId('place_id')->constrained('places')->onDelete('cascade');
        
        $table->string('firebase_uid'); // Menyimpan ID user dari akun Firebase
        $table->string('photo_url');    // Menyimpan link gambar dari Cloudinary
        $table->text('caption');        // Kolom teks panjang untuk deskripsi
        $table->integer('rating');      // Nilai rating 1 sampai 5 dari user
        
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
