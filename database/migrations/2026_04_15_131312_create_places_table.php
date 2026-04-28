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
        Schema::create('places', function (Blueprint $table) {
        $table->id(); // Membuat primary key 'id' otomatis
        $table->string('name');
        $table->string('category', 50); // Contoh isi: wisata, kuliner, olahraga
        
        // Decimal sangat penting untuk titik koordinat peta agar presisi
        $table->decimal('latitude', 10, 8); 
        $table->decimal('longitude', 11, 8);
        
        // Rating rata-rata, defaultnya 0
        $table->decimal('avg_rating', 2, 1)->default(0); 
        
        $table->timestamps(); // Otomatis membuat kolom 'created_at' dan 'updated_at'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
