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
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique(); // ⚠️ PERBAIKAN 1: Tambah unique constraint
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); // ⚠️ PERBAIKAN 2: Tambah cascade delete
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // ⚠️ PERBAIKAN 3: Tambah cascade delete
            $table->text('ingredients');
            $table->text('method');
            $table->text('tips')->nullable(); // ⚠️ PERBAIKAN 4: Tips boleh kosong (nullable)
            $table->string('thumbnail')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
