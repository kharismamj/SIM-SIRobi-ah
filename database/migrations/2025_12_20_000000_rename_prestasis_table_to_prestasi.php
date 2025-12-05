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
        if (Schema::hasTable('prestasis') && !Schema::hasTable('prestasi')) {
            Schema::rename('prestasis', 'prestasi');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('prestasi') && !Schema::hasTable('prestasis')) {
            Schema::rename('prestasi', 'prestasis');
        }
    }
};

