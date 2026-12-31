<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_contact_channels', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('company_contact_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('label', 100)->nullable();
            $table->string('value', 2048);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['company_contact_id', 'type', 'sort_order'], 'contact_channels_lookup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_contact_channels');
    }
};
