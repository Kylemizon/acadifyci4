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
            'subject_id' => $subjectId,
            'search' => $search,
            'page' => $page,
            'per_page' => $perPage,
        ]);

        $data['teacher'] = $teacher;
        $data['activeMenu'] = 'classes';
        $data['search'] = $search;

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

    private function resolveTeacher(ClassListModel $model): ?array
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        return $model->ensureTeacherProfile($userId, (string) (session()->get('username') ?? ''));
    }
}
