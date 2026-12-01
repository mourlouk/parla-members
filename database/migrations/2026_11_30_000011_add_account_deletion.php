<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // What is kept of a deleted account's payments: no name, email or address
        Schema::create('payment_records', function (Blueprint $table) {
            $table->id();
            $table->string('source_reference')->unique(); // what parla-payments calls it
            $table->string('plan_code')->nullable();
            $table->unsignedInteger('amount_cents')->default(0);
            $table->string('currency', 3)->default('EUR');
            $table->string('provider_order_id')->nullable()->index();
            $table->string('status', 20);
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();
        });

        // Deletions communities has not been told about yet
        Schema::create('deleted_members', function (Blueprint $table) {
            $table->id();
            $table->string('member_ref', 100)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deleted_members');
        Schema::dropIfExists('payment_records');
    }
};
