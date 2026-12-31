<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submitted_answers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('prepared_answer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('application_question_id')->nullable()->constrained()->nullOnDelete();
            $table->text('question_text');
            $table->string('language', 10)->default('fr');
            $table->mediumText('submitted_answer');
            $table->timestamps();
            $table->index(['application_id', 'application_question_id'], 'submitted_answers_lookup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submitted_answers');
    }
};
