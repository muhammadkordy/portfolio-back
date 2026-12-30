<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('market_pulses', 'audio_path')) {
            Schema::table('market_pulses', function (Blueprint $table) {
                $table->string('audio_path', 300)->nullable()->after('script_en');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('market_pulses', 'audio_path')) {
            Schema::table('market_pulses', function (Blueprint $table) {
                $table->dropColumn('audio_path');
            });
        }
    }
};
