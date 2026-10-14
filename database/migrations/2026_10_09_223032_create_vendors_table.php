<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('store_name');
            $table->string('slug')->unique();
            $table->string('avatar', 5)->nullable();
            $table->string('category')->nullable();
            $table->text('tagline')->nullable();
            $table->text('description')->nullable();
            $table->text('about_title')->nullable();
            $table->text('about_body')->nullable();
            $table->text('about_body_2')->nullable();
            $table->string('image')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('location')->nullable();
            $table->string('specialty')->nullable();
            $table->string('response_time')->nullable();
            $table->string('shipping_info')->nullable();
            $table->integer('products_count')->default(0);
            $table->decimal('avg_rating', 3, 2)->default(0);
            $table->integer('reviews_count')->default(0);
            $table->year('since')->nullable();
            $table->decimal('total_revenue', 12, 2)->default(0);
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};