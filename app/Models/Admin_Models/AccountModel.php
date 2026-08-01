<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class AccountModel extends Model
{
    protected $DBGroup = 'default';

    public function getProfile(int $userId): ?array
    {
        if ($userId <= 0) {
            return null;
        }

        return $this->db->table('users_tbl')
            ->select('user_id, username, role, status, photo, created_at')
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();
    }

    public function updatePhoto(int $userId, string $photoPath): bool
    {
        if ($userId <= 0) {
            return false;
        }

        return (bool) $this->db->table('users_tbl')
            ->where('user_id', $userId)
            ->update(['photo' => $photoPath]);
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
