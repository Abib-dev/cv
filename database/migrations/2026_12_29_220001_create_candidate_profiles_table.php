<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidate_profiles', function (Blueprint $table): void {
            $table->id();
            $table->string('full_name')->nullable();
            $table->string('role')->nullable();
            $table->string('location')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('website', 2048)->nullable();
            $table->text('mobility')->nullable();
            $table->string('driving_license', 100)->nullable();
            $table->string('work_schedule')->nullable();
            $table->string('qr_code', 2048)->nullable();
            $table->string('avatar_url', 2048)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_profiles');
    }
};
