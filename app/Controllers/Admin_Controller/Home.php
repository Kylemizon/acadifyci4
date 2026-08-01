<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\AcademicCalendarModel;

class Home extends BaseController
{
    public function index()
    {
        $calendarModel = new AcademicCalendarModel();

        $data = [
            'academicContext' => $calendarModel->getContext(),
            'upcomingMilestones' => $calendarModel->getUpcomingMilestones(),
        ];

        return view('Admin/Templates/header') .
                view('Admin/Templates/sidebar') .
                view('Admin/Dashboard/main', $data) .
                view('Admin/Templates/footer');
    }
}
