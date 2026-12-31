<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cv_profile_link', function (Blueprint $table): void {
            $table->foreignId('cv_id')->constrained()->cascadeOnDelete();
            $table->foreignId('profile_link_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->primary(['cv_id', 'profile_link_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cv_profile_link');
    }
};
