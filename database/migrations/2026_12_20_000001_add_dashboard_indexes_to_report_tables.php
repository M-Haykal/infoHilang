<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['barang_hilangs', 'orang_hilangs', 'hewan_hilangs'] as $table) {
            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                $blueprint->index(['user_id', 'created_at'], $table . '_user_created_idx');
                $blueprint->index(['status', 'created_at'], $table . '_status_created_idx');
            });
        }

        Schema::table('laporan_ditemukans', function (Blueprint $blueprint) {
            $blueprint->index(['foundable_type', 'foundable_id'], 'found_reports_foundable_idx');
            $blueprint->index(['is_confirmed', 'created_at'], 'found_reports_confirmed_created_idx');
        });
    }

    public function down(): void
    {
        foreach (['barang_hilangs', 'orang_hilangs', 'hewan_hilangs'] as $table) {
            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                $blueprint->dropIndex($table . '_user_created_idx');
                $blueprint->dropIndex($table . '_status_created_idx');
            });
        }

        Schema::table('laporan_ditemukans', function (Blueprint $blueprint) {
            $blueprint->dropIndex('found_reports_foundable_idx');
            $blueprint->dropIndex('found_reports_confirmed_created_idx');
        });
    }
};
