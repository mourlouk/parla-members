<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Where members live is kept only as the country, and the app offers two genders.
 * A gender no longer offered is emptied, so the member is asked again.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('member_profiles')->whereNotIn('gender', ['male', 'female'])->update(['gender' => null]);

        if (Schema::hasColumn('member_profiles', 'city')) {
            Schema::table('member_profiles', fn (Blueprint $table) => $table->dropColumn('city'));
        }
    }

    public function down(): void
    {
        Schema::table('member_profiles', fn (Blueprint $table) => $table->string('city', 80)->nullable());
    }
};
