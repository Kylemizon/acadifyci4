<?php

namespace App\Controllers\Teacher_Controller;

use App\Controllers\BaseController;
use App\Models\AcademicCalendarModel;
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

        if (! (new AcademicCalendarModel())->hasActiveSchoolYear()) {
            return view('Teacher/Templates/header', ['activeMenu' => 'attendance', 'teacher' => $teacher])
                . view('Teacher/Templates/sidebar', ['activeMenu' => 'attendance', 'teacher' => $teacher])
                . view('Shared/NoActiveSchoolYear', ['moduleLabel' => 'Attendance', 'isAdmin' => false])
                . view('Teacher/Templates/footer');
        }

        $path = trim(uri_string(), '/');
        $resolvedTab = match (true) {
            preg_match('#^teacher/attendance/sheet$#', $path) === 1 => 'sheet',
            preg_match('#^teacher/attendance/summary$#', $path) === 1 => 'summary',
            preg_match('#^teacher/attendance/reports$#', $path) === 1 => 'reports',
            preg_match('#^teacher/attendance/alerts$#', $path) === 1 => 'alerts',
            preg_match('#^teacher/attendance/take$#', $path) === 1 => 'take',
            default => (string) ($this->request->getGet('attendance_tab') ?? 'take'),
        };

        $filters = [
            'schedule_id' => (int) ($this->request->getGet('schedule_id') ?? 0),
            'month' => (string) ($this->request->getGet('month') ?? date('Y-m')),
            'attendance_tab' => $resolvedTab,
            'report_type' => (string) ($this->request->getGet('report_type') ?? 'monthly'),
            'date_from' => (string) ($this->request->getGet('date_from') ?? date('Y-m-01')),
            'date_to' => (string) ($this->request->getGet('date_to') ?? date('Y-m-t')),
            'student_id' => (int) ($this->request->getGet('student_id') ?? 0),
            'status' => (string) ($this->request->getGet('status') ?? 'all'),
            'priority' => (string) ($this->request->getGet('priority') ?? 'all'),
        ];

        $data = match ($resolvedTab) {
            'sheet' => $model->getSheetPageData((int) $teacher['teacher_id'], $filters),
            'summary' => $model->getSummaryPageData((int) $teacher['teacher_id'], $filters),
            'reports' => $model->getReportPageData((int) $teacher['teacher_id'], $filters),
            'alerts' => $model->getAlertsPageData((int) $teacher['teacher_id'], $filters),
            default => $model->getPageData((int) $teacher['teacher_id'], $filters),
        };

        $data['teacher'] = $teacher;
        $data['activeMenu'] = 'attendance';
        $data['attendance_tab'] = $resolvedTab;

        // Level 1 (active school year) already gated the whole module above.
        // Levels 2-3 (active term today, attendance_enabled for today's
        // phase) only affect whether TODAY's grid is recordable -- reuse
        // the existing submission-lock flag so the grid renders read-only
        // and the same "locked" banner explains why, without a separate
        // banner system.
        if (! in_array($resolvedTab, ['sheet', 'summary', 'reports', 'alerts'], true) && (int) ($data['selectedScheduleId'] ?? 0) > 0) {
            $gate = (new AcademicCalendarModel())->isAttendanceAllowedToday();
            if (! $gate['allowed']) {
                $data['submissionStatus']['can_edit'] = false;
                $data['submissionStatus']['label'] = 'Locked';
                $data['submissionStatus']['badge'] = 'bg-danger text-white';
            }
        }

        $view = match ($resolvedTab) {
            'sheet' => 'Teacher/Attendance/AttendanceSheet/index',
            'summary' => 'Teacher/Attendance/AttendanceSummary/index',
            'reports' => 'Teacher/Attendance/AttendanceReports/index',
            'alerts' => 'Teacher/Attendance/AttendanceAlerts/index',
            default => 'Teacher/Attendance/TakeAttendance/index',
        };

        return view('Teacher/Templates/header', ['activeMenu' => 'attendance', 'teacher' => $teacher])
            . view('Teacher/Templates/sidebar', ['activeMenu' => 'attendance', 'teacher' => $teacher])
            . view($view, $data)
            . view('Teacher/Templates/footer');
    }

    /**
     * AJAX: returns one month's student x date grid as JSON, used when the
     * teacher clicks a different month tab -- no full page reload.
     */
    public function gridData()
    {
        $model = new AttendanceModel();
        $teacher = $this->resolveTeacher($model);
        $scheduleId = (int) ($this->request->getGet('schedule_id') ?? 0);
        $month = (string) ($this->request->getGet('month') ?? date('Y-m'));

        if (! $teacher || $scheduleId <= 0) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'error' => 'Invalid request.']);
        }

        $grid = $model->getMonthlyGrid((int) $teacher['teacher_id'], $scheduleId, $month);

        return $this->response->setJSON([
            'ok' => true,
            'month' => $month,
            'today' => date('Y-m-d'),
            'grid' => $grid,
        ]);
    }

    /**
     * AJAX: saves one grid cell (one student, today only) from a click.
     */
    public function saveCell()
    {
        $model = new AttendanceModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'error' => 'Not logged in.']);
        }

        $gate = (new AcademicCalendarModel())->isAttendanceAllowedToday();
        if (! $gate['allowed']) {
            return $this->response->setStatusCode(423)->setJSON(['ok' => false, 'error' => $gate['reason']]);
        }

        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $studentId = (int) ($this->request->getPost('student_id') ?? 0);
        $status = (string) ($this->request->getPost('status') ?? '');

        $result = $model->saveCellStatus(
            (int) $teacher['teacher_id'],
            $scheduleId,
            $studentId,
            date('Y-m-d'),
            $status
        );

        if (! ($result['ok'] ?? false)) {
            return $this->response->setStatusCode(422)->setJSON($result);
        }

        return $this->response->setJSON($result);
    }

    /**
     * AJAX: batch-saves every pending double-click edit from the Attendance
     * Sheet's "Save Changes" button in one request.
     */
    public function saveSheet()
    {
        $model = new AttendanceModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'error' => 'Not logged in.']);
        }

        if (! (new AcademicCalendarModel())->hasActiveSchoolYear()) {
            return $this->response->setStatusCode(423)->setJSON(['ok' => false, 'error' => 'No active school year — attendance is locked.']);
        }

        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $changes = json_decode((string) ($this->request->getPost('changes') ?? '[]'), true);

        if ($scheduleId <= 0 || ! is_array($changes) || empty($changes)) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'error' => 'No changes to save.']);
        }

        $results = [];
        $failures = 0;

        foreach ($changes as $change) {
            $studentId = (int) ($change['student_id'] ?? 0);
            $date = (string) ($change['date'] ?? '');
            $status = (string) ($change['status'] ?? '');

            $result = $model->saveLedgerCellStatus((int) $teacher['teacher_id'], $scheduleId, $studentId, $date, $status);
            if (! ($result['ok'] ?? false)) {
                $failures++;
            }

            $results[] = $result + ['student_id' => $studentId, 'date' => $date];
        }

        return $this->response->setJSON([
            'ok' => $failures === 0,
            'saved' => count($changes) - $failures,
            'failed' => $failures,
            'results' => $results,
        ]);
    }

    /**
     * Streams the current class/month ledger as a CSV file (opens directly
     * in Excel) -- no extra library needed for a straightforward export.
     */
    public function exportSheet()
    {
        $model = new AttendanceModel();
        $teacher = $this->resolveTeacher($model);
        $scheduleId = (int) ($this->request->getGet('schedule_id') ?? 0);
        $month = (string) ($this->request->getGet('month') ?? date('Y-m'));

        if (! $teacher || $scheduleId <= 0) {
            return redirect()->to(site_url('teacher/attendance/sheet'))->with('error', 'Invalid export request.');
        }

        $class = $model->getClassDetailsBySchedule((int) $teacher['teacher_id'], $scheduleId);
        $sheet = $model->getSheetGrid((int) $teacher['teacher_id'], $scheduleId, $month);

        $label = trim((string) (($class['grade_name'] ?? '') . '-' . ($class['section_name'] ?? '')), '-');
        $filename = 'attendance-' . preg_replace('/[^A-Za-z0-9_-]/', '', $label ?: 'class') . '-' . $month . '.csv';

        $output = fopen('php://temp', 'w+');

        $header = ['Student Name'];
        foreach ($sheet['dates'] as $date) {
            $header[] = (string) ((int) substr($date, -2));
        }
        $header[] = 'Present';
        $header[] = 'Late';
        $header[] = 'Absent';
        $header[] = 'Excused';
        $header[] = 'Rate (%)';
        fputcsv($output, $header);

        foreach ($sheet['students'] as $student) {
            $studentId = (int) ($student['student_id'] ?? 0);
            $name = trim((string) (($student['last_name'] ?? '') . ', ' . ($student['first_name'] ?? '')), ', ');
            $stats = $sheet['stats'][$studentId] ?? ['present' => 0, 'late' => 0, 'absent' => 0, 'excused' => 0, 'rate' => 0];

            $row = [$name !== '' ? $name : 'Unknown'];
            foreach ($sheet['dates'] as $date) {
                $status = (string) ($sheet['matrix'][$studentId][$date] ?? '');
                $row[] = $status === '' ? '' : $status[0];
            }
            $row[] = $stats['present'] ?? 0;
            $row[] = $stats['late'] ?? 0;
            $row[] = $stats['absent'] ?? 0;
            $row[] = $stats['excused'] ?? 0;
            $row[] = $stats['rate'] ?? 0;
            fputcsv($output, $row);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }

    /**
     * Downloads the current report as CSV (opens directly in Excel).
     */
    public function exportReportCsv()
    {
        $model = new AttendanceModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('teacher/attendance/reports'))->with('error', 'Invalid export request.');
        }

        $report = $model->getReportPageData((int) $teacher['teacher_id'], $this->reportFilters());

        $output = fopen('php://temp', 'w+');
        $this->writeReportCsvRows($output, $report);
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $this->reportFilename($report, 'csv') . '"')
            ->setBody($csv);
    }

    /**
     * Downloads the current report as an HTML document served with a .doc
     * extension and the Word MIME type -- Word opens HTML files saved this
     * way, so this needs no extra library, though it isn't a native .docx.
     */
    public function exportReportWord()
    {
        $model = new AttendanceModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('teacher/attendance/reports'))->with('error', 'Invalid export request.');
        }

        $report = $model->getReportPageData((int) $teacher['teacher_id'], $this->reportFilters());
        $html = $this->renderReportHtml($report);

        return $this->response
            ->setHeader('Content-Type', 'application/msword; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $this->reportFilename($report, 'doc') . '"')
            ->setBody($html);
    }

    /**
     * AJAX: logs a Notify Parent / Generate Warning click as a real audit
     * entry (see AttendanceModel::logAlertAction() for why it stops there).
     */
    public function alertAction()
    {
        $model = new AttendanceModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'error' => 'Not logged in.']);
        }

        $studentId = (int) ($this->request->getPost('student_id') ?? 0);
        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $alertType = (string) ($this->request->getPost('alert_type') ?? '');
        $action = (string) ($this->request->getPost('action') ?? '');
        $message = (string) ($this->request->getPost('message') ?? '');

        if ($studentId <= 0 || $scheduleId <= 0 || $alertType === '') {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'error' => 'Invalid request.']);
        }

        $saved = $model->logAlertAction((int) $teacher['teacher_id'], $studentId, $scheduleId, $alertType, $action, $message);

        if (! $saved) {
            return $this->response->setStatusCode(422)->setJSON(['ok' => false, 'error' => 'Unable to log this action.']);
        }

        return $this->response->setJSON(['ok' => true]);
    }

    private function reportFilters(): array
    {
        return [
            'schedule_id' => (int) ($this->request->getGet('schedule_id') ?? 0),
            'report_type' => (string) ($this->request->getGet('report_type') ?? 'monthly'),
            'date_from' => (string) ($this->request->getGet('date_from') ?? date('Y-m-01')),
            'date_to' => (string) ($this->request->getGet('date_to') ?? date('Y-m-t')),
            'student_id' => (int) ($this->request->getGet('student_id') ?? 0),
        ];
    }

    private function reportFilename(array $report, string $extension): string
    {
        $class = is_array($report['selectedClass'] ?? null) ? $report['selectedClass'] : [];
        $label = trim((string) (($class['grade_name'] ?? '') . '-' . ($class['section_name'] ?? '')), '-');
        $label = preg_replace('/[^A-Za-z0-9_-]/', '', $label) ?: 'class';

        return 'attendance-report-' . $label . '-' . $report['dateFrom'] . '-to-' . $report['dateTo'] . '.' . $extension;
    }

    private function writeReportCsvRows($output, array $report): void
    {
        $reportType = (string) $report['reportType'];

        if ($reportType === 'daily') {
            fputcsv($output, ['Student Name', 'Status']);
            foreach ($report['rows'] as $row) {
                fputcsv($output, [$row['name'], $row['status'] !== '' ? $row['status'] : 'Not marked']);
            }
        } elseif ($reportType === 'student') {
            fputcsv($output, ['Date', 'Status']);
            foreach ($report['rows'] as $row) {
                fputcsv($output, [$row['date'], $row['status']]);
            }
        } else {
            fputcsv($output, ['Student Name', 'Present', 'Absent', 'Late', 'Excused', 'Attendance %']);
            foreach ($report['rows'] as $row) {
                fputcsv($output, [$row['name'], $row['present'], $row['absent'], $row['late'], $row['excused'], $row['rate']]);
            }
        }
    }

    private function renderReportHtml(array $report): string
    {
        $reportType = (string) $report['reportType'];
        $class = is_array($report['selectedClass'] ?? null) ? $report['selectedClass'] : [];
        $title = trim((string) (($class['grade_name'] ?? '') . ' - ' . ($class['section_name'] ?? '')), ' -') ?: 'Attendance Report';

        $bodyRows = '';
        if ($reportType === 'daily') {
            $bodyRows .= '<tr><th>Student Name</th><th>Status</th></tr>';
            foreach ($report['rows'] as $row) {
                $bodyRows .= '<tr><td>' . esc($row['name']) . '</td><td>' . esc($row['status'] !== '' ? $row['status'] : 'Not marked') . '</td></tr>';
            }
        } elseif ($reportType === 'student') {
            $bodyRows .= '<tr><th>Date</th><th>Status</th></tr>';
            foreach ($report['rows'] as $row) {
                $bodyRows .= '<tr><td>' . esc($row['date']) . '</td><td>' . esc($row['status']) . '</td></tr>';
            }
        } else {
            $bodyRows .= '<tr><th>Student Name</th><th>Present</th><th>Absent</th><th>Late</th><th>Excused</th><th>Attendance %</th></tr>';
            foreach ($report['rows'] as $row) {
                $bodyRows .= '<tr><td>' . esc($row['name']) . '</td><td>' . esc((string) $row['present']) . '</td><td>' . esc((string) $row['absent']) . '</td><td>' . esc((string) $row['late']) . '</td><td>' . esc((string) $row['excused']) . '</td><td>' . esc((string) $row['rate']) . '%</td></tr>';
            }
        }

        return '<html><head><meta charset="utf-8"><title>' . esc($title) . '</title></head><body>'
            . '<h2>' . esc($title) . '</h2>'
            . '<p>' . esc((string) $report['dateFrom']) . ' to ' . esc((string) $report['dateTo']) . '</p>'
            . '<table border="1" cellpadding="6" cellspacing="0">' . $bodyRows . '</table>'
            . '</body></html>';
    }

    public function saveAttendance()
    {
        $gate = (new AcademicCalendarModel())->isAttendanceAllowedToday();
        if (! $gate['allowed']) {
            return redirect()->to(site_url('teacher/attendance'))->with('error', $gate['reason']);
        }

        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $month = (string) ($this->request->getPost('month') ?? date('Y-m'));
        // Only today's attendance can ever be written -- ignore any
        // client-supplied date rather than trusting the form.
        $date = date('Y-m-d');
        $attendance = (array) ($this->request->getPost('attendance') ?? []);
        $submitMode = strtolower(trim((string) ($this->request->getPost('submit_mode') ?? 'draft')));
        $submissionStatus = $submitMode === 'submit' ? 'Submitted' : 'Draft';

        $model = new AttendanceModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || $scheduleId <= 0) {
            return redirect()->to(site_url('teacher/attendance'))->with('error', 'Invalid attendance request.');
        }

        $saved = $model->saveAttendance((int) $teacher['teacher_id'], $scheduleId, $date, $attendance, $submissionStatus);

        $targetUrl = site_url('teacher/attendance/sheet?schedule_id=' . $scheduleId . '&month=' . urlencode($month) . '&attendance_tab=sheet');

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
