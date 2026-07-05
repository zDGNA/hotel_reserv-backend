<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category', 50); // Deluxe, Suite, Family, dsb
            $table->text('description');
            $table->decimal('price', 12, 2);
            $table->string('image_url')->nullable();
            $table->json('gallery')->nullable();       // array URL foto tambahan
            $table->decimal('rating', 3, 1)->default(0);
            $table->unsignedInteger('review_count')->default(0);
            $table->json('facilities');                // ["WiFi","AC","TV",...]
            $table->unsignedTinyInteger('capacity');   // maks tamu
            $table->unsignedTinyInteger('bed_count');
            $table->decimal('size', 6, 1);             // luas dalam m²
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
