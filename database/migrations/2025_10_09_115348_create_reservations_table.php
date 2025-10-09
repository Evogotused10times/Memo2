<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plot_id')->constrained()->cascadeOnDelete();

            // Who is reserving (can be from an application or walk-in)
            $table->string('reserved_by_name');
            $table->string('reserved_by_email')->nullable();
            $table->string('reserved_by_phone')->nullable();

            // Optional link to an application (if reservation came from one)
            $table->foreignId('application_id')->nullable()->constrained()->nullOnDelete();

            // Lifecycle
            $table->enum('status', ['pending','reserved','confirmed','cancelled','expired'])->default('reserved');
            $table->date('start_date')->nullable();
            $table->date('expires_at')->nullable(); // e.g. auto-expire after X days unless confirmed/paid

            $table->text('notes')->nullable();

            $table->timestamps();

            // Prevent multiple active reservations on same plot
            $table->index(['plot_id', 'status']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('reservations');
    }
};
