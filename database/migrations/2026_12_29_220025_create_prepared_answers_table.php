<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prepared_answers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('application_question_id')->constrained()->cascadeOnDelete();
            $table->string('language', 10)->default('fr');
            $table->mediumText('content');
            $table->timestamps();
            $table->unique(['application_question_id', 'language']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prepared_answers');
    }
};
