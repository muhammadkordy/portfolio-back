<?php

use Database\Seeders\StatsSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Replaces the "9 exhibitions a year" figure with the average sales growth (26.4% over 5 years)
 * of the brands Muhammad worked with. Re-running the seeder adds the new row and switches the old one off.
 */
return new class extends Migration
{
    public function up(): void
    {
        (new StatsSeeder())->run();
    }

    public function down(): void
    {
        // Nothing to undo: the old figure stays in the table, switched off, and can be re-enabled from the admin panel.
    }
};
