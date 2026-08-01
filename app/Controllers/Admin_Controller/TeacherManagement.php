<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\TeacherManagementModel;

class TeacherManagement extends BaseController
{
    private TeacherManagementModel $model;

    public function __construct()
    {
        $this->model = new TeacherManagementModel();
    }

    public function index()
    {
        $allowedTabs = ['add', 'list', 'submissions'];
        $requestedTab = (string) ($this->request->getGet('tab') ?? 'list');
        $activeTab = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'list';

        $teachers = $this->model->getTeachers();
        $gradeSubmissions = $this->model->getGradeSubmissions();

        $activeCount = 0;
        foreach ($teachers as $teacher) {
            if (strtolower((string) ($teacher['status'] ?? '')) === 'active') {
                $activeCount++;
            }
        }

        $pendingSubmissions = 0;
        foreach ($gradeSubmissions as $submission) {
            if (($submission['status'] ?? '') !== 'Locked') {
                $pendingSubmissions++;
            }
        }

        $data = [
            'activeTab' => $activeTab,
            'teachers' => $teachers,
            'teacherDependencyCounts' => $this->model->getTeacherDependencyCountsMap(),
            'gradeSubmissions' => $gradeSubmissions,
            'summary' => [
                'total' => count($teachers),
                'active' => $activeCount,
                'inactive' => count($teachers) - $activeCount,
                'pendingSubmissions' => $pendingSubmissions,
            ],
        ];

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Teacher Management/index', $data)
            . view('Admin/Templates/footer');
    }

    public function store()
    {
        $payload = $this->buildTeacherPayload(true);
        if ($payload === null) {
            return $this->redirectWithError('add', 'Please complete required teacher fields.');
        }

        if ($this->model->usernameExists($payload['username'])) {
            return $this->redirectWithError('add', 'Email/username already exists.');
        }

        if (! $this->model->createTeacher($payload)) {
            return $this->redirectWithError('add', 'Unable to create teacher account.');
        }

        $message = 'Teacher created successfully.';
        if ($payload['password_was_generated'] ?? false) {
            $message .= ' Temporary password: ' . $payload['password'] . ' (share this with the teacher -- it will not be shown again).';
        }

        return $this->redirectWithSuccess('list', $message);
    }

    public function update(int $teacherId)
    {
        $payload = $this->buildTeacherPayload(false);
        if ($teacherId <= 0 || $payload === null) {
            return $this->redirectWithError('list', 'Invalid teacher update request.');
        }

        $excludeUserId = (int) ($this->request->getPost('user_id') ?? 0);
        if ($this->model->usernameExists($payload['username'], $excludeUserId > 0 ? $excludeUserId : null)) {
            return $this->redirectWithError('list', 'Email/username already exists.');
        }

        if (! $this->model->updateTeacher($teacherId, $payload)) {
            return $this->redirectWithError('list', 'Unable to update teacher profile.');
        }

        return $this->redirectWithSuccess('list', 'Teacher updated successfully.');
    }

    public function delete(int $teacherId)
    {
        if ($teacherId <= 0 || ! $this->model->deactivateTeacher($teacherId)) {
            return $this->redirectWithError('list', 'Unable to deactivate teacher.');
        }

        return $this->redirectWithSuccess('list', 'Teacher deactivated successfully.');
    }

    public function destroy(int $teacherId)
    {
        if ($teacherId <= 0) {
            return $this->redirectWithError('list', 'Invalid teacher deletion request.');
        }

        $dependency = $this->model->getTeacherDependencyCountFor($teacherId);
        if ((int) ($dependency['total'] ?? 0) > 0) {
            return $this->redirectWithError(
                'list',
                'Cannot hard delete teacher. Remove dependencies first (Schedules: '
                . (int) ($dependency['schedules'] ?? 0)
                . ', Assignments: '
                . (int) ($dependency['assignments'] ?? 0)
                . ').'
            );
        }

        if (! $this->model->hardDeleteTeacher($teacherId)) {
            return $this->redirectWithError('list', 'Unable to hard delete teacher profile.');
        }

        return $this->redirectWithSuccess('list', 'Teacher permanently deleted.');
    }

    public function lockSubmission(int $submissionId)
    {
        if ($submissionId <= 0 || ! $this->model->setGradeSubmissionStatus($submissionId, 'Locked')) {
            return $this->redirectWithError('submissions', 'Unable to lock grade submission.');
        }

        return $this->redirectWithSuccess('submissions', 'Grade submission locked successfully.');
    }

    public function unlockSubmission(int $submissionId)
    {
        if ($submissionId <= 0 || ! $this->model->setGradeSubmissionStatus($submissionId, 'Submitted')) {
            return $this->redirectWithError('submissions', 'Unable to unlock grade submission.');
        }

        return $this->redirectWithSuccess('submissions', 'Grade submission unlocked successfully.');
    }

    private function buildTeacherPayload(bool $requirePassword): ?array
    {
        $firstName = trim((string) $this->request->getPost('first_name'));
        $lastName = trim((string) $this->request->getPost('last_name'));
        $contactNumber = trim((string) $this->request->getPost('contact_number'));
        $email = trim((string) $this->request->getPost('email'));
        $username = trim((string) $this->request->getPost('username'));
        $status = trim((string) $this->request->getPost('status'));
        $password = (string) $this->request->getPost('password');

        if ($username === '') {
            $username = $email;
        }

        if ($status === '') {
            $status = 'Active';
        }

        if ($firstName === '' || $lastName === '' || $email === '' || $username === '' || ! in_array($status, ['Active', 'Inactive'], true)) {
            return null;
        }

        $passwordWasGenerated = false;
        if ($requirePassword && trim($password) === '') {
            $password = $this->generateRandomPassword();
            $passwordWasGenerated = true;
        }

        return [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'contact_number' => $contactNumber,
            'email' => $email,
            'username' => $username,
            'status' => $status,
            'password' => trim($password),
            'password_was_generated' => $passwordWasGenerated,
        ];
    }

    private function generateRandomPassword(): string
    {
        // Excludes visually ambiguous characters (0/O, 1/l/I) since this
        // gets manually relayed to the teacher to log in with.
        $charset = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
        $password = '';
        for ($i = 0; $i < 10; $i++) {
            $password .= $charset[random_int(0, strlen($charset) - 1)];
        }

        return $password;
    }

    private function redirectWithSuccess(string $tab, string $message)
    {
        return redirect()->to(base_url('admin/teacher-management?tab=' . $tab))->with('success', $message);
    }

    private function redirectWithError(string $tab, string $message)
    {
        return redirect()->to(base_url('admin/teacher-management?tab=' . $tab))->with('error', $message);
    }
}
