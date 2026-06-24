<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\StudentGradesModel;

class StudentGrades extends BaseController
{
    private StudentGradesModel $model;

    public function __construct()
    {
        $this->model = new StudentGradesModel();
    }

    public function index()
    {
        $search = trim((string) ($this->request->getGet('q') ?? ''));

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/StudentGrades/index', [
                'search' => $search,
                'submissionRows' => $this->model->getSubmissionRows($search),
                'statusCounts' => $this->model->getSubmissionStatusCounts(),
            ])
            . view('Admin/Templates/footer');
    }

    public function review(int $submissionId)
    {
        $reviewData = $this->model->getReviewData($submissionId);
        if (empty($reviewData)) {
            return redirect()->to(base_url('admin/view-student-grades'))->with('error', 'Grade submission record not found.');
        }

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/StudentGrades/review', $reviewData)
            . view('Admin/Templates/footer');
    }

    public function approve(int $submissionId)
    {
        $adminName = (string) (session()->get('username') ?? 'Administrator');

        if ($submissionId <= 0 || ! $this->model->approveSubmission($submissionId, $adminName)) {
            return redirect()->to(base_url('admin/view-student-grades/review/' . $submissionId))->with('error', 'Unable to approve grades.');
        }

        return redirect()->to(base_url('admin/view-student-grades/review/' . $submissionId))->with('success', 'Grades approved successfully.');
    }

    public function reject(int $submissionId)
    {
        $reason = trim((string) ($this->request->getPost('reason') ?? ''));
        $adminName = (string) (session()->get('username') ?? 'Administrator');

        if ($submissionId <= 0 || $reason === '' || ! $this->model->rejectSubmission($submissionId, $reason, $adminName)) {
            return redirect()->to(base_url('admin/view-student-grades/review/' . $submissionId))->with('error', 'Unable to reject grades.');
        }

        return redirect()->to(base_url('admin/view-student-grades/review/' . $submissionId))->with('success', 'Grades sent back to the teacher.');
    }

    public function returnToTeacher(int $submissionId)
    {
        $adminName = (string) (session()->get('username') ?? 'Administrator');

        if ($submissionId <= 0 || ! $this->model->returnSubmissionToTeacher($submissionId, $adminName)) {
            return redirect()->to(base_url('admin/view-student-grades/review/' . $submissionId))->with('error', 'Unable to return grades to teacher.');
        }

        return redirect()->to(base_url('admin/view-student-grades/review/' . $submissionId))->with('success', 'Submission returned to teacher successfully.');
    }
}