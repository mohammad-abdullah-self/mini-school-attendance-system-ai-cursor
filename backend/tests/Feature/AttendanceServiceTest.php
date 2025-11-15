<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\User;
use App\Services\AttendanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AttendanceServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AttendanceService $service;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AttendanceService();
        $this->user = User::factory()->create();
    }

    public function test_record_bulk_attendance_successfully(): void
    {
        $student1 = Student::factory()->create(['class' => '10A']);
        $student2 = Student::factory()->create(['class' => '10A']);

        $attendanceData = [
            [
                'student_id' => $student1->id,
                'date' => now()->toDateString(),
                'status' => 'present',
            ],
            [
                'student_id' => $student2->id,
                'date' => now()->toDateString(),
                'status' => 'absent',
            ],
        ];

        $result = $this->service->recordBulkAttendance($attendanceData, $this->user->id);

        $this->assertTrue($result['success']);
        $this->assertEquals(2, $result['success_count']);
        $this->assertEquals(0, $result['failure_count']);
        $this->assertDatabaseHas('attendances', [
            'student_id' => $student1->id,
            'status' => 'present',
        ]);
        $this->assertDatabaseHas('attendances', [
            'student_id' => $student2->id,
            'status' => 'absent',
        ]);
    }

    public function test_generate_monthly_report(): void
    {
        $student = Student::factory()->create(['class' => '10A']);
        $month = now()->format('Y-m');

        // Create attendance records
        Attendance::factory()->count(5)->create([
            'student_id' => $student->id,
            'date' => now()->startOfMonth()->addDays(1),
            'status' => 'present',
            'recorded_by' => $this->user->id,
        ]);

        $report = $this->service->generateMonthlyReport($month, '10A');

        $this->assertEquals($month, $report['month']);
        $this->assertEquals('10A', $report['class']);
        $this->assertCount(1, $report['students']);
        $this->assertEquals(5, $report['students'][0]['present']);
    }

    public function test_calculate_statistics(): void
    {
        $student = Student::factory()->create(['class' => '10A']);
        $month = now()->format('Y-m');

        Attendance::factory()->create([
            'student_id' => $student->id,
            'date' => now()->startOfMonth(),
            'status' => 'present',
            'recorded_by' => $this->user->id,
        ]);

        Attendance::factory()->create([
            'student_id' => $student->id,
            'date' => now()->startOfMonth()->addDay(),
            'status' => 'late',
            'recorded_by' => $this->user->id,
        ]);

        $stats = $this->service->calculateStatistics($month, '10A');

        $this->assertEquals(2, $stats['total_records']);
        $this->assertEquals(1, $stats['present']);
        $this->assertEquals(1, $stats['late']);
        $this->assertEquals(100, $stats['attendance_percentage']);
    }
}
