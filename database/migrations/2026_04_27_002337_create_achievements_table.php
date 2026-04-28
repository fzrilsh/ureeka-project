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
        Schema::create('achievements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->string('level')->default('national');
            $table->text('description')->nullable();
            $table->string('event_url')->nullable();
            $table->date('date');
            $table->string('image_path')->nullable();
            $table->string('performance')->nullable();
            $table->string('category')->nullable();
            $table->string('organizer');
            $table->timestampsTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
