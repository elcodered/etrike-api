<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $statuses = ['RUNNING' => 'Running', 'HALF_DAY' => 'Half-Day Running', 'REPAIR' => 'Under Repair', 'STANDBY_FOR_REPAIR' => 'Standby for Repair', 'NO_DRIVER' => 'No Driver', 'DRIVER_UNAVAILABLE' => 'Driver Unavailable', 'NO_OPERATION' => 'No Operation', 'OTHER' => 'Other'];

        foreach ($statuses as $code => $name) {
            DB::table('statuses')->insertOrIgnore([
                'code' => $code,
                'name' => $name,
                'sort_order' => array_search($code, array_keys($statuses)),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Keep reference data: existing report items may use these statuses.
    }
};
