<?php

namespace App\Models\Parent_Models;

use CodeIgniter\Model;

class DashboardModel extends Model
{
    public function getSummary(): array
    {
        $summary = [
            'label' => 'Parent',
            'title' => 'Parent Dashboard',
            'message' => 'Track your child progress, attendance, and school notices.',
            'active_accounts' => 0,
        ];

        try {
            $summary['active_accounts'] = (int) $this->db->table('users_tbl')
                ->where('role', 'Parent')
                ->where('status', 'Active')
                ->countAllResults();
        } catch (\Throwable $e) {
            return $summary;
        }

        return $summary;
    }

    public function getParentByUserId(int $userId): ?array
    {
        try {
            return $this->db->table('parents_tbl')
                ->where('user_id', $userId)
                ->get()
                ->getRowArray();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getLinkedStudent(?int $parentId): ?array
    {
        if (! $parentId) {
            return null;
        }

        $hasGradeCol   = in_array('grade_level_id', $this->db->getFieldNames('students_tbl'), true);
        $hasSectionCol = in_array('section_id',     $this->db->getFieldNames('students_tbl'), true);
        $gradeSub = '(SELECT e1.student_id, e1.grade_level_id, e1.section_id
            FROM enrollment_tbl e1
            INNER JOIN (
                SELECT student_id, MAX(enrollment_id) AS latest_id
                FROM enrollment_tbl GROUP BY student_id
            ) le ON le.latest_id = e1.enrollment_id
        ) le';

        $addGradeJoins = function($builder) use ($hasGradeCol, $hasSectionCol, $gradeSub) {
            if ($hasGradeCol && $hasSectionCol) {
                return $builder
                    ->select('gl.grade_name, sec.section_name')
                    ->join('grade_level_tbl gl',  'gl.grade_level_id = s.grade_level_id', 'left')
                    ->join('section_tbl sec',      'sec.section_id = s.section_id',        'left');
            }
            return $builder
                ->select('gl.grade_name, sec.section_name')
                ->join($gradeSub,                'le.student_id = s.student_id',          'left', false)
                ->join('grade_level_tbl gl',     'gl.grade_level_id = le.grade_level_id', 'left')
                ->join('section_tbl sec',        'sec.section_id = le.section_id',        'left');
        };

        try {
            $builder = $this->db->table('parent_student_map_tbl m')
                ->select('s.student_id, s.student_no, s.first_name, s.mid_name, s.last_name, s.status')
                ->join('students_tbl s', 's.student_id = m.student_id', 'inner')
                ->where('m.parent_id', $parentId)
                ->orderBy('m.is_primary', 'DESC')
                ->orderBy('m.map_id', 'ASC')
                ->limit(1);

            $mappedStudent = $addGradeJoins($builder)->get()->getRowArray();

            if ($mappedStudent) {
                return $mappedStudent;
            }
        } catch (\Throwable $e) {
            // Fallback below keeps compatibility for environments that have no mapping table yet.
        }

        try {
            $reservation = $this->db->table('books_reservation_tbl')
                ->select('student_id')
                ->where('parent_id', $parentId)
                ->orderBy('reservation_date', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if (! $reservation || empty($reservation['student_id'])) {
                return null;
            }

            $builder = $this->db->table('students_tbl s')
                ->select('s.student_id, s.student_no, s.first_name, s.mid_name, s.last_name, s.status')
                ->where('s.student_id', (int) $reservation['student_id']);

            return $addGradeJoins($builder)->get()->getRowArray();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getLinkedStudents(?int $parentId): array
    {
        if (! $parentId) {
            return [];
        }

        try {
            return $this->db->table('parent_student_map_tbl m')
                ->select('s.student_id, s.student_no, s.first_name, s.last_name, m.is_primary')
                ->join('students_tbl s', 's.student_id = m.student_id', 'inner')
                ->where('m.parent_id', $parentId)
                ->orderBy('m.is_primary', 'DESC')
                ->orderBy('s.last_name', 'ASC')
                ->orderBy('s.first_name', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getStudentProfile(int $studentId): ?array
    {
        try {
            return $this->db->table('students_profile_tbl')
                ->where('student_id', $studentId)
                ->get()
                ->getRowArray();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getLatestEnrollment(int $studentId): ?array
    {
        try {
            return $this->db->table('enrollment_tbl e')
                ->select('e.school_year, e.enrollment_status, e.enrollment_date, gl.grade_name, sec.section_name')
                ->join('grade_level_tbl gl', 'gl.grade_level_id = e.grade_level_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = e.section_id', 'left')
                ->where('e.student_id', $studentId)
                ->orderBy('e.enrollment_date', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getAttendanceSummary(int $studentId): array
    {
        $summary = ['Present' => 0, 'Absent' => 0, 'Late' => 0, 'Excused' => 0];

        try {
            $rows = $this->db->table('attendance_tbl')
                ->select('status, COUNT(*) AS total')
                ->where('student_id', $studentId)
                ->groupBy('status')
                ->get()
                ->getResultArray();

            foreach ($rows as $row) {
                $s = (string) ($row['status'] ?? '');
                if (isset($summary[$s])) {
                    $summary[$s] = (int) ($row['total'] ?? 0);
                }
            }
        } catch (\Throwable $e) {
            return $summary;
        }

        return $summary;
    }

    public function getCredentialStatus(int $studentId): ?array
    {
        try {
            return $this->db->table('student_credentials_tbl')
                ->where('student_id', $studentId)
                ->get()
                ->getRowArray();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getGuardians(int $studentId): array
    {
        try {
            if (! $this->db->tableExists('guardians_tbl')) {
                return [];
            }
            return $this->db->table('guardians_tbl')
                ->select('guardian_type, fname, mname, lname, occupation, contact_number, relationship')
                ->where('student_id', $studentId)
                ->orderBy('guardian_id', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getAttendanceRows(int $studentId, int $limit = 15): array
    {
        try {
            return $this->db->table('attendance_tbl')
                ->select('attendance_date, status')
                ->where('student_id', $studentId)
                ->orderBy('attendance_date', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getGradeRows(int $studentId): array
    {
        try {
            return $this->db->table('students_grade_tbl g')
                ->select('sub.subject_name, g.quarter, g.grade')
                ->join('subjects_tbl sub', 'sub.subject_id = g.subject_id', 'left')
                ->where('g.student_id', $studentId)
                ->orderBy('sub.subject_name', 'ASC')
                ->orderBy('g.quarter', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getBookReservations(int $parentId, int $limit = 10): array
    {
        try {
            return $this->db->table('books_reservation_tbl br')
                ->select('br.reservation_date, br.status, s.first_name, s.last_name')
                ->join('students_tbl s', 's.student_id = br.student_id', 'left')
                ->where('br.parent_id', $parentId)
                ->orderBy('br.reservation_date', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getAnnouncements(int $limit = 5): array
    {
        try {
            $builder = $this->db->table('announcement_tbl')
                ->select('title, message, posted_date');

            if ($this->db->fieldExists('audience', 'announcement_tbl')) {
                $builder->select('audience');
                $builder->whereIn('audience', ['All', 'Parents']);
            }

            if ($this->db->fieldExists('status', 'announcement_tbl')) {
                $builder->select('status');
                $builder->where('status', 'Published');
            }

            return $builder
                ->orderBy('posted_date', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
