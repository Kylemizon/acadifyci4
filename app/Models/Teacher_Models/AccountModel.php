<?php

namespace App\Models\Teacher_Models;

class AccountModel extends DashboardModel
{
    protected $table = 'teachers_tbl';
    protected $primaryKey = 'teacher_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id',
        'first_name',
        'last_name',
        'contact_number',
        'email',
        'status',
    ];
    public function getPageData(array $teacher, string $accountTab = 'profile'): array
    {
        return [
            'teacher' => $teacher,
            'accountTab' => $accountTab,
        ];
    }

    public function updateOwnPassword(int $userId, string $currentPassword, string $newPassword): array
    {
        if ($userId <= 0) {
            return ['ok' => false, 'error' => 'Unable to locate your login account.'];
        }

        $user = $this->db->table('users_tbl')->where('user_id', $userId)->get()->getRowArray();
        if ($user === null) {
            return ['ok' => false, 'error' => 'Unable to locate your login account.'];
        }

        if (! password_verify($currentPassword, (string) $user['password'])) {
            return ['ok' => false, 'error' => 'Current password is incorrect.'];
        }

        $this->db->table('users_tbl')
            ->where('user_id', $userId)
            ->update(['password' => password_hash($newPassword, PASSWORD_DEFAULT)]);

        return ['ok' => true];
    }
}