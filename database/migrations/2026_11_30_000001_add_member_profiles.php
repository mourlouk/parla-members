<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Separate from "users", which other sites may share
        Schema::create('member_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->uuid('member_ref')->unique(); // what other services know a member by
            $table->unsignedSmallInteger('birth_year')->nullable();
            $table->string('gender', 10)->nullable();   // male|female|other
            $table->string('language', 5)->nullable();
            $table->string('country', 2)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('link_code_hash', 64)->nullable()->unique(); // one-time app sign-in
            $table->timestamp('link_code_expires_at')->nullable();
            $table->boolean('communities_told_premium')->default(false);
            $table->timestamps();
        });

        Schema::table('membership_plans', fn (Blueprint $table) => $table->unsignedSmallInteger('billing_months')->default(1));
        DB::table('membership_plans')->where('code', 'like', '%yearly%')->update(['billing_months' => 12]);

        // A payment buys a period. Subscriptions without an end would never end.
        DB::table('subscriptions as s')
            ->join('membership_plans as p', 'p.id', '=', 's.membership_plan_id')
            ->where('s.status', 'active')
            ->whereNull('s.ends_at')
            ->update(['s.ends_at' => DB::raw('DATE_ADD(COALESCE(s.starts_at, s.created_at), INTERVAL p.billing_months MONTH)')]);
    }

    public function down(): void
    {
        Schema::table('membership_plans', fn (Blueprint $table) => $table->dropColumn('billing_months'));
        Schema::dropIfExists('member_profiles');
    }
};
