<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 180);
            $table->string('industry', 100)->nullable();
            $table->string('size', 50)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('website', 500)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['name', 'city']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
