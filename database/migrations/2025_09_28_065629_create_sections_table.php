<?php

// database/migrations/2025_01_01_000001_create_sections_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. "Lawn", "Garden A"
            $table->text('description')->nullable();
            $table->string('color')->nullable(); // optional default color for the section
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('sections');
    }
};
