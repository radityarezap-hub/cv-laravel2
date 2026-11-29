<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('skill')) {
            Schema::create('skill', function (Blueprint $table): void {
                $table->id();
                $table->string('nama_skill');
                $table->unsignedTinyInteger('tingkat');
            });
        }

        if (! Schema::hasTable('pesan_kontak')) {
            Schema::create('pesan_kontak', function (Blueprint $table): void {
                $table->id();
                $table->string('nama');
                $table->string('email');
                $table->text('pesan');
                $table->timestamp('tanggal')->useCurrent();
            });
        }

        if (! Schema::hasTable('admin')) {
            Schema::create('admin', function (Blueprint $table): void {
                $table->id();
                $table->string('username')->unique();
                $table->string('password');
            });
        }
    }

    public function down(): void
    {
        // These tables may already contain data from the native PHP application.
    }
};
