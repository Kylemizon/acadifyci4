<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\AdminNotificationsModel;

class Notifications extends BaseController
{
    public function index()
    {
        $model = new AdminNotificationsModel();

        $data = [
            'activeMenu' => 'notifications',
            'feed' => $model->getUnifiedFeed(),
        ];

        return view('Admin/Templates/header', ['activeMenu' => 'notifications'])
            . view('Admin/Templates/sidebar', ['activeMenu' => 'notifications'])
            . view('Admin/Notifications/index', $data)
            . view('Admin/Templates/footer');
    }
}
