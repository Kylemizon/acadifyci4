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

        $notificationTab = $this->resolveNotificationTab();
        if (! in_array($notificationTab, ['all', 'announcements', 'alerts'], true)) {
            $notificationTab = 'all';
        }

        $data = $model->getPageData((int) $teacher['teacher_id'], $notificationTab);
        $data['teacher'] = $teacher;
        $data['activeMenu'] = 'notifications';

        $view = match ($notificationTab) {
            'announcements' => 'Teacher/Notifications/Announcements/index',
            'alerts' => 'Teacher/Notifications/Alerts/index',
            default => 'Teacher/Notifications/AllNotifications/index',
        };

        return view('Teacher/Templates/header', ['activeMenu' => 'notifications', 'teacher' => $teacher])
            . view('Teacher/Templates/sidebar', ['activeMenu' => 'notifications', 'teacher' => $teacher])
            . view($view, $data)
            . view('Teacher/Templates/footer');
    }

    private function resolveTeacher(NotificationsModel $model): ?array
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        return $model->ensureTeacherProfile($userId, (string) (session()->get('username') ?? ''));
    }

    private function resolveNotificationTab(): string
    {
        $requestedTab = trim((string) ($this->request->getGet('notification_tab') ?? ''));
        if ($requestedTab !== '') {
            return $requestedTab;
        }

        $currentPath = trim(parse_url(current_url(), PHP_URL_PATH), '/');
        if (preg_match('#^teacher/notifications/announcements$#', $currentPath) === 1) {
            return 'announcements';
        }

        if (preg_match('#^teacher/notifications/alerts$#', $currentPath) === 1) {
            return 'alerts';
        }

        return 'all';
    }
}