<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emergencies', function (Blueprint $table) {
            if (!Schema::hasColumn('emergencies', 'reported_at')) {
                $table->timestamp('reported_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('emergencies', 'resolved_at')) {
                $table->timestamp('resolved_at')->nullable()->after('reported_at');
            }
        });

        // Back-fill reported_at from created_at for existing rows
        DB::table('emergencies')
            ->whereNull('reported_at')
            ->update(['reported_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::table('emergencies', function (Blueprint $table) {
            $table->dropColumn(['reported_at', 'resolved_at']);
        });
    }
};
