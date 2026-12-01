<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('membership_plans', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // e.g. premium_monthly
            $table->string('name');           // e.g. Premium Monthly
            $table->text('description')->nullable();

            // Price info (display / bookkeeping). Real billing happens in payments service.
            $table->string('currency', 3)->default('EUR');
            $table->unsignedInteger('price_cents')->default(0);

            // optional: limits/benefits
            $table->unsignedInteger('max_chat_minutes_per_day')->nullable(); // e.g. 120
            $table->unsignedInteger('matching_priority')->default(0);        // higher = more priority

            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_plans');
    }
};
