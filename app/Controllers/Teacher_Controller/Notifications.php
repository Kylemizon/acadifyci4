<?php

namespace App\Controllers\Teacher_Controller;

use App\Controllers\BaseController;
use App\Models\Teacher_Models\NotificationsModel;

class Notifications extends BaseController
{
    public function index()
    {
        $model = new NotificationsModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        $data = [
            'feed' => $model->getUnifiedFeed((int) $teacher['teacher_id']),
            'teacher' => $teacher,
            'activeMenu' => 'notifications',
        ];

        return view('Teacher/Templates/header', ['activeMenu' => 'notifications', 'teacher' => $teacher])
            . view('Teacher/Templates/sidebar', ['activeMenu' => 'notifications', 'teacher' => $teacher])
            . view('Teacher/Notifications/index', $data)
            . view('Teacher/Templates/footer');
    }

    /**
     * The old Announcements/Alerts tabs are now just client-side filters on
     * one page -- these redirect any stale links/bookmarks there instead.
     */
    public function announcements()
    {
        return redirect()->to(site_url('teacher/notifications?tab=announcements'));
    }

    public function alerts()
    {
        return redirect()->to(site_url('teacher/notifications?tab=alerts'));
    }

    private function resolveTeacher(NotificationsModel $model): ?array
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        return $model->ensureTeacherProfile($userId, (string) (session()->get('username') ?? ''));
    }
}
