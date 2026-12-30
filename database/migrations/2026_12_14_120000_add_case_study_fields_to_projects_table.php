<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the fields the home page "Command Center" needs (bilingual text, illustration, report link)
 * so case studies can be managed from the admin panel.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('key_result')->nullable()->change();
            $table->string('category')->nullable()->after('title');
            $table->string('role', 500)->nullable()->after('key_result');
            $table->string('methods', 500)->nullable()->after('role');
            $table->string('output', 500)->nullable()->after('methods');
            $table->string('title_ar')->nullable()->after('output');
            $table->string('category_ar')->nullable()->after('title_ar');
            $table->text('scope_ar')->nullable()->after('category_ar');
            $table->string('key_result_ar')->nullable()->after('scope_ar');
            $table->string('role_ar', 500)->nullable()->after('key_result_ar');
            $table->string('methods_ar', 500)->nullable()->after('role_ar');
            $table->string('output_ar', 500)->nullable()->after('methods_ar');
            $table->string('icon', 50)->nullable()->after('output_ar');
            $table->string('visual', 50)->nullable()->after('icon');
            $table->string('report_url')->nullable()->after('visual');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['category', 'role', 'methods', 'output', 'title_ar', 'category_ar', 'scope_ar',
                'key_result_ar', 'role_ar', 'methods_ar', 'output_ar', 'icon', 'visual', 'report_url']);
        });
    }
};
