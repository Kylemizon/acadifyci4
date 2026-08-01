<?php

namespace App\Controllers\Teacher_Controller;

use App\Controllers\BaseController;
use App\Models\Teacher_Models\AccountModel;

class Account extends BaseController
{
    public function index(?string $accountTab = null)
    {
        $model = new AccountModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        $accountTab = $accountTab ?? (string) ($this->request->getGet('account_tab') ?? 'profile');
        if (! in_array($accountTab, ['profile', 'security', 'activity'], true)) {
            $accountTab = 'profile';
        }

        $data = $model->getPageData($teacher, $accountTab);
        $data['activeMenu'] = 'account';

        $view = match ($accountTab) {
            'security' => 'Teacher/Account/ChangePassword/index',
            'activity' => 'Teacher/Account/ActivityLogs/index',
            default => 'Teacher/Account/MyProfile/index',
        };

        return view('Teacher/Templates/header', ['activeMenu' => 'account', 'teacher' => $teacher])
            . view('Teacher/Templates/sidebar', ['activeMenu' => 'account', 'teacher' => $teacher])
            . view($view, $data)
            . view('Teacher/Templates/footer');
    }

    public function updatePassword()
    {
        $redirectUrl = site_url('teacher/account/change-password');

        $model = new AccountModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[8]|max_length[255]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to($redirectUrl)->with('error', implode(' ', $this->validator->getErrors()));
        }

        $result = $model->updateOwnPassword(
            (int) ($teacher['user_id'] ?? 0),
            (string) $this->request->getPost('current_password'),
            (string) $this->request->getPost('new_password')
        );

        if (! ($result['ok'] ?? false)) {
            return redirect()->to($redirectUrl)->with('error', (string) ($result['error'] ?? 'Unable to update password.'));
        }

        return redirect()->to($redirectUrl)->with('success', 'Password updated successfully.');
    }

    private function resolveTeacher(AccountModel $model): ?array
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        return $model->ensureTeacherProfile($userId, (string) (session()->get('username') ?? ''));
    }
}