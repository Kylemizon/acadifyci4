<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\SystemManagementModel;

class SystemManagement extends BaseController
{
    public function index()
    {
        $model = new SystemManagementModel();

        $data = [
            'activeTab' => $this->request->getGet('tab') ?: 'accounts',
            'summary' => $model->getSummary(),
            'accounts' => $model->getUserAccounts(),
            
            'logs' => $model->getRecentActivity(),
        ];

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/SystemManagement/index', $data)
            . view('Admin/Templates/footer');
    }

    public function storeUser()
    {
        $rules = [
            'username' => 'required|min_length[4]|max_length[50]|is_unique[users_tbl.username]',
            'password' => 'required|min_length[8]|max_length[255]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(base_url('admin/system-management?tab=accounts'))
                ->withInput()
                ->with('createUserErrors', $this->validator->getErrors());
        }

        $model = new SystemManagementModel();
        $newUser = [
            'username' => trim((string) $this->request->getPost('username')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'Administrator',
            'status' => 'Inactive',
        ];

        if (! $model->createUserAccount($newUser)) {
            return redirect()->to(base_url('admin/system-management?tab=accounts'))
                ->withInput()
                ->with('error', 'Unable to create user account. Please try again.');
        }

        return redirect()->to(base_url('admin/system-management?tab=accounts'))
            ->with('success', 'User account created successfully.');
    }
}
