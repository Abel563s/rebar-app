<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_sites', function (Blueprint $table) {
            $table->foreignId('sr_site_engineer_id')->nullable()->constrained('users')->nullOnDelete()->after('manager_id');
        });
    }

    public function down(): void
    {
        Schema::table('project_sites', function (Blueprint $table) {
            $table->dropForeign(['sr_site_engineer_id']);
            $table->dropColumn('sr_site_engineer_id');
        });
    }
};
