<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('admin') && ! Schema::hasColumn('admin', 'role')) {
            Schema::table('admin', function (Blueprint $table): void {
                $table->string('role')->default('admin');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('admin') && Schema::hasColumn('admin', 'role')) {
            Schema::table('admin', function (Blueprint $table): void {
                $table->dropColumn('role');
            });
        }
    }
};
