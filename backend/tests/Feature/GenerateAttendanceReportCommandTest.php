<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenerateAttendanceReportCommandTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_command_generates_report_successfully(): void
    {
        $student = Student::factory()->create(['class' => '10A']);
        $month = now()->format('Y-m');

        Attendance::factory()->count(3)->create([
            'student_id' => $student->id,
            'date' => now()->startOfMonth(),
            'status' => 'present',
            'recorded_by' => $this->user->id,
        ]);

        $this->artisan('attendance:generate-report', [
            'month' => $month,
            'class' => '10A',
        ])
            ->assertSuccessful()
            ->expectsOutput('Generating attendance report');
    }

    public function test_command_fails_with_invalid_month_format(): void
    {
        $this->artisan('attendance:generate-report', [
            'month' => 'invalid',
            'class' => '10A',
        ])
            ->assertFailed()
            ->expectsOutput('Invalid month format. Use YYYY-MM (e.g., 2024-01)');
    }
}
