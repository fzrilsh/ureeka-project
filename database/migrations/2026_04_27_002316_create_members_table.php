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
        Schema::create('members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('division_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('role')->comment('e.g : President, Head of ...');
            $table->boolean('is_leader')->default(false);
            $table->string('photo_path')->nullable();
            $table->text('bio')->nullable();
            $table->jsonb('social_links')->nullable();
            $table->timestampTz('join_date')->useCurrent();
            $table->boolean('is_active')->default(true)->index();
            $table->timestampsTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
