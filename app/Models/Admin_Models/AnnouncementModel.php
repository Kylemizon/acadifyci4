<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class AnnouncementModel extends Model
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
    protected $DBGroup = 'default';

    private ?bool $announcementFieldsExist = null;
    private ?bool $categoryColumnExists = null;

    public function getAnnouncementById(int $announcementId): ?array
    {
        $builder = $this->db->table('announcement_tbl a')
            ->select('a.announcement_id, a.title, a.message, a.posted_by, a.posted_date, u.username AS posted_by_username');

        if ($this->hasAnnouncementFields()) {
            $builder->select('a.audience, a.status, a.attachment_path, a.attachment_name');
        }

        if ($this->hasCategoryColumn()) {
            $builder->select('a.category');
        }

        $row = $builder
            ->join('users_tbl u', 'u.user_id = a.posted_by', 'left')
            ->where('a.announcement_id', $announcementId)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function getAnnouncements(int $limit = 100): array
    {
        $builder = $this->db->table('announcement_tbl a')
            ->select('a.announcement_id, a.title, a.message, a.posted_by, a.posted_date, u.username AS posted_by_username');

        if ($this->hasAnnouncementFields()) {
            $builder->select('a.audience, a.status, a.attachment_path, a.attachment_name');
        }

        if ($this->hasCategoryColumn()) {
            $builder->select('a.category');
        }

        return $builder
            ->join('users_tbl u', 'u.user_id = a.posted_by', 'left')
            ->orderBy('a.posted_date', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getAudienceNotifications(string $audience = 'Administrators', int $limit = 100): array
    {
        $audience = trim($audience) !== '' ? trim($audience) : 'Administrators';

        $builder = $this->db->table('announcement_tbl a')
            ->select('a.announcement_id, a.title, a.message, a.posted_by, a.posted_date, u.username AS posted_by_username');

        if ($this->hasAnnouncementFields()) {
            $builder->select('a.audience, a.status, a.attachment_path, a.attachment_name');
            $builder->where("(a.audience = 'All' OR FIND_IN_SET(" . $this->db->escape($audience) . ", a.audience) > 0)", null, false);
            $builder->where('a.status', 'Published');
        }

        return $builder
            ->join('users_tbl u', 'u.user_id = a.posted_by', 'left')
            ->orderBy('a.posted_date', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function createAnnouncement(array $payload): bool
    {
        $data = [
            'title' => $payload['title'],
            'message' => $payload['message'],
            'posted_by' => $payload['posted_by'],
        ];

        if ($this->hasAnnouncementFields()) {
            $data['audience'] = $payload['audience'];
            $data['status'] = $payload['status'];
            $data['attachment_path'] = $payload['attachment_path'];
            $data['attachment_name'] = $payload['attachment_name'];
        }

        if ($this->hasCategoryColumn()) {
            $data['category'] = $payload['category'] ?? 'General';
        }

        return $this->db->table('announcement_tbl')->insert($data);
    }

    public function updateAnnouncement(int $announcementId, array $payload): bool
    {
        if ($announcementId <= 0) {
            return false;
        }

        return $this->db->table('announcement_tbl')
            ->where('announcement_id', $announcementId)
            ->update(array_filter([
                'title' => $payload['title'],
                'message' => $payload['message'],
                'audience' => $this->hasAnnouncementFields() ? $payload['audience'] : null,
                'status' => $this->hasAnnouncementFields() ? $payload['status'] : null,
                'attachment_path' => $this->hasAnnouncementFields() ? $payload['attachment_path'] : null,
                'attachment_name' => $this->hasAnnouncementFields() ? $payload['attachment_name'] : null,
                'category' => $this->hasCategoryColumn() ? ($payload['category'] ?? null) : null,
            ], static fn ($value): bool => $value !== null));
    }

    public function deleteAnnouncement(int $announcementId): bool
    {
        if ($announcementId <= 0) {
            return false;
        }

        return $this->db->table('announcement_tbl')
            ->where('announcement_id', $announcementId)
            ->delete();
    }

    public function hasAnnouncementFields(): bool
    {
        if ($this->announcementFieldsExist === null) {
            $this->announcementFieldsExist = $this->db->fieldExists('audience', 'announcement_tbl')
                && $this->db->fieldExists('status', 'announcement_tbl')
                && $this->db->fieldExists('attachment_path', 'announcement_tbl')
                && $this->db->fieldExists('attachment_name', 'announcement_tbl');
        }

        return $this->announcementFieldsExist;
    }

    public function hasCategoryColumn(): bool
    {
        if ($this->categoryColumnExists === null) {
            $this->categoryColumnExists = $this->db->fieldExists('category', 'announcement_tbl');
        }

        return $this->categoryColumnExists;
    }
}
