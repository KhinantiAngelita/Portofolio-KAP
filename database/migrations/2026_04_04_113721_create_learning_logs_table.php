<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_plan_id')->constrained()->cascadeOnDelete();
            $table->date('log_date');
            $table->decimal('hours_spent', 4, 1)->default(0);
            $table->integer('progress_before')->default(0);
            $table->integer('progress_after')->default(0);
            $table->text('note')->nullable();
            $table->string('mood', 20)->nullable(); // great, good, okay, hard
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_logs');
    }
};