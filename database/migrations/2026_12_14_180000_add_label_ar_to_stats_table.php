<?php

use Database\Seeders\StatsSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Impact numbers get their own Arabic label, so the site never pairs a number
 * with another stat's description. Also loads the CV-backed numbers once.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('stats', 'label_ar')) {
            Schema::table('stats', function (Blueprint $table) {
                $table->string('label_ar')->nullable()->after('label');
            });
        }

        (new StatsSeeder())->run();
    }

    public function down(): void
    {
        if (Schema::hasColumn('stats', 'label_ar')) {
            Schema::table('stats', function (Blueprint $table) {
                $table->dropColumn('label_ar');
            });
        }
    }
};
