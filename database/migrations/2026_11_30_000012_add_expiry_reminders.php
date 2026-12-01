<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // When the member was told that this period, the last one paid for, is ending
        Schema::table('subscriptions', fn (Blueprint $table) => $table->dateTime('reminded_at')->nullable());
    }

    public function down(): void
    {
        Schema::table('subscriptions', fn (Blueprint $table) => $table->dropColumn('reminded_at'));
    }
};
