<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('is_consent_staff')->default(false);
        });

        Schema::create('consent_records', function (Blueprint $table): void {
            $table->id();
            $table->longText('answers');
            $table->longText('identification');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consent_records');
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('is_consent_staff');
        });
    }
};
