<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_contact_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('position')->default(1);
            $table->string('type', 30);
            $table->dateTime('scheduled_at')->nullable()->index();
            $table->string('mode', 30)->nullable();
            $table->string('interviewer', 200)->nullable();
            $table->string('outcome', 30)->default('pending');
            $table->text('questions')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
