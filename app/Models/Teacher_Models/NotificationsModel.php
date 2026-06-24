<?php

namespace App\Models\Teacher_Models;

class NotificationsModel extends DashboardModel
{
    protected $table = 'announcement_tbl';
    protected $primaryKey = 'announcement_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'title',
        'message',
        'audience',
        'status',
        'attachment_path',
        'attachment_name',
        'posted_by',
        'posted_date',
    ];
    public function getPageData(int $teacherId, string $notificationTab = 'all'): array
    {
        return [
            'notifications' => $this->getNotifications($teacherId),
            'announcements' => $this->getAnnouncementsForTeacher($teacherId),
            'notificationTab' => $notificationTab,
        ];
    }

    public function getAnnouncementsForTeacher(int $teacherId, int $limit = 20): array
    {
        try {
            $builder = $this->db->table('announcement_tbl a')
                ->select('a.announcement_id, a.title, a.message, a.posted_date, u.username AS posted_by_username');

            if ($this->hasColumn('announcement_tbl', 'audience')) {
                $builder->select('a.audience');
                $builder->whereIn('a.audience', ['All', 'Teachers']);
            }

            if ($this->hasColumn('announcement_tbl', 'status')) {
                $builder->select('a.status');
                $builder->where('a.status', 'Published');
            }

            if ($this->hasColumn('announcement_tbl', 'attachment_path')) {
                $builder->select('a.attachment_path');
            }

            if ($this->hasColumn('announcement_tbl', 'attachment_name')) {
                $builder->select('a.attachment_name');
            }

            return $builder
                ->join('users_tbl u', 'u.user_id = a.posted_by', 'left')
                ->orderBy('a.posted_date', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }
}