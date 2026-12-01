<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Only the wording that came with the project is replaced, not anything edited since
return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            'Priority matching + extended voice chat time.' => 'Billed month by month.',
            'Best value: priority matching + extended time for a full year.' => 'Best value: a full year at once.',
        ] as $old => $new) {
            DB::table('membership_plans')->where('description', $old)->update(['description' => $new]);
        }
    }

    public function down(): void
    {
    }
};
