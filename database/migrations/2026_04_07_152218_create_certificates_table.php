<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('issuer');                         // e.g. "Coursera", "Dicoding", "Google"
            $table->string('category');                       // e.g. "UI/UX", "Web Dev", "Design"
            $table->string('credential_id')->nullable();      // cert ID / nomor sertifikat
            $table->string('credential_url')->nullable();     // link verifikasi
            $table->string('thumbnail')->nullable();          // foto/scan sertifikat
            $table->date('issued_at');                        // tanggal terbit
            $table->date('expired_at')->nullable();           // null = no expiry
            $table->text('description')->nullable();          // deskripsi singkat
            $table->boolean('is_featured')->default(false);   // tampil di landing page nanti
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};