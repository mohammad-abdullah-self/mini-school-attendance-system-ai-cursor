<?php

namespace App\Services;

use App\Events\AttendanceRecorded;
use App\Models\Attendance;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    /**
     * Record bulk attendance for multiple students.
     *
     * @param array $attendanceData
     * @param int $recordedBy
     * @return array
     */
    public function recordBulkAttendance(array $attendanceData, int $recordedBy): array
    {
        $successCount = 0;
        $failureCount = 0;
        $errors = [];

        DB::beginTransaction();

        try {
            foreach ($attendanceData as $data) {
                try {
                    // Validate required fields
                    if (!isset($data['student_id']) || !isset($data['date']) || !isset($data['status'])) {
                        $failureCount++;
                        $errors[] = 'Missing required fields for one or more records';
                        continue;
                    }

                    // Check if attendance already exists for this student and date
                    $existing = Attendance::where('student_id', $data['student_id'])
                        ->whereDate('date', $data['date'])
                        ->first();

                    if ($existing) {
                        // Update existing attendance
                        $existing->update([
                            'status' => $data['status'],
                            'note' => $data['note'] ?? null,
                            'recorded_by' => $recordedBy,
                        ]);
                        $attendance = $existing;
                    } else {
                        // Create new attendance
                        $attendance = Attendance::create([
                            'student_id' => $data['student_id'],
                            'date' => $data['date'],
                            'status' => $data['status'],
                            'note' => $data['note'] ?? null,
                            'recorded_by' => $recordedBy,
                        ]);
                    }

                    // Fire event
                    event(new AttendanceRecorded($attendance));

                    $successCount++;
                } catch (\Exception $e) {
                    $failureCount++;
                    $errors[] = "Error processing student_id {$data['student_id']}: " . $e->getMessage();
                }
            }

            DB::commit();

            // Invalidate cache
            $this->invalidateCache();

            return [
                'success' => true,
                'success_count' => $successCount,
                'failure_count' => $failureCount,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'success_count' => $successCount,
                'failure_count' => $failureCount,
                'errors' => $errors,
            ];
        }
    }

    /**
     * Generate monthly attendance report for a class.
     *
     * @param string $month Format: YYYY-MM
     * @param string $class
     * @return array
     */
    public function generateMonthlyReport(string $month, string $class): array
    {
        $cacheKey = "attendance:report:{$month}:{$class}";

        return Cache::remember($cacheKey, 3600, function () use ($month, $class) {
            $startDate = Carbon::parse($month . '-01')->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();

            // Get all students in the class with eager loading
            $students = Student::where('class', $class)
                ->with(['attendances' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate]);
                }])
                ->get();

            $report = [
                'month' => $month,
                'class' => $class,
                'total_days' => $startDate->diffInDays($endDate) + 1,
                'students' => [],
            ];

            foreach ($students as $student) {
                $attendances = $student->attendances;
                $presentCount = $attendances->where('status', 'present')->count();
                $absentCount = $attendances->where('status', 'absent')->count();
                $lateCount = $attendances->where('status', 'late')->count();
                $totalRecorded = $attendances->count();

                $report['students'][] = [
                    'id' => $student->id,
                    'name' => $student->name,
                    'student_id' => $student->student_id,
                    'section' => $student->section,
                    'present' => $presentCount,
                    'absent' => $absentCount,
                    'late' => $lateCount,
                    'total_recorded' => $totalRecorded,
                    'attendance_percentage' => $totalRecorded > 0 
                        ? round(($presentCount + $lateCount) / $totalRecorded * 100, 2) 
                        : 0,
                ];
            }

            return $report;
        });
    }

    /**
     * Calculate attendance statistics for a class and month.
     *
     * @param string $month Format: YYYY-MM
     * @param string $class
     * @return array
     */
    public function calculateStatistics(string $month, string $class): array
    {
        $cacheKey = "attendance:stats:{$month}:{$class}";

        return Cache::remember($cacheKey, 3600, function () use ($month, $class) {
            $startDate = Carbon::parse($month . '-01')->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();

            $stats = Attendance::whereHas('student', function ($query) use ($class) {
                $query->where('class', $class);
            })
                ->whereBetween('date', [$startDate, $endDate])
                ->selectRaw('
                    COUNT(*) as total,
                    SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent,
                    SUM(CASE WHEN status = "late" THEN 1 ELSE 0 END) as late
                ')
                ->first();

            $totalStudents = Student::where('class', $class)->count();

            return [
                'month' => $month,
                'class' => $class,
                'total_students' => $totalStudents,
                'total_records' => $stats->total ?? 0,
                'present' => $stats->present ?? 0,
                'absent' => $stats->absent ?? 0,
                'late' => $stats->late ?? 0,
                'attendance_percentage' => ($stats->total ?? 0) > 0 
                    ? round((($stats->present ?? 0) + ($stats->late ?? 0)) / ($stats->total ?? 1) * 100, 2) 
                    : 0,
            ];
        });
    }

    /**
     * Get today's attendance summary.
     *
     * @return array
     */
    public function getTodaySummary(): array
    {
        $today = Carbon::today();

        $stats = Attendance::whereDate('date', $today)
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN status = "late" THEN 1 ELSE 0 END) as late
            ')
            ->first();

        $totalStudents = Student::count();

        return [
            'date' => $today->toDateString(),
            'total_students' => $totalStudents,
            'present' => $stats->present ?? 0,
            'absent' => $stats->absent ?? 0,
            'late' => $stats->late ?? 0,
            'total_recorded' => $stats->total ?? 0,
            'attendance_percentage' => ($stats->total ?? 0) > 0 
                ? round((($stats->present ?? 0) + ($stats->late ?? 0)) / ($stats->total ?? 1) * 100, 2) 
                : 0,
        ];
    }

    /**
     * Invalidate attendance cache.
     *
     * @return void
     */
    protected function invalidateCache(): void
    {
        // Clear all attendance-related cache
        Cache::flush(); // In production, use more specific cache tags
    }
}

