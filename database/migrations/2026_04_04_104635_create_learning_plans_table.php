<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_plans', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('skill_category')->default('other');
            $table->string('status')->default('todo');
            $table->string('priority')->default('medium');
            $table->string('difficulty')->default('intermediate');
            $table->integer('progress')->default(0);
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->string('cover_color', 20)->default('purple');
            $table->string('emoji', 10)->nullable();
            $table->date('deadline')->nullable();
            $table->string('resource_url')->nullable();
            $table->json('resource_links')->nullable();
            $table->json('tags')->nullable();
            $table->decimal('estimated_hours', 6, 1)->nullable();
            $table->decimal('actual_hours', 6, 1)->nullable();
            $table->integer('streak_days')->default(0);
            $table->date('last_activity_date')->nullable();
            $table->boolean('promoted_to_portfolio')->default(false);
            $table->unsignedBigInteger('portfolio_id')->nullable();
            $table->integer('target_sessions')->nullable();
            $table->integer('completed_sessions')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_plans');
    }
};