<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\OnlineEnrollmentModel;

class OnlineEnrollment extends BaseController
{
    public function index()
    {
        $model = new OnlineEnrollmentModel();

        $filters = [
            'search' => trim((string) $this->request->getGet('q')),
            'status' => trim((string) $this->request->getGet('status')),
            'grade_level_id' => (int) ($this->request->getGet('grade_level_id') ?? 0),
            'date' => trim((string) $this->request->getGet('date')),
        ];

        return view('Admin/Templates/header', ['activeMenu' => 'online-enrollment'])
            . view('Admin/Templates/sidebar', ['activeMenu' => 'online-enrollment'])
            . view('Admin/OnlineEnrollment/index', [
                'activeMenu' => 'online-enrollment',
                'applications' => $model->getApplications($filters),
                'counts' => $model->getCounts(),
                'gradeLevelOptions' => $model->getGradeLevelOptions(),
                'filters' => $filters,
            ])
            . view('Admin/Templates/footer');
    }

    public function updateStatus(int $enrollmentId)
    {
        $status = (string) $this->request->getPost('status');
        $model = new OnlineEnrollmentModel();
        $result = $model->updateStatus($enrollmentId, $status);

        return redirect()->to(base_url('admin/online-enrollment'))
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function detail(int $enrollmentId)
    {
        $model = new OnlineEnrollmentModel();
        $application = $model->getApplicationDetail($enrollmentId);

        if (! $application) {
            return redirect()->to(base_url('admin/online-enrollment'))
                ->with('error', 'Application not found.');
        }

        return view('Admin/Templates/header', ['activeMenu' => 'online-enrollment'])
            . view('Admin/Templates/sidebar', ['activeMenu' => 'online-enrollment'])
            . view('Admin/OnlineEnrollment/detail', [
                'activeMenu' => 'online-enrollment',
                'application' => $application,
            ])
            . view('Admin/Templates/footer');
    }
}
