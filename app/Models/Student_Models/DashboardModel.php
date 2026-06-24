<?php

namespace App\Models\Student_Models;

use CodeIgniter\Model;

class DashboardModel extends Model
{
    public function getSummary(): array
    {
        $summary = [
            'label' => 'Student',
            'title' => 'Student Dashboard',
            'message' => 'Review your grades, schedule, and announcements here.',
            'active_accounts' => 0,
        ];

        try {
            $summary['active_accounts'] = (int) $this->db->table('users_tbl')
                ->where('role', 'Student')
                ->where('status', 'Active')
                ->countAllResults();
        } catch (\Throwable $e) {
            return $summary;
        }

        return $summary;
    }

    public function getStudentByUserId(int $userId): ?array
    {
        try {
            return $this->db->table('students_tbl s')
                ->select('s.student_id, s.student_no, s.first_name, s.mid_name, s.last_name, s.status, gl.grade_name, sec.section_name')
                ->join('grade_level_tbl gl', 'gl.grade_level_id = s.grade_level_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = s.section_id', 'left')
                ->where('s.user_id', $userId)
                ->get()
                ->getRowArray();
        } catch (\Throwable $e) {
            return null;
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
        $summary = [
            'Present' => 0,
            'Absent' => 0,
            'Late' => 0,
            'Excused' => 0,
        ];

        try {
            $rows = $this->db->table('attendance_tbl')
                ->select('status, COUNT(*) AS total')
                ->where('student_id', $studentId)
                ->groupBy('status')
                ->get()
                ->getResultArray();

            foreach ($rows as $row) {
                $status = (string) ($row['status'] ?? '');
                if (isset($summary[$status])) {
                    $summary[$status] = (int) ($row['total'] ?? 0);
                }
            }
        } catch (\Throwable $e) {
            return $summary;
        }

        return $summary;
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

    public function getAnnouncements(int $limit = 5): array
    {
        try {
            $builder = $this->db->table('announcement_tbl');

            $builder->select('title, message, posted_date');

            if ($this->db->fieldExists('audience', 'announcement_tbl')) {
                $builder->select('audience');
                $builder->whereIn('audience', ['All', 'Students']);
            }

            if ($this->db->fieldExists('status', 'announcement_tbl')) {
                $builder->select('status');
                $builder->where('status', 'Published');
            }

            if ($this->db->fieldExists('posted_by', 'announcement_tbl') && $this->db->tableExists('users_tbl')) {
                $builder->select('u.username AS posted_by_username');
                $builder->join('users_tbl u', 'u.user_id = announcement_tbl.posted_by', 'left');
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

    public function updateStudentProfile(int $userId, array $studentData, array $profileData, array $credentialsData): bool
    {
        $student = $this->getStudentByUserId($userId);
        $studentId = (int) ($student['student_id'] ?? 0);

        if ($studentId <= 0) {
            return false;
        }

        $this->db->transStart();

        try {
            $this->db->table('students_tbl')
                ->where('student_id', $studentId)
                ->update($studentData);

            $existingProfile = $this->db->table('students_profile_tbl')
                ->where('student_id', $studentId)
                ->get()
                ->getRowArray();

            if ($existingProfile) {
                $this->db->table('students_profile_tbl')
                    ->where('student_id', $studentId)
                    ->update($profileData);
            } else {
                $this->db->table('students_profile_tbl')->insert(array_merge(
                    ['student_id' => $studentId],
                    $profileData
                ));
            }

            $existingCredentials = $this->db->table('student_credentials_tbl')
                ->where('student_id', $studentId)
                ->get()
                ->getRowArray();

            if ($existingCredentials) {
                $this->db->table('student_credentials_tbl')
                    ->where('student_id', $studentId)
                    ->update($credentialsData);
            } else {
                $this->db->table('student_credentials_tbl')->insert(array_merge(
                    ['student_id' => $studentId],
                    $credentialsData
                ));
            }
        } catch (\Throwable $e) {
            $this->db->transRollback();

            return false;
        }

        $this->db->transComplete();

        return $this->db->transStatus();
    }
}
