<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rebar_requirements', function (Blueprint $table) {
            $table->decimal('bar_diameter', 15, 3)->change();
        });
    }

    public function down(): void
    {
        Schema::table('rebar_requirements', function (Blueprint $table) {
            $table->integer('bar_diameter')->change();
        });
    }
};
