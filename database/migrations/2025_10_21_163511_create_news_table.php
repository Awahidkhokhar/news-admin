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
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('medium_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('author_id');
            $table->string('title')->index();
            $table->string('slug')->index()->unique();
            $table->string('featured_image');
            $table->string('featured_image_thumbnail');
            $table->json('description');

            $table->string('meta_title')->nullable();
            $table->string('meta_keywords', 300)->nullable();
            $table->string('meta_description', 500)->nullable();

            $table->dateTime('published_at')->index();

            $table->enum('status', ['draft', 'active', 'pending', 'deactive'])->default('pending')->index();

            $table->foreign('medium_id')->references('id')->on('medium')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('author_id')->references('id')->on('users')->onDelete('cascade');

            $table->index('medium_id');
            $table->index('category_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};