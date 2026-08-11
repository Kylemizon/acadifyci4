<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class OnlineEnrollmentModel extends Model
{
    protected $DBGroup = 'default';

    public function getApplications(array $filters = []): array
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $status = trim((string) ($filters['status'] ?? ''));
        $gradeLevelId = (int) ($filters['grade_level_id'] ?? 0);
        $date = trim((string) ($filters['date'] ?? ''));

        $builder = $this->db->table('enrollment_tbl e')
            ->select('e.enrollment_id, e.student_id, e.school_year, e.enrollment_status, e.enrollment_date, s.first_name, s.mid_name, s.last_name, s.student_no, s.academic_status, gl.grade_name, sec.section_name')
            ->join('students_tbl s', 's.student_id = e.student_id', 'left')
            ->join('grade_level_tbl gl', 'gl.grade_level_id = e.grade_level_id', 'left')
            ->join('section_tbl sec', 'sec.section_id = e.section_id', 'left')
            ->orderBy('e.enrollment_date', 'DESC')
            ->orderBy('e.enrollment_id', 'DESC');

        if ($search !== '') {
            $likeValue = $this->db->escape('%' . $this->db->escapeLikeString($search) . '%');
            $builder->groupStart()
                ->like('s.first_name', $search)
                ->orLike('s.last_name', $search)
                ->orLike('s.student_no', $search)
                ->orLike('gl.grade_name', $search)
                ->groupEnd();
        }

        if ($status !== '' && in_array($status, ['Pending', 'Approved', 'Rejected', 'For Revision'], true)) {
            $builder->where('e.enrollment_status', $status);
        }

        if ($gradeLevelId > 0) {
            $builder->where('e.grade_level_id', $gradeLevelId);
        }

        if ($date !== '') {
            $builder->where('DATE(e.enrollment_date)', $date);
        }

        return $builder->get()->getResultArray();
    }

    public function getCounts(): array
    {
        $counts = ['Pending' => 0, 'Approved' => 0, 'For Revision' => 0, 'Rejected' => 0, 'Completed' => 0];

        $rows = $this->db->table('enrollment_tbl')
            ->select('enrollment_status, COUNT(*) AS total')
            ->groupBy('enrollment_status')
            ->get()
            ->getResultArray();

        foreach ($rows as $row) {
            $status = (string) ($row['enrollment_status'] ?? '');
            $total = (int) ($row['total'] ?? 0);
            if (isset($counts[$status])) {
                $counts[$status] = $total;
            }
        }

        $counts['Completed'] = $this->db->table('enrollment_tbl')
            ->where('enrollment_status', 'Approved')
            ->countAllResults();

        return $counts;
    }

    public function getGradeLevelOptions(): array
    {
        if (! $this->db->tableExists('grade_level_tbl')) {
            return [];
        }

        return $this->db->table('grade_level_tbl')
            ->select('grade_level_id, grade_name')
            ->orderBy('grade_name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function updateStatus(int $enrollmentId, string $status): array
    {
        $allowed = ['Pending', 'Approved', 'Rejected', 'For Revision'];

        if (! in_array($status, $allowed, true)) {
            return ['success' => false, 'message' => 'Invalid status.'];
        }

        $enrollment = $this->db->table('enrollment_tbl')
            ->where('enrollment_id', $enrollmentId)
            ->limit(1)
            ->get()
            ->getRowArray();

        if (! $enrollment) {
            return ['success' => false, 'message' => 'Enrollment record not found.'];
        }

        $updated = $this->db->table('enrollment_tbl')
            ->where('enrollment_id', $enrollmentId)
            ->update(['enrollment_status' => $status]);

        if (! $updated) {
            return ['success' => false, 'message' => 'Unable to update status.'];
        }

        if ($status === 'Approved') {
            $studentId = (int) ($enrollment['student_id'] ?? 0);
            $gradeLevelId = (int) ($enrollment['grade_level_id'] ?? 0);

            if ($studentId > 0 && $gradeLevelId > 0) {
                $this->db->table('students_tbl')
                    ->where('student_id', $studentId)
                    ->update([
                        'grade_level_id' => $gradeLevelId,
                        'status' => 'Active',
                    ]);
            }
        }

        return ['success' => true, 'message' => 'Status updated to ' . $status . '.'];
    }

    public function getApplicationDetail(int $enrollmentId): ?array
    {
        return $this->db->table('enrollment_tbl e')
            ->select('e.*, s.first_name, s.mid_name, s.last_name, s.student_no, s.academic_status, s.gender, gl.grade_name, sec.section_name, sp.lrn, sp.birth_date, sp.address, sp.father_name, sp.mother_name, sp.guardian_contact, sp.four_ps_member')
            ->join('students_tbl s', 's.student_id = e.student_id', 'left')
            ->join('students_profile_tbl sp', 'sp.student_id = e.student_id', 'left')
            ->join('grade_level_tbl gl', 'gl.grade_level_id = e.grade_level_id', 'left')
            ->join('section_tbl sec', 'sec.section_id = e.section_id', 'left')
            ->where('e.enrollment_id', $enrollmentId)
            ->limit(1)
            ->get()
            ->getRowArray();
    }
}
