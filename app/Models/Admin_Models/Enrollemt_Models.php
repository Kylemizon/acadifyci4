<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class Enrollemt_Models extends Model
{
    private const TABLE_STUDENTS = 'students_tbl';
    private const TABLE_STUDENT_PROFILE = 'students_profile_tbl';
    private const TABLE_STUDENT_CREDENTIALS = 'student_credentials_tbl';
    private const TABLE_ENROLLMENT = 'enrollment_tbl';
    private const TABLE_GUARDIANS = 'guardians_tbl';
    private const TABLE_USERS = 'users_tbl';
    private const GUARDIAN_TYPES = ['Father', 'Mother', 'Guardian'];
    private array $tableColumnsCache = [];

    protected $table = 'students_tbl';
    protected $primaryKey = 'student_id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'user_id',
        'student_no',
        'first_name',
        'mid_name',
        'last_name',
        'grade_level_id',
        'section_id',
        'status',
    ];

    public function getGradeLevels(): array
    {
        return $this->db->table('grade_level_tbl')
            ->select('grade_level_id, grade_name')
            ->orderBy('grade_name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getSections(): array
    {
        return $this->db->table('section_tbl')
            ->select('section_tbl.section_id, section_tbl.section_name, section_tbl.grade_level_id, grade_level_tbl.grade_name')
            ->join('grade_level_tbl', 'grade_level_tbl.grade_level_id = section_tbl.grade_level_id', 'left')
            ->orderBy('grade_level_tbl.grade_name', 'ASC')
            ->orderBy('section_tbl.section_name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function sectionMatchesGrade(int $sectionId, int $gradeLevelId): bool
    {
        return $this->db->table('section_tbl')
            ->where('section_id', $sectionId)
            ->where('grade_level_id', $gradeLevelId)
            ->countAllResults() > 0;
    }

    public function createEnrollmentRecord(
        array $studentData,
        array $profileData,
        array $guardiansData,
        array $credentialData,
        array $enrollmentData
    ): array {
        $this->db->transStart();

        $studentInsertData = $this->filterDataByExistingColumns(self::TABLE_STUDENTS, $studentData);
        $this->db->table(self::TABLE_STUDENTS)->insert($studentInsertData);
        $studentId = (int) $this->db->insertID();

        if ($studentId <= 0) {
            $this->db->transRollback();

            return ['success' => false];
        }

        $enrollmentId = 0;
        $studentNoUpdateData = $this->filterDataByExistingColumns(self::TABLE_STUDENTS, [
            'student_no' => $this->generateStudentNo($studentId),
        ]);

        if ($studentNoUpdateData !== []) {
            $this->db->table(self::TABLE_STUDENTS)
                ->where('student_id', $studentId)
                ->update($studentNoUpdateData);
        }

        $studentNo = $this->generateStudentNo($studentId);
        $email = $this->generateStudentEmail($studentNo);
        $passwordPlain = $this->generateStudentPassword((string) ($profileData['birth_date'] ?? ''), $studentNo);

        $userInsertData = $this->filterDataByExistingColumns(self::TABLE_USERS, [
            'username' => $email,
            'password' => password_hash($passwordPlain, PASSWORD_DEFAULT),
            'role' => 'Student',
            'status' => 'Active',
        ]);

        $this->db->table(self::TABLE_USERS)->insert($userInsertData);
        $userId = (int) $this->db->insertID();

        if ($userId <= 0) {
            $this->db->transRollback();

            return ['success' => false];
        }

        $studentAccountUpdateData = $this->filterDataByExistingColumns(self::TABLE_STUDENTS, [
            'student_no' => $studentNo,
            'user_id' => $userId,
        ]);

        if ($studentAccountUpdateData !== []) {
            $this->db->table(self::TABLE_STUDENTS)
                ->where('student_id', $studentId)
                ->update($studentAccountUpdateData);
        }

        $profileData['student_id'] = $studentId;
        $credentialData['student_id'] = $studentId;
        $enrollmentData['student_id'] = $studentId;

        $this->db->table(self::TABLE_STUDENT_PROFILE)
            ->insert($this->filterDataByExistingColumns(self::TABLE_STUDENT_PROFILE, $profileData));

        if (! $this->saveGuardiansData($studentId, $guardiansData)) {
            $this->db->transRollback();

            return ['success' => false];
        }

        $this->db->table(self::TABLE_STUDENT_CREDENTIALS)
            ->insert($this->filterDataByExistingColumns(self::TABLE_STUDENT_CREDENTIALS, $credentialData));
        $this->db->table(self::TABLE_ENROLLMENT)
            ->insert($this->filterDataByExistingColumns(self::TABLE_ENROLLMENT, $enrollmentData));
        $enrollmentId = (int) $this->db->insertID();

        $this->db->transComplete();

        if (! $this->db->transStatus() || $enrollmentId <= 0) {
            return ['success' => false];
        }

        return [
            'success' => true,
            'enrollment_id' => $enrollmentId,
            'student_no' => $studentNo,
            'email' => $email,
            'password' => $passwordPlain,
        ];
    }

    public function getEnrollmentList(array $filters = []): array
    {
        $builder = $this->db->table(self::TABLE_ENROLLMENT . ' e')
            ->select('e.enrollment_id, e.grade_level_id, e.section_id, e.school_year, e.enrollment_status, e.enrollment_date, s.student_no, s.first_name, s.mid_name, s.last_name, g.grade_name, sec.section_name')
            ->join(self::TABLE_STUDENTS . ' s', 's.student_id = e.student_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = e.grade_level_id', 'left')
            ->join('section_tbl sec', 'sec.section_id = e.section_id', 'left')
            ->orderBy('e.enrollment_date', 'DESC')
            ->orderBy('e.enrollment_id', 'DESC');

        $search = trim((string) ($filters['search'] ?? ''));
        $status = trim((string) ($filters['status'] ?? ''));
        $gradeLevelId = (int) ($filters['grade'] ?? 0);
        $sectionId = (int) ($filters['section'] ?? 0);

        if ($status !== '') {
            $builder->where('e.enrollment_status', $status);
        }

        if ($gradeLevelId > 0) {
            $builder->where('e.grade_level_id', $gradeLevelId);
        }

        if ($sectionId > 0) {
            $builder->where('e.section_id', $sectionId);
        }

        if ($search !== '') {
            $builder->groupStart()
                ->like('e.school_year', $search)
                ->orLike('e.enrollment_status', $search)
                ->orLike('s.student_no', $search)
                ->orLike('s.first_name', $search)
                ->orLike('s.mid_name', $search)
                ->orLike('s.last_name', $search)
                ->orLike('g.grade_name', $search)
                ->orLike('sec.section_name', $search)
                ->groupEnd();
        }

        return $builder->get()->getResultArray();
    }

    public function getEnrollmentCounts(): array
    {
        $base = [
            'total' => 0,
            'pending' => 0,
            'approved' => 0,
            'rejected' => 0,
        ];

        $rows = $this->db->table(self::TABLE_ENROLLMENT)
            ->select('enrollment_status, COUNT(*) AS total_count')
            ->groupBy('enrollment_status')
            ->get()
            ->getResultArray();

        $base['total'] = array_sum(array_map(static fn ($row): int => (int) ($row['total_count'] ?? 0), $rows));

        foreach ($rows as $row) {
            $status = strtolower((string) ($row['enrollment_status'] ?? ''));
            $count = (int) ($row['total_count'] ?? 0);

            if ($status === 'pending') {
                $base['pending'] = $count;
            } elseif ($status === 'approved') {
                $base['approved'] = $count;
            } elseif ($status === 'rejected') {
                $base['rejected'] = $count;
            }
        }

        return $base;
    }

    public function getEnrollmentExportData(int $enrollmentId): ?array
    {
        $guardianSelect = $this->buildGuardianSelectClause('s.student_id');

        $row = $this->db->table(self::TABLE_ENROLLMENT . ' e')
            ->select('e.enrollment_id, e.school_year, e.enrollment_status, e.enrollment_date, s.student_no, s.first_name, s.mid_name, s.last_name, sp.lrn, sp.nickname, sp.birth_date, sp.birth_place, sp.gender, sp.religion, sp.address, sp.last_school_attended, sp.last_school_year, sp.general_average, sp.grade_level_to_enroll, sp.four_ps_member, sp.father_name, sp.father_occupation, sp.father_contact, sp.mother_name, sp.mother_occupation, sp.mother_contact, ' . $guardianSelect . ', sp.photo, sc.birth_certificate, sc.municipal_birth_certificate, sc.sf10, sc.sf9, sc.diploma, sc.good_moral, sc.form_138, sc.for_grade1_ecd, sc.for_grade1_sf9, sc.for_grade1_sf10, sc.for_grade1_diploma, sc.for_grade1_birth_certificate, sc.remarks, g.grade_name, sec.section_name, u.username AS account_email')
            ->join(self::TABLE_STUDENTS . ' s', 's.student_id = e.student_id', 'left')
            ->join(self::TABLE_STUDENT_PROFILE . ' sp', 'sp.student_id = s.student_id', 'left')
            ->join(self::TABLE_STUDENT_CREDENTIALS . ' sc', 'sc.student_id = s.student_id', 'left')
            ->join(self::TABLE_USERS . ' u', 'u.user_id = s.user_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = e.grade_level_id', 'left')
            ->join('section_tbl sec', 'sec.section_id = e.section_id', 'left')
            ->where('e.enrollment_id', $enrollmentId)
            ->get()
            ->getRowArray();

        if ($row === null) {
            return null;
        }

        $row['account_password_preview'] = $this->generateStudentPassword((string) ($row['birth_date'] ?? ''), (string) ($row['student_no'] ?? ''));

        return $row;
    }

    public function getEnrollmentFormDataByStudentId(int $studentId): ?array
    {
        $guardianSelect = $this->buildGuardianSelectClause('s.student_id');

        $row = $this->db->table(self::TABLE_STUDENTS . ' s')
            ->select('s.student_id, s.first_name, s.mid_name AS middle_name, s.last_name, sp.lrn, sp.nickname, sp.birth_date, sp.birth_place, sp.gender, sp.religion, sp.address, sp.last_school_attended, sp.last_school_year, sp.general_average, sp.grade_level_to_enroll, sp.four_ps_member, sp.father_name, sp.father_occupation, sp.father_contact, sp.mother_name, sp.mother_occupation, sp.mother_contact, ' . $guardianSelect . ', sc.birth_certificate, sc.municipal_birth_certificate, sc.sf10, sc.sf9, sc.diploma, sc.good_moral, sc.form_138, sc.for_grade1_ecd, sc.for_grade1_sf9, sc.for_grade1_sf10, sc.for_grade1_diploma, sc.for_grade1_birth_certificate, sc.remarks, e.school_year, e.grade_level_id AS assigned_grade_level_id, e.section_id AS assigned_section_id')
            ->join(self::TABLE_STUDENT_PROFILE . ' sp', 'sp.student_id = s.student_id', 'left')
            ->join(self::TABLE_STUDENT_CREDENTIALS . ' sc', 'sc.student_id = s.student_id', 'left')
            ->join(self::TABLE_ENROLLMENT . ' e', 'e.student_id = s.student_id', 'left')
            ->where('s.student_id', $studentId)
            ->orderBy('e.enrollment_id', 'DESC')
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function getEnrollmentsBySchoolYear(?string $schoolYear = null): int
    {
        $query = $this->db->table(self::TABLE_ENROLLMENT);
        
        if ($schoolYear !== null) {
            $query->where('school_year', $schoolYear);
        }
        
        return $query->countAllResults();
    }

    public function getEnrollmentsThisMonth(): int
    {
        $thisMonth = date('Y-m');
        
        return $this->db->table(self::TABLE_ENROLLMENT)
            ->where('DATE_FORMAT(enrollment_date, "%Y-%m")', $thisMonth)
            ->countAllResults();
    }

    public function getEnrollmentsByGradeLevel(): array
    {
        return $this->db->table(self::TABLE_ENROLLMENT . ' e')
            ->select('gl.grade_level_id, gl.grade_name, COUNT(DISTINCT e.student_id) AS enrollment_count')
            ->join('grade_level_tbl gl', 'gl.grade_level_id = e.grade_level_id', 'left')
            ->groupBy('e.grade_level_id, gl.grade_name')
            ->orderBy('gl.grade_name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getTopGradeLevels(int $limit = 3): array
    {
        return $this->db->table(self::TABLE_ENROLLMENT . ' e')
            ->select('gl.grade_level_id, gl.grade_name, COUNT(DISTINCT e.student_id) AS enrollment_count')
            ->join('grade_level_tbl gl', 'gl.grade_level_id = e.grade_level_id', 'left')
            ->groupBy('e.grade_level_id, gl.grade_name')
            ->orderBy('enrollment_count', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getEnrollmentRate(): float
    {
        $totalSlots = $this->db->table('section_tbl')->countAllResults() * 40; // Assume 40 students per section
        $totalEnrolled = $this->db->table(self::TABLE_ENROLLMENT)
            ->where('enrollment_status', 'Approved')
            ->countAllResults();

        return $totalSlots > 0 ? round(($totalEnrolled / $totalSlots) * 100, 2) : 0.0;
    }

    private function generateStudentNo(int $studentId): string
    {
        return date('Y') . '-' . str_pad((string) $studentId, 3, '0', STR_PAD_LEFT);
    }

    private function generateStudentEmail(string $studentNo): string
    {
        return strtolower($studentNo) . '@acadify.edu.ph';
    }

    private function generateStudentPassword(string $birthDate, string $studentNo): string
    {
        $birthDateDigits = str_replace('-', '', $birthDate);

        return $birthDateDigits . $studentNo;
    }

    private function saveGuardiansData(int $studentId, array $guardiansData): bool
    {
        if (! $this->hasGuardiansTable()) {
            return true;
        }

        foreach ($guardiansData as $guardianRow) {
            $guardianType = (string) ($guardianRow['guardian_type'] ?? '');

            if (! in_array($guardianType, self::GUARDIAN_TYPES, true)) {
                continue;
            }

            $firstName = $this->normalizeNullableString($guardianRow['fname'] ?? null);
            $middleName = $this->normalizeNullableString($guardianRow['mname'] ?? null);
            $lastName = $this->normalizeNullableString($guardianRow['lname'] ?? null);
            $occupation = $this->normalizeNullableString($guardianRow['occupation'] ?? null);
            $contactNumber = $this->normalizeNullableString($guardianRow['contact_number'] ?? null);
            $relationship = $this->normalizeNullableString($guardianRow['relationship'] ?? null);

            if ($firstName === null && $middleName === null && $lastName === null && $occupation === null && $contactNumber === null && $relationship === null) {
                continue;
            }

            $guardianInsertData = $this->filterDataByExistingColumns(self::TABLE_GUARDIANS, [
                'student_id' => $studentId,
                'guardian_type' => $guardianType,
                'fname' => $firstName,
                'mname' => $middleName,
                'lname' => $lastName,
                'occupation' => $occupation,
                'contact_number' => $contactNumber,
                'relationship' => $relationship,
            ]);

            $isInserted = $this->db->table(self::TABLE_GUARDIANS)->insert($guardianInsertData);

            if (! $isInserted) {
                return false;
            }
        }

        return true;
    }

    private function buildGuardianSelectClause(string $studentIdExpression): string
    {
        if (! $this->hasGuardiansTable()) {
            return 'NULL AS guardian_name, NULL AS guardian_role, NULL AS guardian_occupation, NULL AS relationship, NULL AS guardian_contact';
        }

        $table = self::TABLE_GUARDIANS;

        return "(SELECT TRIM(CONCAT_WS(' ', g.fname, g.mname, g.lname)) FROM {$table} g WHERE g.student_id = {$studentIdExpression} AND g.guardian_type = 'Guardian' ORDER BY g.guardian_id DESC LIMIT 1) AS guardian_name, "
            . "(SELECT g.guardian_type FROM {$table} g WHERE g.student_id = {$studentIdExpression} AND g.guardian_type = 'Guardian' ORDER BY g.guardian_id DESC LIMIT 1) AS guardian_role, "
            . "(SELECT g.occupation FROM {$table} g WHERE g.student_id = {$studentIdExpression} AND g.guardian_type = 'Guardian' ORDER BY g.guardian_id DESC LIMIT 1) AS guardian_occupation, "
            . "(SELECT g.relationship FROM {$table} g WHERE g.student_id = {$studentIdExpression} AND g.guardian_type = 'Guardian' ORDER BY g.guardian_id DESC LIMIT 1) AS relationship, "
            . "(SELECT g.contact_number FROM {$table} g WHERE g.student_id = {$studentIdExpression} AND g.guardian_type = 'Guardian' ORDER BY g.guardian_id DESC LIMIT 1) AS guardian_contact";
    }

    private function normalizeNullableString(mixed $value): ?string
    {
        $normalized = trim((string) $value);

        return $normalized === '' ? null : $normalized;
    }

    private function hasGuardiansTable(): bool
    {
        return $this->db->tableExists(self::TABLE_GUARDIANS);
    }

    private function filterDataByExistingColumns(string $table, array $data): array
    {
        $filtered = [];

        foreach ($data as $column => $value) {
            if ($this->hasColumn($table, (string) $column)) {
                $filtered[$column] = $value;
            }
        }

        return $filtered;
    }

    private function hasColumn(string $table, string $column): bool
    {
        if (! isset($this->tableColumnsCache[$table])) {
            $this->tableColumnsCache[$table] = $this->db->tableExists($table)
                ? array_flip($this->db->getFieldNames($table))
                : [];
        }

        return isset($this->tableColumnsCache[$table][$column]);
    }
}
