<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->string('type', 30);
            $table->dateTime('occurred_at')->index();
            $table->boolean('completed')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['application_id', 'occurred_at'], 'application_events_timeline');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_events');
    }
};
