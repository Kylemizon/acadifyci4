<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! (bool) session()->get('isLoggedIn')) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Please log in to continue.');
        }

        $userRole = strtolower(trim((string) session()->get('role')));
        $allowedRoles = is_array($arguments) ? array_map(static fn ($role) => strtolower(trim((string) $role)), $arguments) : [];

        if ($userRole === 'admin') {
            $userRole = 'administrator';
        }

        if ($allowedRoles === [] || in_array($userRole, $allowedRoles, true)) {
            return null;
        }

        return redirect()->to(site_url('portal'))
            ->with('error', 'You do not have permission to access that page.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
