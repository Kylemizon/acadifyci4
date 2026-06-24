<?php

namespace App\Controllers\Teacher_Controller;

use App\Controllers\BaseController;
use App\Models\Teacher_Models\AccountModel;

class Account extends BaseController
{
    public function index()
    {
        $model = new AccountModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        $accountTab = (string) ($this->request->getGet('account_tab') ?? 'profile');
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

    private function resolveTeacher(AccountModel $model): ?array
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        return $model->ensureTeacherProfile($userId, (string) (session()->get('username') ?? ''));
    }
}