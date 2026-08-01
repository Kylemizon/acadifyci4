<?php

namespace App\Models\Student_Models;

use CodeIgniter\Model;

class AnnouncementsModel extends Model
{
    protected $table = 'announcement_tbl';
    protected $primaryKey = 'announcement_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'title',
        'message',
        'audience',
        'status',
        'category',
        'attachment_path',
        'attachment_name',
        'posted_by',
        'posted_date',
    ];
    protected $DBGroup = 'default';

    private ?bool $categoryColumnExists = null;
    private ?bool $readsTableExists = null;

    public function getForStudent(int $studentId): array
    {
        $builder = $this->baseVisibleBuilder($studentId);

        return $builder
            ->orderBy('announcement_tbl.posted_date', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getDetailForStudent(int $announcementId, int $studentId): ?array
    {
        if ($announcementId <= 0) {
            return null;
        }

        $builder = $this->baseVisibleBuilder($studentId)
            ->where('announcement_tbl.announcement_id', $announcementId);

        $row = $builder->get()->getRowArray();

        return $row ?: null;
    }

    public function markRead(int $studentId, int $announcementId): void
    {
        if ($studentId <= 0 || $announcementId <= 0 || ! $this->hasReadsTable()) {
            return;
        }

        $exists = $this->db->table('announcement_reads_tbl')
            ->where('student_id', $studentId)
            ->where('announcement_id', $announcementId)
            ->get()
            ->getRowArray();

        if ($exists) {
            return;
        }

        try {
            $this->db->table('announcement_reads_tbl')->insert([
                'student_id' => $studentId,
                'announcement_id' => $announcementId,
            ]);
        } catch (\Throwable $e) {
            // Ignore race-condition duplicate inserts; the announcement is already marked read.
        }
    }

    private function baseVisibleBuilder(int $studentId)
    {
        $builder = $this->db->table('announcement_tbl')
            ->select('announcement_tbl.announcement_id, announcement_tbl.title, announcement_tbl.message, announcement_tbl.audience, announcement_tbl.posted_by, announcement_tbl.posted_date, announcement_tbl.attachment_path, announcement_tbl.attachment_name, u.username AS posted_by_username')
            ->join('users_tbl u', 'u.user_id = announcement_tbl.posted_by', 'left')
            ->where("(announcement_tbl.audience = 'All' OR FIND_IN_SET('Students', announcement_tbl.audience) > 0)", null, false);

        if ($this->db->fieldExists('status', 'announcement_tbl')) {
            $builder->where('announcement_tbl.status', 'Published');
        }

        if ($this->hasCategoryColumn()) {
            $builder->select("announcement_tbl.category");
        } else {
            $builder->select("'General' AS category", false);
        }

        if ($this->hasReadsTable() && $studentId > 0) {
            $builder->select('(r.read_id IS NOT NULL) AS is_read', false)
                ->join(
                    'announcement_reads_tbl r',
                    "r.announcement_id = announcement_tbl.announcement_id AND r.student_id = " . $this->db->escape($studentId),
                    'left'
                );
        } else {
            $builder->select('0 AS is_read', false);
        }

        return $builder;
    }

    private function hasCategoryColumn(): bool
    {
        if ($this->categoryColumnExists === null) {
            $this->categoryColumnExists = $this->db->fieldExists('category', 'announcement_tbl');
        }

        return $this->categoryColumnExists;
    }

    private function hasReadsTable(): bool
    {
        if ($this->readsTableExists === null) {
            $this->readsTableExists = $this->db->tableExists('announcement_reads_tbl');
        }

        return $this->readsTableExists;
    }
}
