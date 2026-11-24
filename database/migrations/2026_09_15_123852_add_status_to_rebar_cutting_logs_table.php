<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rebar_cutting_logs', function (Blueprint $table) {
            $table->string('approval_status')->default('pending')->after('reused_offcut_id');
        });
    }

    public function down(): void
    {
        Schema::table('rebar_cutting_logs', function (Blueprint $table) {
            $table->dropColumn('approval_status');
        });
    }
};
