<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ptpp_progress_updates', function (Blueprint $table): void {
            $table->json('additional_photo_paths')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ptpp_progress_updates', function (Blueprint $table): void {
            $table->dropColumn('additional_photo_paths');
        });
    }
};
