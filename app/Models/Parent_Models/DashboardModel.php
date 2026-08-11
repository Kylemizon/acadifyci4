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

    /**
     * A parent account has no dedicated parents_tbl in this schema — the login
     * (users_tbl.user_id) is linked to a student directly through
     * guardians_tbl.users_id. "parent_id" below is kept as an alias for the
     * user id so the rest of the model/controller can stay unchanged.
     */
    public function getParentByUserId(int $userId): ?array
    {
        try {
            $row = $this->db->table('guardians_tbl')
                ->where('users_id', $userId)
                ->orderBy('guardian_id', 'ASC')
                ->get()
                ->getRowArray();

            if (! $row) {
                return null;
            }

            return [
                'parent_id'      => $userId,
                'user_id'        => $userId,
                'full_name'      => trim(($row['fname'] ?? '') . ' ' . ($row['mname'] ?? '') . ' ' . ($row['lname'] ?? '')),
                'contact_number' => $row['contact_number'] ?? null,
                'guardian_type'  => $row['guardian_type'] ?? null,
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * students_tbl has no grade_level_id/section_id of its own — a student's
     * current grade/section comes from their latest enrollment_tbl row.
     */
    private function gradeLevelSubquery(): string
    {
        return '(SELECT e1.student_id, e1.grade_level_id, e1.section_id
            FROM enrollment_tbl e1
            INNER JOIN (
                SELECT student_id, MAX(enrollment_id) AS latest_id
                FROM enrollment_tbl GROUP BY student_id
            ) le ON le.latest_id = e1.enrollment_id
        ) le';
    }

    public function getLinkedStudent(?int $parentId): ?array
    {
        if (! $parentId) {
            return null;
        }

        try {
            $self = $this->db->table('guardians_tbl')
                ->select('fname, lname, guardian_type')
                ->where('users_id', $parentId)
                ->limit(1)
                ->get()
                ->getRowArray();

            $builder = $this->db->table('guardians_tbl g')
                ->select('s.student_id, s.student_no, s.first_name, s.mid_name, s.last_name, s.status, gl.grade_level_id, gl.grade_name, sec.section_id, sec.section_name, r.room_name')
                ->join('students_tbl s',            's.student_id = g.student_id',           'inner')
                ->join($this->gradeLevelSubquery(), 'le.student_id = s.student_id',           'left', false)
                ->join('grade_level_tbl gl',        'gl.grade_level_id = le.grade_level_id', 'left')
                ->join('section_tbl sec',           'sec.section_id = le.section_id',        'left')
                ->join('rooms_tbl r',               'r.room_id = sec.room_id',               'left')
                ->groupBy('s.student_id');

            if ($self) {
                $builder->groupStart()
                    ->where('g.users_id', $parentId)
                    ->orGroupStart()
                        ->where('g.fname', $self['fname'])
                        ->where('g.lname', $self['lname'])
                        ->where('g.guardian_type', $self['guardian_type'])
                    ->groupEnd()
                ->groupEnd();
            } else {
                $builder->where('g.users_id', $parentId);
            }

            return $builder->orderBy('s.student_id', 'ASC')
                ->limit(1)
                ->get()
                ->getRowArray();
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
            $self = $this->db->table('guardians_tbl')
                ->select('fname, lname, guardian_type')
                ->where('users_id', $parentId)
                ->limit(1)
                ->get()
                ->getRowArray();

            $builder = $this->db->table('guardians_tbl g')
                ->select('s.student_id, s.student_no, s.first_name, s.last_name, gl.grade_level_id, gl.grade_name')
                ->join('students_tbl s',            's.student_id = g.student_id',           'inner')
                ->join($this->gradeLevelSubquery(), 'le.student_id = s.student_id',           'left', false)
                ->join('grade_level_tbl gl',        'gl.grade_level_id = le.grade_level_id', 'left')
                ->groupBy('s.student_id');

            if ($self) {
                $builder->groupStart()
                    ->where('g.users_id', $parentId)
                    ->orGroupStart()
                        ->where('g.fname', $self['fname'])
                        ->where('g.lname', $self['lname'])
                        ->where('g.guardian_type', $self['guardian_type'])
                    ->groupEnd()
                ->groupEnd();
            } else {
                $builder->where('g.users_id', $parentId);
            }

            $rows = $builder->orderBy('s.student_id', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($rows as $index => &$row) {
                $row['is_primary'] = $index === 0 ? 1 : 0;
            }
            unset($row);

            return $rows;
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getStudentFullData(int $studentId): ?array
    {
        try {
            return $this->db->table('students_tbl s')
                ->select('s.student_id, s.student_no, s.first_name, s.mid_name, s.last_name, s.status, gl.grade_level_id, gl.grade_name, sec.section_id, sec.section_name, r.room_name')
                ->join($this->gradeLevelSubquery(), 'le.student_id = s.student_id',           'left', false)
                ->join('grade_level_tbl gl',        'gl.grade_level_id = le.grade_level_id', 'left')
                ->join('section_tbl sec',           'sec.section_id = le.section_id',        'left')
                ->join('rooms_tbl r',               'r.room_id = sec.room_id',               'left')
                ->where('s.student_id', $studentId)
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

    public function updateStudentPhoto(int $studentId, string $photoPath): bool
    {
        try {
            $existing = $this->db->table('students_profile_tbl')
                ->where('student_id', $studentId)
                ->get()->getRowArray();

            if ($existing) {
                $this->db->table('students_profile_tbl')
                    ->where('student_id', $studentId)
                    ->update(['photo' => $photoPath]);
            } else {
                $this->db->table('students_profile_tbl')
                    ->insert(['student_id' => $studentId, 'photo' => $photoPath]);
            }

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function getSectionAdviser(int $sectionId): ?string
    {
        if ($sectionId <= 0) {
            return null;
        }

        try {
            $row = $this->db->table('adviser_assignment_tbl aa')
                ->select('t.first_name, t.last_name')
                ->join('teachers_tbl t', 't.teacher_id = aa.teacher_id', 'inner')
                ->where('aa.section_id', $sectionId)
                ->where('aa.status', 'Active')
                ->orderBy('aa.assigned_date', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if (! $row) {
                return null;
            }

            $name = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));

            return $name !== '' ? $name : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getLatestEnrollment(int $studentId): ?array
    {
        try {
            return $this->db->table('enrollment_tbl e')
                ->select('e.school_year, e.enrollment_status, e.enrollment_date, e.grade_level_id, gl.grade_name, sec.section_name')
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

    public function getChildEligibility(int $studentId): array
    {
        try {
            $student = $this->db->table('students_tbl')
                ->select('student_id, academic_status, status')
                ->where('student_id', $studentId)
                ->limit(1)
                ->get()
                ->getRowArray();

            if (! $student) {
                return ['eligible' => false, 'status' => 'Unknown', 'reason' => 'Student record not found.', 'next_school_year' => ''];
            }

            $academicStatus = trim((string) ($student['academic_status'] ?? ''));
            $studentStatus = (string) ($student['status'] ?? 'Active');

            if ($studentStatus === 'Graduated' || $academicStatus === 'Graduated') {
                return ['eligible' => false, 'status' => 'Graduated', 'reason' => 'This student has graduated. Enrollment is closed.', 'next_school_year' => ''];
            }

            if ($academicStatus === 'Transferred Out') {
                return ['eligible' => false, 'status' => 'Transferred Out', 'reason' => 'This student has transferred out.', 'next_school_year' => ''];
            }

            if ($academicStatus === 'Retained') {
                return ['eligible' => false, 'status' => 'Retained', 'reason' => 'Please contact the Registrar regarding your child\'s enrollment status.', 'next_school_year' => ''];
            }

            if ($academicStatus === '' || $academicStatus === null) {
                return ['eligible' => false, 'status' => 'Pending', 'reason' => 'Academic status has not been set yet. Please wait for the Registrar.', 'next_school_year' => ''];
            }

            $nextSY = $this->resolveNextSchoolYear($studentId);

            return [
                'eligible' => true,
                'status' => $academicStatus,
                'reason' => $academicStatus === 'Conditionally Promoted'
                    ? 'Eligible for re-enrollment (with review).'
                    : 'Eligible for re-enrollment.',
                'next_school_year' => $nextSY,
            ];
        } catch (\Throwable $e) {
            return ['eligible' => false, 'status' => 'Unknown', 'reason' => 'Unable to determine eligibility.', 'next_school_year' => ''];
        }
    }

    private function resolveNextSchoolYear(int $studentId): string
    {
        try {
            $latest = $this->db->table('enrollment_tbl')
                ->select('school_year')
                ->where('student_id', $studentId)
                ->orderBy('enrollment_date', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if (! $latest || empty($latest['school_year'])) {
                $calendarModel = new \App\Models\AcademicCalendarModel();
                $context = $calendarModel->getContext();
                $currentSY = (string) ($context['school_year'] ?? '');
                if ($currentSY === '') {
                    return '';
                }
                preg_match('/(\d{4})-(\d{4})/', $currentSY, $m);
                return isset($m[1], $m[2]) ? ((int) $m[1] + 1) . '-' . ((int) $m[2] + 1) : '';
            }

            preg_match('/(\d{4})-(\d{4})/', $latest['school_year'], $m);
            return isset($m[1], $m[2]) ? ((int) $m[1] + 1) . '-' . ((int) $m[2] + 1) : '';
        } catch (\Throwable $e) {
            return '';
        }
    }

    public function hasPendingEnrollment(int $studentId, string $schoolYear): bool
    {
        try {
            return (int) $this->db->table('enrollment_tbl')
                ->where('student_id', $studentId)
                ->where('school_year', $schoolYear)
                ->countAllResults() > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function getReEnrollmentData(int $studentId): ?array
    {
        try {
            $student = $this->db->table('students_tbl s')
                ->select('s.student_id, s.student_no, s.first_name, s.mid_name, s.last_name, s.academic_status')
                ->where('s.student_id', $studentId)
                ->limit(1)
                ->get()
                ->getRowArray();

            if (! $student) {
                return null;
            }

            $profile = $this->getStudentProfile($studentId);
            $guardians = $this->getGuardians($studentId);
            $credentials = $this->db->tableExists('student_credentials_tbl')
                ? $this->db->table('student_credentials_tbl')->where('student_id', $studentId)->limit(1)->get()->getRowArray()
                : null;

            $enrollment = $this->getLatestEnrollment($studentId);

            $currentGradeId = (int) ($enrollment['grade_level_id'] ?? 0);
            $nextGradeId = $this->getNextGradeLevelId($currentGradeId);

            $nextSY = $this->resolveNextSchoolYear($studentId);

            $eligibility = $this->getChildEligibility($studentId);

            return [
                'student' => $student,
                'profile' => $profile,
                'guardians' => $guardians,
                'credentials' => $credentials,
                'enrollment' => $enrollment,
                'next_grade_id' => $nextGradeId,
                'next_grade_name' => $this->getGradeNameById($nextGradeId),
                'next_school_year' => $nextSY,
                'eligibility' => $eligibility,
                'current_grade_name' => $this->getGradeNameById($currentGradeId),
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function getNextGradeLevelId(int $currentGradeId): int
    {
        if ($currentGradeId <= 0) {
            return 0;
        }

        try {
            $next = $this->db->table('grade_level_tbl')
                ->select('grade_level_id')
                ->where('grade_level_id >', $currentGradeId)
                ->orderBy('grade_level_id', 'ASC')
                ->limit(1)
                ->get()
                ->getRowArray();

            return (int) ($next['grade_level_id'] ?? 0);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private function getGradeNameById(int $gradeId): string
    {
        if ($gradeId <= 0) {
            return '';
        }

        try {
            $row = $this->db->table('grade_level_tbl')
                ->select('grade_name')
                ->where('grade_level_id', $gradeId)
                ->limit(1)
                ->get()
                ->getRowArray();

            return (string) ($row['grade_name'] ?? '');
        } catch (\Throwable $e) {
            return '';
        }
    }

    public function createReEnrollment(int $studentId, string $nextSchoolYear, int $nextGradeId, array $updates): array
    {
        if ($nextGradeId <= 0 || $nextSchoolYear === '') {
            return ['success' => false, 'message' => 'Invalid grade level or school year.'];
        }

        try {
            $this->db->transStart();

            if (! empty($updates['address']) || ! empty($updates['contact_number']) || ! empty($updates['email'])) {
                $profileUpdate = [];
                if (! empty($updates['address'])) {
                    $profileUpdate['address'] = $updates['address'];
                }
                if (! empty($updates['contact_number'])) {
                    $profileUpdate['father_contact'] = $updates['contact_number'];
                }
                if (! empty($updates['email'])) {
                    // Email is on users_tbl, not profile
                }
                if ($profileUpdate !== []) {
                    $this->db->table('students_profile_tbl')
                        ->where('student_id', $studentId)
                        ->update($profileUpdate);
                }
            }

            $existingEnrollment = $this->db->table('enrollment_tbl')
                ->where('student_id', $studentId)
                ->where('school_year', $nextSchoolYear)
                ->countAllResults();

            if ($existingEnrollment > 0) {
                $this->db->transRollback();
                return ['success' => false, 'message' => 'An enrollment record for this school year already exists.'];
            }

            $this->db->table('enrollment_tbl')->insert([
                'student_id' => $studentId,
                'school_year' => $nextSchoolYear,
                'grade_level_id' => $nextGradeId,
                'enrollment_status' => 'Pending',
                'enrollment_date' => date('Y-m-d'),
            ]);

            $enrollmentId = (int) $this->db->insertID();

            $this->db->transComplete();

            if ($enrollmentId <= 0) {
                return ['success' => false, 'message' => 'Unable to create re-enrollment record.'];
            }

            return ['success' => true, 'message' => 'Re-enrollment submitted successfully.', 'enrollment_id' => $enrollmentId];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return ['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()];
        }
    }

    public function getEnrollmentStatus(int $enrollmentId): ?array
    {
        try {
            return $this->db->table('enrollment_tbl e')
                ->select('e.enrollment_id, e.enrollment_status, e.school_year, e.enrollment_date, gl.grade_name, sec.section_name')
                ->join('grade_level_tbl gl', 'gl.grade_level_id = e.grade_level_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = e.section_id', 'left')
                ->where('e.enrollment_id', $enrollmentId)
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

    public function getSubjectCountForGrade(int $gradeLevelId): int
    {
        if ($gradeLevelId <= 0) {
            return 0;
        }

        try {
            return $this->db->table('subjects_tbl')
                ->where('grade_level_id', $gradeLevelId)
                ->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function getBookReservations(int $parentId, int $limit = 10): array
    {
        if (! $parentId) {
            return [];
        }

        try {
            $studentIds = array_column($this->getLinkedStudents($parentId), 'student_id');

            if (empty($studentIds)) {
                return [];
            }

            return $this->db->table('books_reservation_tbl br')
                ->select('br.reservation_id, br.student_id, br.reservation_date, br.status, s.first_name, s.last_name, COALESCE(SUM(i.quantity * b.price), 0) AS total_amount', false)
                ->join('students_tbl s', 's.student_id = br.student_id', 'left')
                ->join('book_reservation_items_tbl i', 'i.reservation_id = br.reservation_id', 'left')
                ->join('books_tbl b', 'b.book_id = i.book_id', 'left')
                ->whereIn('br.student_id', $studentIds)
                ->groupBy('br.reservation_id')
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
                $builder->where("(audience = 'All' OR FIND_IN_SET('Parents', audience) > 0)", null, false);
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
