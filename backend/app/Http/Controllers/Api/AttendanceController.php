<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\Student;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class AttendanceController extends Controller
{
    protected AttendanceService $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    /**
     * Record bulk attendance.
     */
    public function bulkRecord(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:students,id',
            'attendance.*.date' => 'required|date',
            'attendance.*.status' => 'required|in:present,absent,late',
            'attendance.*.note' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $result = $this->attendanceService->recordBulkAttendance(
            $request->input('attendance'),
            $request->user()->id
        );

        if ($result['success']) {
            return response()->json([
                'message' => 'Attendance recorded successfully',
                'data' => $result,
            ], 201);
        }

        return response()->json([
            'message' => 'Some attendance records failed',
            'data' => $result,
        ], 400);
    }

    /**
     * Get monthly attendance report.
     */
    public function monthlyReport(Request $request, string $month, string $class): JsonResponse
    {
        $report = $this->attendanceService->generateMonthlyReport($month, $class);

        return response()->json([
            'data' => $report,
        ]);
    }

    /**
     * Get attendance statistics.
     */
    public function statistics(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'month' => 'required|date_format:Y-m',
            'class' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $stats = $this->attendanceService->calculateStatistics(
            $request->input('month'),
            $request->input('class')
        );

        return response()->json([
            'data' => $stats,
        ]);
    }

    /**
     * Get today's attendance summary.
     */
    public function todaySummary(): JsonResponse
    {
        $summary = $this->attendanceService->getTodaySummary();

        return response()->json([
            'data' => $summary,
        ]);
    }

    /**
     * Get students by class and section for attendance recording.
     */
    public function getStudentsForAttendance(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'class' => 'required|string',
            'section' => 'nullable|string',
            'date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $query = Student::where('class', $request->input('class'));

        if ($request->has('section')) {
            $query->where('section', $request->input('section'));
        }

        $students = $query->get();

        $date = $request->input('date', now()->toDateString());

        // Load existing attendance for the date
        $attendances = Attendance::whereDate('date', $date)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        $studentsWithAttendance = $students->map(function ($student) use ($attendances, $date) {
            $attendance = $attendances->get($student->id);
            return [
                'id' => $student->id,
                'name' => $student->name,
                'student_id' => $student->student_id,
                'class' => $student->class,
                'section' => $student->section,
                'photo' => $student->photo,
                'attendance' => $attendance ? new AttendanceResource($attendance) : null,
            ];
        });

        return response()->json([
            'data' => $studentsWithAttendance,
            'date' => $date,
        ]);
    }

    /**
     * Get student attendance history.
     */
    public function studentHistory(string $studentId, Request $request): JsonResponse
    {
        $student = Student::findOrFail($studentId);

        $query = Attendance::where('student_id', $studentId)
            ->with('recorder')
            ->orderBy('date', 'desc');

        // Filter by date range
        if ($request->has('start_date')) {
            $query->whereDate('date', '>=', $request->input('start_date'));
        }

        if ($request->has('end_date')) {
            $query->whereDate('date', '<=', $request->input('end_date'));
        }

        $perPage = $request->get('per_page', 15);
        $attendances = $query->paginate($perPage);

        return response()->json([
            'student' => new \App\Http\Resources\StudentResource($student),
            'data' => AttendanceResource::collection($attendances->items()),
            'meta' => [
                'current_page' => $attendances->currentPage(),
                'last_page' => $attendances->lastPage(),
                'per_page' => $attendances->perPage(),
                'total' => $attendances->total(),
            ],
        ]);
    }
}
