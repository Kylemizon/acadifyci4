<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\AttendanceMonitoringModel;

class AttendanceMonitoring extends BaseController
{
    private AttendanceMonitoringModel $model;

    public function __construct()
    {
        $this->model = new AttendanceMonitoringModel();
    }

    public function index()
    {
        $search = trim((string) ($this->request->getGet('q') ?? ''));
        $date = trim((string) ($this->request->getGet('date') ?? ''));
        $gradeLevelId = (int) ($this->request->getGet('grade_level_id') ?? 0);

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/AttendanceMonitoring/index', [
                'search' => $search,
                'date' => $date,
                'gradeLevelId' => $gradeLevelId,
                'rows' => $this->model->getOverviewRows($search, $date, $gradeLevelId),
                'statusCounts' => $this->model->getStatusCounts($search, $date, $gradeLevelId),
                'gradeLevelOptions' => $this->model->getGradeLevelOptions(),
            ])
            . view('Admin/Templates/footer');
    }

    public function review(int $submissionId)
    {
        $data = $this->model->getReviewData($submissionId);
        if ($data === []) {
            return redirect()->to(base_url('admin/attendance-monitoring'))->with('error', 'Attendance record not found.');
        }

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/AttendanceMonitoring/review', $data)
            . view('Admin/Templates/footer');
    }

    public function approve(int $submissionId)
    {
        $adminName = (string) (session()->get('username') ?? 'Administrator');
        if (! $this->model->approveSubmission($submissionId, $adminName)) {
            return redirect()->to(base_url('admin/attendance-monitoring/review/' . $submissionId))->with('error', 'Unable to approve attendance.');
        }

        return redirect()->to(base_url('admin/attendance-monitoring/review/' . $submissionId))->with('success', 'Attendance approved and locked.');
    }

    public function reject(int $submissionId)
    {
        $reason = trim((string) ($this->request->getPost('reason') ?? ''));
        $adminName = (string) (session()->get('username') ?? 'Administrator');

        if ($reason === '' || ! $this->model->rejectSubmission($submissionId, $reason, $adminName)) {
            return redirect()->to(base_url('admin/attendance-monitoring/review/' . $submissionId))->with('error', 'Unable to reject attendance.');
        }

        return redirect()->to(base_url('admin/attendance-monitoring/review/' . $submissionId))->with('success', 'Attendance rejected and returned for correction.');
    }

    public function returnToTeacher(int $submissionId)
    {
        $adminName = (string) (session()->get('username') ?? 'Administrator');
        if (! $this->model->returnSubmissionToTeacher($submissionId, $adminName)) {
            return redirect()->to(base_url('admin/attendance-monitoring/review/' . $submissionId))->with('error', 'Unable to return attendance.');
        }

        return redirect()->to(base_url('admin/attendance-monitoring/review/' . $submissionId))->with('success', 'Attendance returned to teacher.');
    }
}
