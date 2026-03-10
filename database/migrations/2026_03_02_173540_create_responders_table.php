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
        Schema::create('responders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('badge_number')->unique();
            $table->enum('unit', ['Police', 'Fire', 'Medical', 'Rescue'])->nullable();
            $table->string('role')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable()->unique();
            $table->string('password')->nullable();
            $table->enum('status', ['available', 'responding', 'on_duty', 'off_duty'])->default('available');
            $table->string('location')->nullable();
            $table->unsignedBigInteger('assigned_emergency_id')->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('assigned_emergency_id')
                ->references('id')
                ->on('emergencies')
                ->onDelete('set null');
        });

        // Create pivot table for emergency_responder
        Schema::create('emergency_responder', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('emergency_id');
            $table->unsignedBigInteger('responder_id');
            $table->timestamps();

            // Foreign keys
            $table->foreign('emergency_id')
                ->references('id')
                ->on('emergencies')
                ->onDelete('cascade');

            $table->foreign('responder_id')
                ->references('id')
                ->on('responders')
                ->onDelete('cascade');

            // Unique constraint to prevent duplicates
            $table->unique(['emergency_id', 'responder_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emergency_responder');
        Schema::dropIfExists('responders');
    }
};
