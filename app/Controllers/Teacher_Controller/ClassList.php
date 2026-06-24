<?php

namespace App\Controllers\Teacher_Controller;

use App\Controllers\BaseController;
use App\Models\Teacher_Models\ClassListModel;

class ClassList extends BaseController
{
    public function index()
    {
        $model = new ClassListModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        $gradeLevelId = (int) ($this->request->getGet('grade_level_id') ?? $this->request->getGet('grade_level') ?? 0);
        $subjectId = (int) ($this->request->getGet('subject_id') ?? $this->request->getGet('subject') ?? 0);
        $search = trim((string) ($this->request->getGet('search') ?? ''));
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $perPage = (int) ($this->request->getGet('per_page') ?? 10);

        $data = $model->getPageData((int) $teacher['teacher_id'], [
            'grade_level_id' => $gradeLevelId,
            'section_id' => (int) ($this->request->getGet('section_id') ?? 0),
            'schedule_id' => (int) ($this->request->getGet('schedule_id') ?? 0),
            'quarter' => (string) ($this->request->getGet('quarter') ?? 'Q1'),
            'date' => (string) ($this->request->getGet('date') ?? date('Y-m-d')),
            'month' => (string) ($this->request->getGet('month') ?? date('Y-m')),
            'class_tab' => (string) ($this->request->getGet('class_tab') ?? 'students'),
            'subject_id' => $subjectId,
            'search' => $search,
            'page' => $page,
            'per_page' => $perPage,
        ]);

        $data['teacher'] = $teacher;
        $data['activeMenu'] = 'classes';
        $data['search'] = $search;

        $classTab = (string) ($data['class_tab'] ?? 'students');
        if (! in_array($classTab, ['students', 'attendance', 'grades', 'reports'], true)) {
            $classTab = 'students';
        }

        $data['class_tab'] = $classTab;
        $data['classContentView'] = match ($classTab) {
            'attendance' => 'Teacher/ClassList/Attendance',
            'grades' => 'Teacher/ClassList/Grades',
            'reports' => 'Teacher/ClassList/Reports',
            default => 'Teacher/ClassList/Students',
        };

        $currentUrl = current_url();
        $queryString = (string) ($this->request->getServer('QUERY_STRING') ?? '');
        if ($queryString !== '') {
            $currentUrl .= '?' . $queryString;
        }
        session()->set('teacher_class_list_url', $currentUrl);

        return view('Teacher/Templates/header', ['activeMenu' => 'classes', 'teacher' => $teacher])
            . view('Teacher/Templates/sidebar', ['activeMenu' => 'classes', 'teacher' => $teacher])
            . view('Teacher/ClassList/Students', $data)
            . view('Teacher/Templates/footer');
    }

    public function show($scheduleId)
    {
        if (! is_numeric($scheduleId) || (int) $scheduleId <= 0) {
            $fallback = (string) (session()->get('teacher_class_list_url') ?? site_url('teacher/class-list'));
            return redirect()->to($fallback);
        }

        $scheduleId = (int) $scheduleId;
        $model = new ClassListModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        $data = $model->getPageData((int) $teacher['teacher_id'], [
            'grade_level_id' => (int) ($this->request->getGet('grade_level_id') ?? 0),
            'section_id' => (int) ($this->request->getGet('section_id') ?? 0),
            'schedule_id' => $scheduleId,
            'quarter' => (string) ($this->request->getGet('quarter') ?? 'Q1'),
            'date' => (string) ($this->request->getGet('date') ?? date('Y-m-d')),
            'month' => (string) ($this->request->getGet('month') ?? date('Y-m')),
            'class_tab' => 'students',
            'subject_id' => (int) ($this->request->getGet('subject_id') ?? 0),
            'search' => trim((string) ($this->request->getGet('search') ?? '')),
            'page' => max(1, (int) ($this->request->getGet('page') ?? 1)),
            'per_page' => (int) ($this->request->getGet('per_page') ?? 10),
        ]);

        if (empty($data['selectedClass'])) {
            $fallback = (string) (session()->get('teacher_class_list_url') ?? site_url('teacher/class-list'));
            return redirect()->to($fallback)->with('error', 'Class not found.');
        }

        $data['teacher'] = $teacher;
        $data['activeMenu'] = 'classes';

        return view('Teacher/Templates/header', ['activeMenu' => 'classes', 'teacher' => $teacher])
            . view('Teacher/Templates/sidebar', ['activeMenu' => 'classes', 'teacher' => $teacher])
            . view('Teacher/ClassList/StudentList', $data)
            . view('Teacher/Templates/footer');
    }

    public function showAssignment($assignId)
    {
        if (! is_numeric($assignId) || (int) $assignId <= 0) {
            $fallback = (string) (session()->get('teacher_class_list_url') ?? site_url('teacher/class-list'));
            return redirect()->to($fallback);
        }

        $assignId = (int) $assignId;
        $model = new ClassListModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        $assignment = $model->getAssignmentDetailsById((int) $teacher['teacher_id'], $assignId);
        if (! $assignment) {
            $fallback = (string) (session()->get('teacher_class_list_url') ?? site_url('teacher/class-list'));
            return redirect()->to($fallback)->with('error', 'Class assignment not found.');
        }

        $gradeLevelId = (int) ($this->request->getGet('grade_level_id') ?? 0);
        $subjectId = (int) ($this->request->getGet('subject_id') ?? 0);
        $sectionId = (int) ($assignment['section_id'] ?? 0);
        $students = $sectionId > 0 ? $model->getStudentsBySection($sectionId, false) : [];

        $data = $model->getPageData((int) $teacher['teacher_id'], [
            'grade_level_id' => $gradeLevelId,
            'section_id' => $sectionId,
            'schedule_id' => 0,
            'quarter' => (string) ($this->request->getGet('quarter') ?? 'Q1'),
            'date' => (string) ($this->request->getGet('date') ?? date('Y-m-d')),
            'month' => (string) ($this->request->getGet('month') ?? date('Y-m')),
            'class_tab' => 'students',
            'subject_id' => $subjectId,
            'search' => trim((string) ($this->request->getGet('search') ?? '')),
            'page' => max(1, (int) ($this->request->getGet('page') ?? 1)),
            'per_page' => (int) ($this->request->getGet('per_page') ?? 10),
        ]);

        $data['teacher'] = $teacher;
        $data['activeMenu'] = 'classes';
        $data['selectedClass'] = $assignment;
        $data['classStudents'] = $students;

        return view('Teacher/Templates/header', ['activeMenu' => 'classes', 'teacher' => $teacher])
            . view('Teacher/Templates/sidebar', ['activeMenu' => 'classes', 'teacher' => $teacher])
            . view('Teacher/ClassList/StudentList', $data)
            . view('Teacher/Templates/footer');
    }

    public function storeStudent()
    {
        $context = $this->readStudentContextFromPost();
        $model = new ClassListModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || $context['schedule_id'] <= 0) {
            return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'students']))->with('error', 'Invalid student request.');
        }

        $saved = $model->createStudentForSchedule((int) $teacher['teacher_id'], $context['schedule_id'], [
            'student_no' => (string) ($this->request->getPost('student_no') ?? ''),
            'first_name' => (string) ($this->request->getPost('first_name') ?? ''),
            'mid_name' => (string) ($this->request->getPost('mid_name') ?? ''),
            'last_name' => (string) ($this->request->getPost('last_name') ?? ''),
            'gender' => (string) ($this->request->getPost('gender') ?? ''),
            'status' => (string) ($this->request->getPost('status') ?? 'Active'),
        ]);

        if (! $saved) {
            return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'students']))->with('error', 'Unable to add student. Check required fields or duplicate data.');
        }

        return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'students']))->with('success', 'Student added successfully.');
    }

    public function updateStudent()
    {
        $context = $this->readStudentContextFromPost();
        $studentId = (int) ($this->request->getPost('student_id') ?? 0);

        $model = new ClassListModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || $context['schedule_id'] <= 0 || $studentId <= 0) {
            return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'students']))->with('error', 'Invalid student update request.');
        }

        $updated = $model->updateStudentForSchedule((int) $teacher['teacher_id'], $context['schedule_id'], $studentId, [
            'student_no' => (string) ($this->request->getPost('student_no') ?? ''),
            'first_name' => (string) ($this->request->getPost('first_name') ?? ''),
            'mid_name' => (string) ($this->request->getPost('mid_name') ?? ''),
            'last_name' => (string) ($this->request->getPost('last_name') ?? ''),
            'gender' => (string) ($this->request->getPost('gender') ?? ''),
            'status' => (string) ($this->request->getPost('status') ?? 'Active'),
        ]);

        if (! $updated) {
            return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'students']))->with('error', 'Unable to update student.');
        }

        return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'students']))->with('success', 'Student updated successfully.');
    }

    public function deleteStudent()
    {
        $context = $this->readStudentContextFromPost();
        $studentId = (int) ($this->request->getPost('student_id') ?? 0);

        $model = new ClassListModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || $context['schedule_id'] <= 0 || $studentId <= 0) {
            return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'students']))->with('error', 'Invalid student delete request.');
        }

        $deleted = $model->deleteStudentForSchedule((int) $teacher['teacher_id'], $context['schedule_id'], $studentId);

        if (! $deleted) {
            return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'students']))->with('error', 'Unable to remove student.');
        }

        return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'students']))->with('success', 'Student removed from class list.');
    }

    public function saveAttendance()
    {
        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $date = (string) ($this->request->getPost('attendance_date') ?? date('Y-m-d'));
        $month = (string) ($this->request->getPost('month') ?? date('Y-m'));
        $quarter = (string) ($this->request->getPost('quarter') ?? 'Q1');
        $gradeLevelId = (int) ($this->request->getPost('grade_level_id') ?? 0);
        $sectionId = (int) ($this->request->getPost('section_id') ?? 0);
        $subject = trim((string) ($this->request->getPost('subject') ?? ''));
        $attendance = (array) ($this->request->getPost('attendance') ?? []);

        $model = new ClassListModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || $scheduleId <= 0) {
            return redirect()->to($this->buildClassListUrl([
                'class_tab' => 'attendance',
                'schedule_id' => $scheduleId,
                'grade_level_id' => $gradeLevelId,
                'section_id' => $sectionId,
                'quarter' => $quarter,
                'date' => $date,
                'month' => $month,
                'subject' => $subject,
            ]))->with('error', 'Invalid attendance request.');
        }

        $saved = $model->saveAttendance((int) $teacher['teacher_id'], $scheduleId, $date, $attendance);

        if (! $saved) {
            return redirect()->to($this->buildClassListUrl([
                'class_tab' => 'attendance',
                'schedule_id' => $scheduleId,
                'grade_level_id' => $gradeLevelId,
                'section_id' => $sectionId,
                'quarter' => $quarter,
                'date' => $date,
                'month' => $month,
                'subject' => $subject,
            ]))->with('error', 'Unable to save attendance.');
        }

        return redirect()->to($this->buildClassListUrl([
            'class_tab' => 'attendance',
            'schedule_id' => $scheduleId,
            'grade_level_id' => $gradeLevelId,
            'section_id' => $sectionId,
            'quarter' => $quarter,
            'date' => $date,
            'month' => $month,
            'subject' => $subject,
        ]))->with('success', 'Attendance saved successfully.');
    }

    public function saveGrades()
    {
        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $quarter = (string) ($this->request->getPost('quarter') ?? 'Q1');
        $date = (string) ($this->request->getPost('date') ?? date('Y-m-d'));
        $month = (string) ($this->request->getPost('month') ?? date('Y-m'));
        $gradeLevelId = (int) ($this->request->getPost('grade_level_id') ?? 0);
        $sectionId = (int) ($this->request->getPost('section_id') ?? 0);
        $subject = trim((string) ($this->request->getPost('subject') ?? ''));
        $grades = (array) ($this->request->getPost('grades') ?? []);

        $model = new ClassListModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || $scheduleId <= 0) {
            return redirect()->to($this->buildClassListUrl([
                'class_tab' => 'grades',
                'schedule_id' => $scheduleId,
                'grade_level_id' => $gradeLevelId,
                'section_id' => $sectionId,
                'quarter' => $quarter,
                'date' => $date,
                'month' => $month,
                'subject' => $subject,
            ]))->with('error', 'Invalid grade request.');
        }

        $saved = $model->saveGrades((int) $teacher['teacher_id'], $scheduleId, $quarter, $grades);

        if (! $saved) {
            return redirect()->to($this->buildClassListUrl([
                'class_tab' => 'grades',
                'schedule_id' => $scheduleId,
                'grade_level_id' => $gradeLevelId,
                'section_id' => $sectionId,
                'quarter' => $quarter,
                'date' => $date,
                'month' => $month,
                'subject' => $subject,
            ]))->with('error', 'Unable to save grades. Grades may be locked.');
        }

        return redirect()->to($this->buildClassListUrl([
            'class_tab' => 'grades',
            'schedule_id' => $scheduleId,
            'grade_level_id' => $gradeLevelId,
            'section_id' => $sectionId,
            'quarter' => $quarter,
            'date' => $date,
            'month' => $month,
            'subject' => $subject,
        ]))->with('success', 'Grades saved as draft.');
    }

    public function submitGrades()
    {
        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $quarter = (string) ($this->request->getPost('quarter') ?? 'Q1');
        $date = (string) ($this->request->getPost('date') ?? date('Y-m-d'));
        $month = (string) ($this->request->getPost('month') ?? date('Y-m'));
        $gradeLevelId = (int) ($this->request->getPost('grade_level_id') ?? 0);
        $sectionId = (int) ($this->request->getPost('section_id') ?? 0);
        $subject = trim((string) ($this->request->getPost('subject') ?? ''));

        $model = new ClassListModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || $scheduleId <= 0) {
            return redirect()->to($this->buildClassListUrl([
                'class_tab' => 'grades',
                'schedule_id' => $scheduleId,
                'grade_level_id' => $gradeLevelId,
                'section_id' => $sectionId,
                'quarter' => $quarter,
                'date' => $date,
                'month' => $month,
                'subject' => $subject,
            ]))->with('error', 'Invalid grade request.');
        }

        $submitted = $model->submitGrades((int) $teacher['teacher_id'], $scheduleId, $quarter);

        if (! $submitted) {
            return redirect()->to($this->buildClassListUrl([
                'class_tab' => 'grades',
                'schedule_id' => $scheduleId,
                'grade_level_id' => $gradeLevelId,
                'section_id' => $sectionId,
                'quarter' => $quarter,
                'date' => $date,
                'month' => $month,
                'subject' => $subject,
            ]))->with('error', 'Unable to submit grades.');
        }

        return redirect()->to($this->buildClassListUrl([
            'class_tab' => 'grades',
            'schedule_id' => $scheduleId,
            'grade_level_id' => $gradeLevelId,
            'section_id' => $sectionId,
            'quarter' => $quarter,
            'date' => $date,
            'month' => $month,
            'subject' => $subject,
        ]))->with('success', 'Grades submitted successfully.');
    }

    public function lockGrades()
    {
        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $quarter = (string) ($this->request->getPost('quarter') ?? 'Q1');
        $date = (string) ($this->request->getPost('date') ?? date('Y-m-d'));
        $month = (string) ($this->request->getPost('month') ?? date('Y-m'));
        $gradeLevelId = (int) ($this->request->getPost('grade_level_id') ?? 0);
        $sectionId = (int) ($this->request->getPost('section_id') ?? 0);
        $subject = trim((string) ($this->request->getPost('subject') ?? ''));

        $model = new ClassListModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || $scheduleId <= 0) {
            return redirect()->to($this->buildClassListUrl([
                'class_tab' => 'grades',
                'schedule_id' => $scheduleId,
                'grade_level_id' => $gradeLevelId,
                'section_id' => $sectionId,
                'quarter' => $quarter,
                'date' => $date,
                'month' => $month,
                'subject' => $subject,
            ]))->with('error', 'Invalid grade request.');
        }

        $locked = $model->lockGrades((int) $teacher['teacher_id'], $scheduleId, $quarter);

        if (! $locked) {
            return redirect()->to($this->buildClassListUrl([
                'class_tab' => 'grades',
                'schedule_id' => $scheduleId,
                'grade_level_id' => $gradeLevelId,
                'section_id' => $sectionId,
                'quarter' => $quarter,
                'date' => $date,
                'month' => $month,
                'subject' => $subject,
            ]))->with('error', 'Unable to lock grades.');
        }

        return redirect()->to($this->buildClassListUrl([
            'class_tab' => 'grades',
            'schedule_id' => $scheduleId,
            'grade_level_id' => $gradeLevelId,
            'section_id' => $sectionId,
            'quarter' => $quarter,
            'date' => $date,
            'month' => $month,
            'subject' => $subject,
        ]))->with('success', 'Grades locked successfully.');
    }

    public function exportRegisterCsv()
    {
        $model = new ClassListModel();
        $teacher = $this->resolveTeacher($model);
        $context = $this->readReportContext();

        if (! $teacher || $context['schedule_id'] <= 0) {
            return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'reports']))->with('error', 'Invalid register export request.');
        }

        $class = $model->getClassDetailsBySchedule((int) $teacher['teacher_id'], $context['schedule_id']);
        if (! $class) {
            return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'reports']))->with('error', 'Class not found for export.');
        }

        $sectionId = (int) ($class['section_id'] ?? 0);
        $students = $sectionId > 0 ? $model->getStudentsBySection($sectionId) : [];

        $rows = [[
            'Student ID',
            'First Name',
            'Middle Name',
            'Last Name',
            'Gender',
            'Status',
        ]];

        foreach ($students as $student) {
            $rows[] = [
                (string) ($student['student_id'] ?? ''),
                (string) ($student['first_name'] ?? ''),
                (string) ($student['mid_name'] ?? ''),
                (string) ($student['last_name'] ?? ''),
                (string) ($student['gender'] ?? ''),
                (string) ($student['status'] ?? 'Active'),
            ];
        }

        $classLabel = trim((string) (($class['grade_name'] ?? '') . '-' . ($class['section_name'] ?? '')));
        $fileName = 'class_register_' . $this->slugify($classLabel) . '_' . date('Ymd_His') . '.csv';

        return $this->csvResponse($fileName, $rows);
    }

    public function exportAttendanceCsv()
    {
        $model = new ClassListModel();
        $teacher = $this->resolveTeacher($model);
        $context = $this->readReportContext();

        if (! $teacher || $context['schedule_id'] <= 0) {
            return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'reports']))->with('error', 'Invalid attendance export request.');
        }

        $class = $model->getClassDetailsBySchedule((int) $teacher['teacher_id'], $context['schedule_id']);
        if (! $class) {
            return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'reports']))->with('error', 'Class not found for export.');
        }

        $sectionId = (int) ($class['section_id'] ?? 0);
        $attendanceCalendar = $sectionId > 0 ? $model->getAttendanceCalendarBySection($sectionId, $context['month']) : [];
        ksort($attendanceCalendar);

        $rows = [[
            'Date',
            'Present',
            'Absent',
            'Late',
            'Total Marked',
        ]];

        foreach ($attendanceCalendar as $date => $item) {
            $present = (int) ($item['present'] ?? 0);
            $absent = (int) ($item['absent'] ?? 0);
            $late = (int) ($item['late'] ?? 0);

            $rows[] = [
                (string) $date,
                (string) $present,
                (string) $absent,
                (string) $late,
                (string) ($present + $absent + $late),
            ];
        }

        $classLabel = trim((string) (($class['grade_name'] ?? '') . '-' . ($class['section_name'] ?? '')));
        $fileName = 'attendance_summary_' . $this->slugify($classLabel) . '_' . $this->slugify($context['month']) . '.csv';

        return $this->csvResponse($fileName, $rows);
    }

    public function exportGradesCsv()
    {
        $model = new ClassListModel();
        $teacher = $this->resolveTeacher($model);
        $context = $this->readReportContext();

        if (! $teacher || $context['schedule_id'] <= 0) {
            return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'reports']))->with('error', 'Invalid grades export request.');
        }

        $class = $model->getClassDetailsBySchedule((int) $teacher['teacher_id'], $context['schedule_id']);
        if (! $class) {
            return redirect()->to($this->buildClassListUrl($context + ['class_tab' => 'reports']))->with('error', 'Class not found for export.');
        }

        $sectionId = (int) ($class['section_id'] ?? 0);
        $subjectId = (int) ($class['subject_id'] ?? 0);
        $gradeRows = ($sectionId > 0 && $subjectId > 0)
            ? $model->getGradesForClass($sectionId, $subjectId, $context['quarter'])
            : [];

        $rows = [[
            'Student ID',
            'Student Name',
            'Quarter',
            'Grade',
            'Remarks',
        ]];

        foreach ($gradeRows as $item) {
            $rows[] = [
                (string) ($item['student_id'] ?? ''),
                (string) ($item['student_name'] ?? ''),
                $context['quarter'],
                (string) round((float) ($item['grade'] ?? 0), 2),
                (string) ($item['remarks'] ?? ''),
            ];
        }

        $classLabel = trim((string) (($class['grade_name'] ?? '') . '-' . ($class['section_name'] ?? '')));
        $fileName = 'grade_report_' . $this->slugify($classLabel) . '_' . $this->slugify($context['quarter']) . '.csv';

        return $this->csvResponse($fileName, $rows);
    }

    private function resolveTeacher(ClassListModel $model): ?array
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        return $model->ensureTeacherProfile($userId, (string) (session()->get('username') ?? ''));
    }

    private function buildClassListUrl(array $params = []): string
    {
        $clean = [];
        foreach ($params as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }
            $clean[$key] = $value;
        }

        return site_url('teacher/class-list?' . http_build_query($clean));
    }

    private function readReportContext(): array
    {
        return [
            'grade_level_id' => (int) ($this->request->getGet('grade_level_id') ?? 0),
            'section_id' => (int) ($this->request->getGet('section_id') ?? 0),
            'schedule_id' => (int) ($this->request->getGet('schedule_id') ?? 0),
            'quarter' => (string) ($this->request->getGet('quarter') ?? 'Q1'),
            'date' => (string) ($this->request->getGet('date') ?? date('Y-m-d')),
            'month' => (string) ($this->request->getGet('month') ?? date('Y-m')),
            'subject' => trim((string) ($this->request->getGet('subject') ?? '')),
        ];
    }

    private function readStudentContextFromPost(): array
    {
        return [
            'grade_level_id' => (int) ($this->request->getPost('grade_level_id') ?? 0),
            'section_id' => (int) ($this->request->getPost('section_id') ?? 0),
            'schedule_id' => (int) ($this->request->getPost('schedule_id') ?? 0),
            'quarter' => (string) ($this->request->getPost('quarter') ?? 'Q1'),
            'date' => (string) ($this->request->getPost('date') ?? date('Y-m-d')),
            'month' => (string) ($this->request->getPost('month') ?? date('Y-m')),
            'subject' => trim((string) ($this->request->getPost('subject') ?? '')),
            'student_search' => trim((string) ($this->request->getPost('student_search') ?? '')),
        ];
    }

    private function csvResponse(string $fileName, array $rows)
    {
        $stream = fopen('php://temp', 'r+');
        foreach ($rows as $row) {
            fputcsv($stream, $row);
        }
        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->setBody((string) $csv);
    }

    private function slugify(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '_', $value) ?? '';
        $value = trim($value, '_');
        return $value !== '' ? $value : 'class';
    }
}