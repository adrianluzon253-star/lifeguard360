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
        Schema::table('emergencies', function (Blueprint $table) {
            // Add images JSON column to store array of image paths
            $table->json('images')->nullable()->after('description');

            // Add timestamp for when emergency was reported
            $table->timestamp('reported_at')->nullable()->after('images');

            // Add timestamp for when emergency was resolved
            $table->timestamp('resolved_at')->nullable()->after('reported_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emergencies', function (Blueprint $table) {
            $table->dropColumn('images');
            $table->dropColumn('reported_at');
            $table->dropColumn('resolved_at');
        });
    }
};
