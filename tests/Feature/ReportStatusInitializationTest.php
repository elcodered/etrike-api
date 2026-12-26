<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Etrike;
use App\Models\Status;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportStatusInitializationTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_can_be_created_without_running_development_seeders(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $driver = Driver::create(['first_name' => 'Test', 'last_name' => 'Driver', 'display_name' => 'Test Driver']);
        Etrike::create(['plate_number' => 'TEST-1', 'unit_code' => 'TEST-1', 'default_driver_id' => $driver->id]);
        Etrike::create(['plate_number' => 'TEST-2', 'unit_code' => 'TEST-2']);

        $response = $this->actingAs($user, 'web')->postJson('/api/daily-reports', ['report_date' => today()->toDateString()])->assertCreated();

        $response->assertJsonCount(2, 'data.items');
        $response->assertJsonPath('data.items.0.operational_status', 'RUNNING');
        $response->assertJsonPath('data.items.1.operational_status', 'NO_DRIVER');
    }

    public function test_status_repair_preserves_existing_statuses_and_can_be_repeated(): void
    {
        $running = Status::where('code', 'RUNNING')->firstOrFail();
        $running->update(['name' => 'Custom running label']);
        Status::where('code', 'NO_DRIVER')->delete();
        $migration = require database_path('migrations/2026_12_26_000001_ensure_standard_operational_statuses.php');

        $migration->up();
        $migration->up();

        $this->assertSame(8, Status::count());
        $this->assertDatabaseHas('statuses', ['id' => $running->id, 'code' => 'RUNNING', 'name' => 'Custom running label']);
        $this->assertDatabaseHas('statuses', ['code' => 'NO_DRIVER']);
    }
}
