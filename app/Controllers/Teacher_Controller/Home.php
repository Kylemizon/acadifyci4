<?php

namespace App\Controllers\Teacher_Controller;

use App\Controllers\BaseController;
use App\Models\Teacher_Models\DashboardModel;

class Home extends BaseController
{
    public function index()
    {
        $model = new DashboardModel();
        $userId = (int) (session()->get('user_id') ?? 0);
        $teacher = $model->ensureTeacherProfile($userId, (string) (session()->get('username') ?? ''));

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        $requestedTab = (string) ($this->request->getGet('tab') ?? 'dashboard');
        if ($requestedTab === 'accounts') {
            $requestedTab = 'account';
        }

        if ($requestedTab !== 'dashboard') {
            return $this->redirectLegacyTab($requestedTab);
        }

        $todaySchedule = $model->getTodaySchedule((int) $teacher['teacher_id']);
        $dashboardStats = $model->getDashboardStats((int) $teacher['teacher_id']);
        $notifications = $model->getNotifications((int) $teacher['teacher_id']);

        $data = [
            'summary' => $model->getSummary(),
            'activeMenu' => 'dashboard',
            'teacher' => $teacher,
            'dashboardStats' => $dashboardStats,
            'todaySchedule' => $todaySchedule,
            'notifications' => $notifications,
        ];

        return view('Teacher/Templates/header', ['activeMenu' => 'dashboard', 'teacher' => $teacher])
            . view('Teacher/Templates/sidebar', ['activeMenu' => 'dashboard', 'teacher' => $teacher])
            . view('Teacher/Dashboard/index', $data)
            . view('Teacher/Templates/footer');
    }

    private function redirectLegacyTab(string $tab)
    {
        $map = [
            'classes' => 'teacher/class-list',
            'grades' => 'teacher/grades',
            'attendance' => 'teacher/attendance',
            'reports' => 'teacher/reports',
            'room-info' => 'teacher/room-info',
            'notifications' => 'teacher/notifications',
            'account' => 'teacher/account',
        ];

        $target = $map[$tab] ?? 'teacher/dashboard';
        return redirect()->to(site_url($target));
    }
}
