<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cv_project', function (Blueprint $table): void {
            $table->foreignId('cv_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->primary(['cv_id', 'project_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cv_project');
    }
};
