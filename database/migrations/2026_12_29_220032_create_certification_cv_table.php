<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certification_cv', function (Blueprint $table): void {
            $table->foreignId('certification_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cv_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->primary(['certification_id', 'cv_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certification_cv');
    }
};
