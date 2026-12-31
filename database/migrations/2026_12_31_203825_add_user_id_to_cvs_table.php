<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('cvs')->exists() && ! DB::table('users')->where('id', 1)->exists()) {
            throw new RuntimeException('Cannot assign existing CVs: user ID 1 does not exist.');
        }

        if (! Schema::hasColumn('cvs', 'user_id')) {
            Schema::table('cvs', function (Blueprint $table): void {
                $table->foreignId('user_id')->nullable()->constrained()->restrictOnDelete();
            });
        }

        DB::table('cvs')->whereNull('user_id')->update(['user_id' => 1]);

        Schema::table('cvs', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        if (DB::table('cvs')->exists()) {
            throw new RuntimeException('Refusing to remove CV ownership while CV records exist.');
        }

        Schema::table('cvs', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
