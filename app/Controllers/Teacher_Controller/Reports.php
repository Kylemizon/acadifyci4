<?php

namespace App\Controllers\Teacher_Controller;

use App\Controllers\BaseController;
use App\Models\Teacher_Models\ReportsModel;

class Reports extends BaseController
{
    public function index(?string $reportTab = null)
    {
        $model = new ReportsModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        $reportTab = $reportTab ?? (string) ($this->request->getGet('report_tab') ?? 'school-register');
        if (! in_array($reportTab, ['school-register', 'daily-attendance', 'promotion', 'learner-progress'], true)) {
            $reportTab = 'school-register';
        }

        $data = $model->getPageData((int) $teacher['teacher_id']);
        $data['teacher'] = $teacher;
        $data['activeMenu'] = 'reports';
        $data['reportTab'] = $reportTab;

        $view = match ($reportTab) {
            'daily-attendance' => 'Teacher/Reports/DailyAttendanceReport/index',
            'promotion' => 'Teacher/Reports/PromotionReport/index',
            'learner-progress' => 'Teacher/Reports/LearnerProgressReport/index',
            default => 'Teacher/Reports/SchoolRegister/index',
        };

        return view('Teacher/Templates/header', ['activeMenu' => 'reports', 'teacher' => $teacher])
            . view('Teacher/Templates/sidebar', ['activeMenu' => 'reports', 'teacher' => $teacher])
            . view($view, $data)
            . view('Teacher/Templates/footer');
    }

    private function resolveTeacher(ReportsModel $model): ?array
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        return $model->ensureTeacherProfile($userId, (string) (session()->get('username') ?? ''));
    }
}