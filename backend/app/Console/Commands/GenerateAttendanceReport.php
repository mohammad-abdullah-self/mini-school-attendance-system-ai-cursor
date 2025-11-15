<?php

namespace App\Console\Commands;

use App\Services\AttendanceService;
use Illuminate\Console\Command;

class GenerateAttendanceReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:generate-report {month} {class}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate monthly attendance report for a specific class';

    protected AttendanceService $attendanceService;

    /**
     * Create a new command instance.
     */
    public function __construct(AttendanceService $attendanceService)
    {
        parent::__construct();
        $this->attendanceService = $attendanceService;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $month = $this->argument('month');
        $class = $this->argument('class');

        // Validate month format
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $this->error('Invalid month format. Use YYYY-MM (e.g., 2024-01)');
            return Command::FAILURE;
        }

        $this->info("Generating attendance report for {$class} - {$month}...");

        try {
            $report = $this->attendanceService->generateMonthlyReport($month, $class);

            $this->info("\n=== Attendance Report ===");
            $this->info("Month: {$report['month']}");
            $this->info("Class: {$report['class']}");
            $this->info("Total Days: {$report['total_days']}");
            $this->info("Total Students: " . count($report['students']));

            $this->table(
                ['Name', 'Student ID', 'Present', 'Absent', 'Late', 'Total', 'Percentage'],
                collect($report['students'])->map(function ($student) {
                    return [
                        $student['name'],
                        $student['student_id'],
                        $student['present'],
                        $student['absent'],
                        $student['late'],
                        $student['total_recorded'],
                        $student['attendance_percentage'] . '%',
                    ];
                })->toArray()
            );

            // Save report to file (optional)
            $filename = storage_path("app/reports/attendance_{$class}_{$month}.json");
            if (!is_dir(dirname($filename))) {
                mkdir(dirname($filename), 0755, true);
            }
            file_put_contents($filename, json_encode($report, JSON_PRETTY_PRINT));
            $this->info("\nReport saved to: {$filename}");

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Error generating report: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
