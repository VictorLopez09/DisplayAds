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
        Schema::create('ad_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ad_collection_id')
                ->constrained('ad_collections')
                ->cascadeOnDelete();
            $table->enum('type', ['image', 'video']);
            // Archivo local
            $table->string('disk')->default('public');
            $table->string('path')->nullable();
            // Opcional: URL externa de imagen/video
            $table->string('url')->nullable();
            $table->string('title')->nullable();
            $table->text('caption')->nullable();
            // Link al hacer clic en la publicidad
            $table->string('link_url')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            //$table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_media');
    }
};
