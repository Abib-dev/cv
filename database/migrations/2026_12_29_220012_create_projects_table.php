<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('role', 150)->nullable();
            $table->text('technologies')->nullable();
            $table->json('bullets')->nullable();
            $table->string('repository_url', 2048)->nullable();
            $table->string('demo_url', 2048)->nullable();
            $table->string('link_label')->nullable();
            $table->string('image_path', 500)->nullable();
            $table->string('image_url', 2048)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
