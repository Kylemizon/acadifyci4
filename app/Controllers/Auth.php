<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if ((bool) session()->get('isLoggedIn')) {
            return redirect()->to(site_url('portal'));
        }

        return view('Auth/login');
    }

    public function authenticate()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'password' => 'required|min_length[8]|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please enter a valid username and password.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();

        if (! $user || ! $this->isValidPassword($password, (string) ($user['password'] ?? ''))) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid username or password.');
        }

        // Auto-migrate legacy plaintext passwords to a secure hash on successful login.
        if ($this->isLegacyPlaintextPassword($password, (string) ($user['password'] ?? ''))) {
            $userModel->update((int) ($user['user_id'] ?? 0), [
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        }

        if (($user['status'] ?? 'Inactive') !== 'Active') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Your account is inactive. Please contact administrator.');
        }

        session()->set([
            'user_id' => $user['user_id'],
            'username' => $user['username'],
            'role' => $user['role'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to(site_url('portal'))->with('success', 'Welcome back, ' . $user['username'] . '!');
    }

    private function isValidPassword(string $inputPassword, string $storedPassword): bool
    {
        if ($storedPassword === '') {
            return false;
        }

        if (password_verify($inputPassword, $storedPassword)) {
            return true;
        }

        return hash_equals($storedPassword, $inputPassword);
    }

    private function isLegacyPlaintextPassword(string $inputPassword, string $storedPassword): bool
    {
        if ($storedPassword === '') {
            return false;
        }

        if (password_get_info($storedPassword)['algo'] !== null) {
            return false;
        }

        return hash_equals($storedPassword, $inputPassword);
    }

    public function portal()
    {
        $role = strtolower(trim((string) session()->get('role')));

        if (in_array($role, ['administrator', 'admin'], true)) {
            return redirect()->to(site_url('admin'));
        }

        if ($role === 'teacher') {
            return redirect()->to(site_url('teacher/dashboard'));
        }

        if ($role === 'parent') {
            return redirect()->to(site_url('parent/dashboard'));
        }

        if ($role === 'student') {
            return redirect()->to(site_url('student/dashboard'));
        }

        return redirect()->to(site_url('login'))
            ->with('error', 'Your account role is not recognized. Please contact administrator.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'))->with('success', 'You have been logged out.');
    }

    public function forgotPassword()
    {
        return redirect()->to(site_url('login'))->with('info', 'Forgot password page is not available yet.');
    }

    public function register()
    {
        return redirect()->to(site_url('login'))->with('info', 'Registration page is not available yet.');
    }

    public function testAdminAccess()
    {
        $isLocalhost = in_array((string) $this->request->getIPAddress(), ['127.0.0.1', '::1'], true);

        if (ENVIRONMENT !== 'development' && ! $isLocalhost) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Test admin access is only available in local/development mode.');
        }

        $userModel = new UserModel();
        $adminUser = $userModel
            ->whereIn('role', ['Administrator', 'admin'])
            ->where('status', 'Active')
            ->first();

        if (! $adminUser) {
            session()->set([
                'user_id' => 0,
                'username' => 'test_admin',
                'role' => 'Administrator',
                'isLoggedIn' => true,
            ]);

            return redirect()->to(site_url('admin'))
                ->with('info', 'Testing mode: temporary admin session created.');
        }

        session()->set([
            'user_id' => $adminUser['user_id'],
            'username' => $adminUser['username'],
            'role' => $adminUser['role'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to(site_url('admin'))
            ->with('success', 'Testing mode: admin access opened.');
    }
}
