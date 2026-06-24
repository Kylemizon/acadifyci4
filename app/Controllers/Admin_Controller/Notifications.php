<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\AnnouncementModel;

class Notifications extends BaseController
{
    private AnnouncementModel $model;

    public function __construct()
    {
        $this->model = new AnnouncementModel();
    }

    public function index()
    {
        $allowedAudiences = ['Administrators', 'All', 'Teachers', 'Parents', 'Students'];
        $requestedAudience = trim((string) ($this->request->getGet('audience') ?? 'Administrators'));
        $activeAudience = in_array($requestedAudience, $allowedAudiences, true) ? $requestedAudience : 'Administrators';

        $notifications = $this->model->getAudienceNotifications($activeAudience);

        $data = [
            'activeMenu' => 'notifications',
            'activeAudience' => $activeAudience,
            'notifications' => $notifications,
            'notificationCount' => count($notifications),
            'supportsAnnouncementFields' => $this->model->hasAnnouncementFields(),
            'audienceOptions' => $allowedAudiences,
        ];

        return view('Admin/Templates/header', ['activeMenu' => 'notifications'])
            . view('Admin/Templates/sidebar', ['activeMenu' => 'notifications'])
            . view('Admin/Notifications/index', $data)
            . view('Admin/Templates/footer');
    }
}