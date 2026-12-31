<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_offers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('company_id')->constrained()->restrictOnDelete();
            $table->string('title', 200);
            $table->string('contract_type', 30);
            $table->string('source', 80)->nullable();
            $table->string('url', 1000)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('salary', 100)->nullable();
            $table->date('deadline')->nullable()->index();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->text('personal_notes')->nullable();
            $table->string('language', 10)->default('fr');
            $table->softDeletes();
            $table->timestamps();
            $table->index(['company_id', 'deadline'], 'job_offers_company_deadline');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_offers');
    }
};
