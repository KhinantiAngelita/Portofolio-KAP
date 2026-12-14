<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->index(['status', 'order', 'year'], 'portfolios_status_order_year_idx');
            $table->index(['category_id', 'status'], 'portfolios_cat_status_idx');
            $table->index(['is_featured', 'status'], 'portfolios_featured_status_idx');
        });

        Schema::table('portfolio_media', function (Blueprint $table) {
            $table->index(['portfolio_id', 'order'], 'portfolio_media_pid_order_idx');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->index('order', 'categories_order_idx');
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'contact_messages_status_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropIndex('portfolios_status_order_year_idx');
            $table->dropIndex('portfolios_cat_status_idx');
            $table->dropIndex('portfolios_featured_status_idx');
        });

        Schema::table('portfolio_media', function (Blueprint $table) {
            $table->dropIndex('portfolio_media_pid_order_idx');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_order_idx');
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropIndex('contact_messages_status_created_idx');
        });
    }
};
