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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('english_title');
            $table->string('sindhi_title')->collation('utf8_general_ci');
            $table->string('urdu_title')->collation('utf8_general_ci');
            $table->timestamps();

            $table->index('english_title'); 
            $table->index('urdu_title');
            $table->index('sindhi_title');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
