<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ptpp_progress_updates', function (Blueprint $table): void {
            $table->json('photo_names')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ptpp_progress_updates', function (Blueprint $table): void {
            $table->dropColumn('photo_names');
        });
    }
};
