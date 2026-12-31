<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('job_offer_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('job_offer_snapshot_id')->nullable();
            $table->foreignId('cv_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('status', 30)->default('to_send')->index();
            $table->dateTime('sent_at')->nullable()->index();
            $table->text('rejection_reason')->nullable();
            $table->json('letter_json')->nullable();
            $table->string('submission_url', 2048)->nullable();
            $table->string('submission_site')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->foreign(['job_offer_snapshot_id', 'job_offer_id'])
                ->references(['id', 'job_offer_id'])->on('job_offer_snapshots');
            $table->index(['job_offer_id', 'status'], 'applications_offer_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
