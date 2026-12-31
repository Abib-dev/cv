<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cv_spoken_language', function (Blueprint $table): void {
            $table->foreignId('cv_id')->constrained()->cascadeOnDelete();
            $table->foreignId('spoken_language_id')->constrained()->cascadeOnDelete();
            $table->string('level')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->primary(['cv_id', 'spoken_language_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cv_spoken_language');
    }
};
