<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class SystemManagementModel extends Model
{
    protected $table = 'users_tbl';
    protected $primaryKey = 'user_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'username',
        'password',
        'role',
        'status',
        'created_at',
    ];

    public function getSummary(): array
    {
        $summary = [
            'total_users' => 0,
            'active_users' => 0,
            'roles_configured' => 0,
            'new_users_30_days' => 0,
        ];

        try {
            $summary['total_users'] = (int) $this->db->table('users_tbl')->countAllResults();
            $summary['active_users'] = (int) $this->db->table('users_tbl')
                ->where('status', 'Active')
                ->countAllResults();

            $roles = $this->db->table('users_tbl')
                ->select('role')
                ->groupBy('role')
                ->get()
                ->getResultArray();
            $summary['roles_configured'] = count($roles);

            $summary['new_users_30_days'] = (int) $this->db->table('users_tbl')
                ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-30 days')))
                ->countAllResults();
        } catch (\Throwable $e) {
            return $summary;
        }

        return $summary;
    }

    public function getUserAccounts(int $limit = 20): array
    {
        try {
            return $this->db->table('users_tbl')
                ->select('user_id, username, role, status, created_at')
                ->orderBy('created_at', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }


    public function getRecentActivity(int $limit = 15): array
    {
        $activities = [];

        try {
            $announcementLogs = $this->db->table('announcement_tbl a')
                ->select("a.posted_date as event_time, u.username as actor, CONCAT('Announcement posted: ', COALESCE(a.title, 'Untitled')) as description")
                ->join('users_tbl u', 'u.user_id = a.posted_by', 'left')
                ->orderBy('a.posted_date', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();

            foreach ($announcementLogs as $item) {
                $activities[] = [
                    'event_time' => $item['event_time'] ?? null,
                    'actor' => $item['actor'] ?? 'System',
                    'description' => $item['description'] ?? 'Announcement activity',
                    'type' => 'Announcement',
                ];
            }

            $bookLogs = $this->db->table('books_transaction_history_tbl b')
                ->select("b.action_date as event_time, u.username as actor, CONCAT('Book reservation action: ', COALESCE(b.action, 'Updated')) as description")
                ->join('users_tbl u', 'u.user_id = b.performed_by', 'left')
                ->orderBy('b.action_date', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();

            foreach ($bookLogs as $item) {
                $activities[] = [
                    'event_time' => $item['event_time'] ?? null,
                    'actor' => $item['actor'] ?? 'System',
                    'description' => $item['description'] ?? 'Book transaction activity',
                    'type' => 'Book Reservation',
                ];
            }

            $enrollmentLogs = $this->db->table('enrollment_tbl e')
                ->select("e.enrollment_date as event_time, CONCAT('Enrollment ', COALESCE(e.enrollment_status, 'Updated'), ' for student #', COALESCE(e.student_id, 0)) as description")
                ->orderBy('e.enrollment_date', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();

            foreach ($enrollmentLogs as $item) {
                $activities[] = [
                    'event_time' => $item['event_time'] ?? null,
                    'actor' => 'System',
                    'description' => $item['description'] ?? 'Enrollment activity',
                    'type' => 'Enrollment',
                ];
            }
        } catch (\Throwable $e) {
            return [];
        }

        usort($activities, static function (array $a, array $b): int {
            $aTime = strtotime((string) ($a['event_time'] ?? '')) ?: 0;
            $bTime = strtotime((string) ($b['event_time'] ?? '')) ?: 0;

            return $bTime <=> $aTime;
        });

        return array_slice($activities, 0, $limit);
    }

    public function createUserAccount(array $data): bool
    {
        try {
            return (bool) $this->db->table('users_tbl')->insert($data);
        } catch (\Throwable $e) {
            return false;
        }
    }
}
