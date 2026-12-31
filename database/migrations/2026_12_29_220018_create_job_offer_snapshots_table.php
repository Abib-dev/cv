<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_offer_snapshots', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('job_offer_id')->constrained()->cascadeOnDelete();
            $table->dateTime('saved_at')->useCurrent();
            $table->mediumText('content');
            $table->string('pdf_path', 500)->nullable();
            $table->string('original_path', 500)->nullable();
            $table->timestamps();
            $table->unique(['id', 'job_offer_id']);
            $table->fullText('content');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_offer_snapshots');
    }
};
