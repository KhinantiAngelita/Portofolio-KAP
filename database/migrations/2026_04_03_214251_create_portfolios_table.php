<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Categories table (harus dibuat duluan) ──────────────────
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable();       // emoji atau icon class
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // ── Portfolios table ────────────────────────────────────────
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->onDelete('restrict');             // jangan hapus kategori kalau masih ada portfolio

            $table->string('title', 100);
            $table->text('description');
            $table->string('thumbnail_url')->nullable();
            $table->string('live_url')->nullable();
            $table->json('tools_used')->nullable();   // ['Figma', 'After Effects', ...]
            $table->unsignedSmallInteger('year');

            $table->enum('status', ['published', 'draft'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->boolean('show_live_url')->default(true);

            // SEO / Meta
            $table->string('meta_title', 60)->nullable();
            $table->string('meta_description', 160)->nullable();

            // Ordering (drag & drop nanti)
            $table->integer('order')->default(0);

            $table->timestamps();
        });

        // ── Portfolio Media table (multiple images per portfolio) ───
        Schema::create('portfolio_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')
                  ->constrained('portfolios')
                  ->onDelete('cascade');             // hapus media kalau portfolio dihapus

            $table->string('media_url');
            $table->enum('media_type', ['image', 'video'])->default('image');
            $table->string('video_embed_url')->nullable(); // YouTube/Vimeo embed
            $table->string('caption')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_media');
        Schema::dropIfExists('portfolios');
        Schema::dropIfExists('categories');
    }
};