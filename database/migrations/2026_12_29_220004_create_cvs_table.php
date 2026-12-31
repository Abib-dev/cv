<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cvs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('candidate_profile_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('cv_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('target_company')->nullable();
            $table->string('target_position')->nullable();
            $table->string('role')->nullable();
            $table->string('availability')->nullable();
            $table->text('mobility')->nullable();
            $table->string('work_schedule')->nullable();
            $table->string('qr_code', 2048)->nullable();
            $table->string('avatar_url', 2048)->nullable();
            $table->longText('summary')->nullable();
            $table->json('settings')->nullable();
            $table->string('theme', 30)->default('pdf');
            $table->string('accent', 30)->nullable();
            $table->string('language', 10)->default('fr');
            $table->boolean('one_page')->default(true);
            $table->boolean('is_favorite')->default(false);
            $table->longText('job_description')->nullable();
            $table->string('pdf_path', 500)->nullable();
            $table->string('preview_path', 500)->nullable();
            $table->json('studio_json')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cvs');
    }
};
