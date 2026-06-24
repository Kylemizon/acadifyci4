<?php

namespace App\Controllers\Teacher_Controller;

use App\Controllers\BaseController;
use App\Models\Teacher_Models\AttendanceModel;

class Attendance extends BaseController
{
    public function index()
    {
        $model = new AttendanceModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        $path = trim((string) parse_url(current_url(), PHP_URL_PATH), '/');
        $resolvedTab = match (true) {
            preg_match('#^teacher/attendance/sheet$#', $path) === 1 => 'sheet',
            preg_match('#^teacher/attendance/summary$#', $path) === 1 => 'summary',
            preg_match('#^teacher/attendance/reports$#', $path) === 1 => 'reports',
            preg_match('#^teacher/attendance/alerts$#', $path) === 1 => 'alerts',
            preg_match('#^teacher/attendance/take$#', $path) === 1 => 'take',
            default => (string) ($this->request->getGet('attendance_tab') ?? 'take'),
        };

        $data = $model->getPageData((int) $teacher['teacher_id'], [
            'schedule_id' => (int) ($this->request->getGet('schedule_id') ?? 0),
            'date' => (string) ($this->request->getGet('date') ?? date('Y-m-d')),
            'month' => (string) ($this->request->getGet('month') ?? date('Y-m')),
            'attendance_tab' => $resolvedTab,
        ]);

        $data['teacher'] = $teacher;
        $data['activeMenu'] = 'attendance';

        $attendanceTab = (string) ($data['attendance_tab'] ?? 'take');
        $view = match ($attendanceTab) {
            'sheet' => 'Teacher/Attendance/AttendanceSheet/index',
            'summary' => 'Teacher/Attendance/AttendanceSummary/index',
            'reports' => 'Teacher/Attendance/AttendanceReports/index',
            'alerts' => 'Teacher/Attendance/AttendanceAlerts/index',
            default => 'Teacher/Attendance/AttendanceSheet/index',
        };

        return view('Teacher/Templates/header', ['activeMenu' => 'attendance', 'teacher' => $teacher])
            . view('Teacher/Templates/sidebar', ['activeMenu' => 'attendance', 'teacher' => $teacher])
            . view($view, $data)
            . view('Teacher/Templates/footer');
    }

    public function saveAttendance()
    {
        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $date = (string) ($this->request->getPost('attendance_date') ?? date('Y-m-d'));
        $attendance = (array) ($this->request->getPost('attendance') ?? []);
        $submitMode = strtolower(trim((string) ($this->request->getPost('submit_mode') ?? 'draft')));
        $submissionStatus = $submitMode === 'submit' ? 'Submitted' : 'Draft';

        $model = new AttendanceModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || $scheduleId <= 0) {
            return redirect()->to(site_url('teacher/attendance'))->with('error', 'Invalid attendance request.');
        }

        $saved = $model->saveAttendance((int) $teacher['teacher_id'], $scheduleId, $date, $attendance, $submissionStatus);

        $targetUrl = site_url('teacher/attendance/sheet?schedule_id=' . $scheduleId . '&date=' . urlencode($date) . '&attendance_tab=sheet');

        if (! $saved) {
            $errorMessage = trim((string) $model->getLastAttendanceSaveError());
            if ($errorMessage === '') {
                $errorMessage = 'Unable to save attendance. Record may be locked or invalid.';
            }
            return redirect()->to($targetUrl)->with('error', $errorMessage);
        }

        $success = $submissionStatus === 'Submitted'
            ? 'Attendance submitted successfully.'
            : 'Attendance draft saved successfully.';

        return redirect()->to($targetUrl)->with('success', $success);
    }

    private function resolveTeacher(AttendanceModel $model): ?array
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        return $model->ensureTeacherProfile($userId, (string) (session()->get('username') ?? ''));
    }
}