<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class StudentManagementModel extends Model
{
    private const REQUIREMENT_CREDENTIAL_CODES = [
        'birth_certificate',
        'municipal_birth_certificate',
        'sf10',
        'sf9',
        'diploma',
        'good_moral',
        'form_138',
        'for_grade1_ecd',
        'for_grade1_sf9',
        'for_grade1_sf10',
        'for_grade1_diploma',
        'for_grade1_birth_certificate',
    ];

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

    public function getSections(?int $gradeLevelId = null): array
    {
        $builder = $this->db->table('section_tbl s')
            ->select('s.section_id, s.section_name, s.grade_level_id, g.grade_name')
            ->join('grade_level_tbl g', 'g.grade_level_id = s.grade_level_id', 'left')
            ->orderBy('g.grade_name', 'ASC')
            ->orderBy('s.section_name', 'ASC');

        if ($gradeLevelId !== null && $gradeLevelId > 0) {
            $builder->where('s.grade_level_id', $gradeLevelId);
        }

        return $builder->get()->getResultArray();
    }

    public function getGraduatedTotal(): int
    {
        if ($this->db->tableExists('graduates_tbl')) {
            return (int) $this->db->table('graduates_tbl')->countAllResults();
        }

        return (int) $this->db->table('students_tbl')
            ->where('status', 'Graduated')
            ->countAllResults();
    }

    public function sectionMatchesGrade(int $sectionId, int $gradeLevelId): bool
    {
        return $this->db->table('section_tbl')
            ->where('section_id', $sectionId)
            ->where('grade_level_id', $gradeLevelId)
            ->countAllResults() > 0;
    }

    public function getStudentList(array $filters = []): array
    {
        $status = trim((string) ($filters['status'] ?? ''));
        $gradeId = (int) ($filters['grade'] ?? 0);
        $sectionId = (int) ($filters['section'] ?? 0);
        $search = trim((string) ($filters['search'] ?? ''));
        $hasGraduatesTable = $this->db->tableExists('graduates_tbl');
        $hasStudentGradeLevel = $this->hasColumn('students_tbl', 'grade_level_id');
        $hasStudentSection = $this->hasColumn('students_tbl', 'section_id');

        $builder = $this->db->table('students_tbl s')
            ->select('s.student_id, s.student_no, s.first_name, s.mid_name, s.last_name, s.status, s.academic_status, sp.*, u.username AS account_email')
            ->join('students_profile_tbl sp', 'sp.student_id = s.student_id', 'left')
            ->join('users_tbl u', 'u.user_id = s.user_id', 'left')
            ->orderBy('s.last_name', 'ASC')
            ->orderBy('s.first_name', 'ASC');

        if ($hasStudentGradeLevel && $hasStudentSection) {
            $builder->select('s.grade_level_id, s.section_id, g.grade_name, sec.section_name')
                ->join('grade_level_tbl g', 'g.grade_level_id = s.grade_level_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = s.section_id', 'left');
        } else {
            $builder->join($this->latestEnrollmentSubquery(), 'latest_enrollment.student_id = s.student_id', 'left', false)
                ->join('grade_level_tbl g', 'g.grade_level_id = latest_enrollment.grade_level_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = latest_enrollment.section_id', 'left')
                ->select('latest_enrollment.grade_level_id AS grade_level_id, latest_enrollment.section_id AS section_id, g.grade_name, sec.section_name');
        }

        if ($status === 'Graduated') {
            $builder->where('s.status', 'Graduated');

            if ($hasGraduatesTable) {
                $builder->join('graduates_tbl gr', 'gr.student_id = s.student_id', 'left')
                    ->select('gr.graduation_date, gr.school_year, gr.honors');
            }
        } elseif ($status !== '' && in_array($status, ['Active', 'Inactive'], true)) {
            $builder->where('s.status', $status);
        } else {
            $builder->where('s.status !=', 'Graduated');
        }

        if ($gradeId > 0) {
            $builder->where($hasStudentGradeLevel && $hasStudentSection ? 's.grade_level_id' : 'latest_enrollment.grade_level_id', $gradeId);
        }

        if ($sectionId > 0) {
            $builder->where($hasStudentGradeLevel && $hasStudentSection ? 's.section_id' : 'latest_enrollment.section_id', $sectionId);
        }

        if ($search !== '') {
            $builder->groupStart()
                ->like('s.student_no', $search)
                ->orLike('s.first_name', $search)
                ->orLike('s.last_name', $search)
                ->orLike('g.grade_name', $search)
                ->orLike('sec.section_name', $search)
                ->groupEnd();
        }

        return $builder->get()->getResultArray();
    }

    public function getStudentProfile(int $studentId): ?array
    {
        $hasStudentGradeLevel = $this->hasColumn('students_tbl', 'grade_level_id');
        $hasStudentSection = $this->hasColumn('students_tbl', 'section_id');

        $builder = $this->db->table('students_tbl s')
            ->select('s.student_id, s.student_no, s.first_name, s.mid_name, s.last_name, s.status, s.academic_status, sp.*, sc.*, u.username AS account_email')
            ->join('students_profile_tbl sp', 'sp.student_id = s.student_id', 'left')
            ->join('student_credentials_tbl sc', 'sc.student_id = s.student_id', 'left')
            ->join('users_tbl u', 'u.user_id = s.user_id', 'left')
            ->where('s.student_id', $studentId);

        if ($hasStudentGradeLevel && $hasStudentSection) {
            $builder->select('s.grade_level_id, s.section_id, g.grade_name, sec.section_name')
                ->join('grade_level_tbl g', 'g.grade_level_id = s.grade_level_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = s.section_id', 'left');
        } else {
            $builder->join($this->latestEnrollmentSubquery(), 'latest_enrollment.student_id = s.student_id', 'left', false)
                ->join('grade_level_tbl g', 'g.grade_level_id = latest_enrollment.grade_level_id', 'left')
                ->join('section_tbl sec', 'sec.section_id = latest_enrollment.section_id', 'left')
                ->select('latest_enrollment.grade_level_id AS grade_level_id, latest_enrollment.section_id AS section_id, g.grade_name, sec.section_name');
        }

        $row = $builder->get()->getRowArray();

        if (! $row) {
            return null;
        }

        $latestEnrollment = $this->db->table('enrollment_tbl')
            ->select('school_year, enrollment_status, enrollment_date')
            ->where('student_id', $studentId)
            ->orderBy('enrollment_date', 'DESC')
            ->orderBy('enrollment_id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $row['school_year'] = (string) ($latestEnrollment['school_year'] ?? 'N/A');
        $row['enrollment_status'] = (string) ($latestEnrollment['enrollment_status'] ?? 'N/A');
        $row['enrollment_date'] = (string) ($latestEnrollment['enrollment_date'] ?? ($row['enrollment_date'] ?? 'N/A'));

        $row['guardian_name'] = null;
        $row['guardian_role'] = null;
        $row['guardian_occupation'] = null;
        $row['relationship'] = null;
        $row['guardian_contact'] = null;

        if ($this->db->tableExists('guardians_tbl')) {
            $guardian = $this->db->table('guardians_tbl')
                ->select('fname, mname, lname, guardian_type, occupation, relationship, contact_number')
                ->where('student_id', $studentId)
                ->orderBy('guardian_id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($guardian) {
                $nameParts = array_filter([
                    trim((string) ($guardian['fname'] ?? '')),
                    trim((string) ($guardian['mname'] ?? '')),
                    trim((string) ($guardian['lname'] ?? '')),
                ], static fn (string $part): bool => $part !== '');

                $row['guardian_name'] = implode(' ', $nameParts);
                $row['guardian_role'] = $guardian['guardian_type'] ?? null;
                $row['guardian_occupation'] = $guardian['occupation'] ?? null;
                $row['relationship'] = $guardian['relationship'] ?? null;
                $row['guardian_contact'] = $guardian['contact_number'] ?? null;
            }
        }

        $assignments = [];

        if ($this->db->tableExists('assign_teachers_tbl')) {
            try {
                $assignments = $this->db->table('assign_teachers_tbl a')
                    ->select('sub.subject_name, t.first_name AS teacher_first_name, t.last_name AS teacher_last_name')
                    ->join('subjects_tbl sub', 'sub.subject_id = a.subject_id', 'left')
                    ->join('teachers_tbl t', 't.teacher_id = a.teacher_id', 'left')
                    ->where('a.grade_level_id', (int) ($row['grade_level_id'] ?? 0))
                    ->where('a.section_id', (int) ($row['section_id'] ?? 0))
                    ->get()
                    ->getResultArray();
            } catch (\Throwable $e) {
                $assignments = [];
            }
        }

        $subjects = [];

        foreach ($assignments as $assignment) {
            $subjectName = trim((string) ($assignment['subject_name'] ?? ''));

            if ($subjectName !== '') {
                $subjects[] = $subjectName;
            }
        }

        $subjects = array_values(array_unique($subjects));
        $row['current_subjects'] = $subjects ? implode(', ', $subjects) : 'Not assigned';

        $adviserName = '';

        if ($this->db->tableExists('adviser_assignment_tbl')) {
            try {
                $adviserRow = $this->db->table('adviser_assignment_tbl aa')
                    ->select('t.first_name, t.last_name')
                    ->join('teachers_tbl t', 't.teacher_id = aa.teacher_id', 'left')
                    ->where('aa.section_id', (int) ($row['section_id'] ?? 0))
                    ->where('aa.status', 'Active')
                    ->orderBy('aa.assigned_date', 'DESC')
                    ->get()
                    ->getRowArray();

                $adviserName = trim((string) (($adviserRow['first_name'] ?? '') . ' ' . ($adviserRow['last_name'] ?? '')));
            } catch (\Throwable $e) {
                $adviserName = '';
            }
        }

        $row['assigned_teacher'] = $adviserName !== '' ? $adviserName : 'Not assigned';

        $subjectGradeRows = [];
        $gradeRows = $this->db->table('students_grade_tbl g')
            ->select('sub.subject_name, t.first_name AS teacher_first_name, t.last_name AS teacher_last_name, ROUND(AVG(g.grade), 2) AS grade_value', false)
            ->join('subjects_tbl sub', 'sub.subject_id = g.subject_id', 'left')
            ->join('teachers_tbl t', 't.teacher_id = g.teacher_id', 'left')
            ->where('g.student_id', $studentId)
            ->groupBy('g.subject_id')
            ->groupBy('sub.subject_name')
            ->groupBy('t.first_name')
            ->groupBy('t.last_name')
            ->orderBy('sub.subject_name', 'ASC')
            ->get()
            ->getResultArray();

        $gradeTotal = 0.0;
        $gradeCount = 0;

        foreach ($gradeRows as $gradeRow) {
            $gradeValue = (float) ($gradeRow['grade_value'] ?? 0);
            $teacherName = trim((string) ($gradeRow['teacher_first_name'] ?? '') . ' ' . (string) ($gradeRow['teacher_last_name'] ?? ''));
            $subjectGradeRows[] = [
                'subject_name' => trim((string) ($gradeRow['subject_name'] ?? '')),
                'teacher_name' => $teacherName !== '' ? $teacherName : 'Not assigned',
                'grade' => $gradeValue,
                'remarks' => $gradeValue >= 75 ? 'Passed' : 'Failed',
            ];

            if ($gradeValue > 0) {
                $gradeTotal += $gradeValue;
                $gradeCount++;
            }
        }

        $computedAverage = $gradeCount > 0 ? round($gradeTotal / $gradeCount, 2) : 0.0;
        $profileAverage = (float) ($row['general_average'] ?? 0);
        $row['general_average'] = $profileAverage > 0 ? $profileAverage : $computedAverage;
        $row['subject_grade_rows'] = $subjectGradeRows;

        $attendanceSummary = [
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'total' => 0,
            'attendance_percentage' => 0.0,
        ];

        $attendanceRows = $this->db->table('attendance_tbl')
            ->select('status, COUNT(*) AS total')
            ->where('student_id', $studentId)
            ->groupBy('status')
            ->get()
            ->getResultArray();

        foreach ($attendanceRows as $attendanceRow) {
            $status = strtolower(trim((string) ($attendanceRow['status'] ?? '')));
            $total = (int) ($attendanceRow['total'] ?? 0);
            $attendanceSummary['total'] += $total;

            if ($status === 'present') {
                $attendanceSummary['present'] += $total;
            } elseif ($status === 'absent') {
                $attendanceSummary['absent'] += $total;
            } elseif ($status === 'late') {
                $attendanceSummary['late'] += $total;
            }
        }

        if ($attendanceSummary['total'] > 0) {
            $attendanceSummary['attendance_percentage'] = round(($attendanceSummary['present'] / $attendanceSummary['total']) * 100, 2);
        }

        $row['attendance_summary'] = $attendanceSummary;

        $credential = $this->db->table('student_credentials_tbl')
            ->where('student_id', $studentId)
            ->get()
            ->getRowArray();

        $row['documents'] = [
            'birth_certificate' => (int) ($credential['birth_certificate'] ?? 0) === 1 || (int) ($credential['municipal_birth_certificate'] ?? 0) === 1,
            'report_card' => (int) ($credential['form_138'] ?? 0) === 1 || (int) ($credential['sf9'] ?? 0) === 1 || (int) ($credential['sf10'] ?? 0) === 1,
            'good_moral' => (int) ($credential['good_moral'] ?? 0) === 1,
            'id_picture' => trim((string) ($row['photo'] ?? '')) !== '',
        ];

        $requirementUploads = [];
        if ($this->db->tableExists('enrollment_requirement_uploads') && $this->db->tableExists('enrollment_tbl')) {
            $latestEnrollment = $this->db->table('enrollment_tbl')
                ->select('enrollment_id')
                ->where('student_id', $studentId)
                ->orderBy('enrollment_id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($latestEnrollment) {
                $uploadRows = $this->db->table('enrollment_requirement_uploads')
                    ->where('enrollment_id', (int) $latestEnrollment['enrollment_id'])
                    ->get()
                    ->getResultArray();

                foreach ($uploadRows as $uploadRow) {
                    $code = (string) ($uploadRow['requirement_code'] ?? '');
                    if ($code !== '') {
                        $requirementUploads[$code] = $uploadRow;
                    }
                }
            }
        }
        $row['requirement_uploads'] = $requirementUploads;

        $studentUploadedFiles = [];
        $credentialUploadDir = WRITEPATH . 'uploads/credentials/' . $studentId . '/';
        if (is_dir($credentialUploadDir)) {
            foreach ((array) glob($credentialUploadDir . '*') as $path) {
                $code = pathinfo((string) $path, PATHINFO_FILENAME);
                $studentUploadedFiles[$code] = basename((string) $path);
            }
        }
        $row['student_uploaded_files'] = $studentUploadedFiles;

        $row['enrollment_form'] = [
            'student_type' => (string) ($row['student_type'] ?? 'N/A'),
            'nickname' => (string) ($row['nickname'] ?? 'N/A'),
            'religion' => (string) ($row['religion'] ?? 'N/A'),
            'last_school_attended' => (string) ($row['last_school_attended'] ?? 'N/A'),
            'last_school_year' => (string) ($row['last_school_year'] ?? 'N/A'),
            'grade_level_to_enroll' => (string) ($row['grade_level_to_enroll'] ?? 'N/A'),
            'four_ps_member' => (string) ($row['four_ps_member'] ?? 'N/A'),
            'father_occupation' => (string) ($row['father_occupation'] ?? 'N/A'),
            'mother_occupation' => (string) ($row['mother_occupation'] ?? 'N/A'),
            'guardian_occupation' => (string) ($row['guardian_occupation'] ?? 'N/A'),
            'birth_certificate' => (int) ($row['birth_certificate'] ?? 0) === 1,
            'municipal_birth_certificate' => (int) ($row['municipal_birth_certificate'] ?? 0) === 1,
            'sf10' => (int) ($row['sf10'] ?? 0) === 1,
            'sf9' => (int) ($row['sf9'] ?? 0) === 1,
            'diploma' => (int) ($row['diploma'] ?? 0) === 1,
            'good_moral' => (int) ($row['good_moral'] ?? 0) === 1,
            'form_138' => (int) ($row['form_138'] ?? 0) === 1,
            'for_grade1_ecd' => (int) ($row['for_grade1_ecd'] ?? 0) === 1,
            'for_grade1_sf9' => (int) ($row['for_grade1_sf9'] ?? 0) === 1,
            'for_grade1_sf10' => (int) ($row['for_grade1_sf10'] ?? 0) === 1,
            'for_grade1_diploma' => (int) ($row['for_grade1_diploma'] ?? 0) === 1,
            'for_grade1_birth_certificate' => (int) ($row['for_grade1_birth_certificate'] ?? 0) === 1,
            'remarks' => (string) ($row['remarks'] ?? ''),
        ];

        $paymentSummary = [
            'total_fees' => 0.0,
            'paid_amount' => 0.0,
            'remaining_balance' => 0.0,
            'payment_status' => 'Not available',
        ];

        if ($this->db->tableExists('student_billing_tbl')) {
            $billing = $this->db->table('student_billing_tbl')
                ->where('student_id', $studentId)
                ->orderBy('billing_id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($billing) {
                $paymentSummary['total_fees'] = (float) ($billing['total_fees'] ?? 0);
                $paymentSummary['paid_amount'] = (float) ($billing['paid_amount'] ?? 0);
                $paymentSummary['remaining_balance'] = (float) ($billing['remaining_balance'] ?? max($paymentSummary['total_fees'] - $paymentSummary['paid_amount'], 0));
                $paymentSummary['payment_status'] = trim((string) ($billing['payment_status'] ?? 'Not available'));
            }
        }

        $row['payment_summary'] = $paymentSummary;

        if ($this->db->tableExists('graduates_tbl')) {
            $graduate = $this->db->table('graduates_tbl')
                ->select('school_year, honors, graduation_date')
                ->where('student_id', $studentId)
                ->orderBy('graduate_id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($graduate) {
                $row['honors'] = (string) ($graduate['honors'] ?? '');

                if (trim((string) ($row['school_year'] ?? '')) === '' || (string) ($row['school_year'] ?? '') === 'N/A') {
                    $row['school_year'] = (string) ($graduate['school_year'] ?? 'N/A');
                }
            }
        }

        return $row;
    }

    public function studentNoExistsForOther(string $studentNo, int $studentId): bool
    {
        return $this->db->table('students_tbl')
            ->where('student_no', trim($studentNo))
            ->where('student_id !=', $studentId)
            ->countAllResults() > 0;
    }

    public function emailExistsForOther(string $email, int $studentId): bool
    {
        $current = $this->db->table('students_tbl')
            ->select('user_id')
            ->where('student_id', $studentId)
            ->get()
            ->getRowArray();

        $currentUserId = (int) ($current['user_id'] ?? 0);

        $builder = $this->db->table('users_tbl')
            ->where('username', trim(strtolower($email)));

        if ($currentUserId > 0) {
            $builder->where('user_id !=', $currentUserId);
        }

        return $builder->countAllResults() > 0;
    }

    public function createStudentRecord(array $studentData, array $profileData, string $email, array $guardianData = []): bool
    {
        $this->db->transStart();

        $normalizedEmail = trim(strtolower($email));
        $safeEmail = $this->buildUniqueUsername($normalizedEmail);
        $passwordSeed = preg_replace('/[^0-9]/', '', (string) ($profileData['birth_date'] ?? '')) . (string) ($studentData['student_no'] ?? '');

        $this->db->table('users_tbl')->insert([
            'username' => $safeEmail,
            'password' => password_hash($passwordSeed !== '' ? $passwordSeed : 'Acadify@123', PASSWORD_DEFAULT),
            'role' => 'Student',
            'status' => ((string) ($studentData['status'] ?? 'Active')) === 'Inactive' ? 'Inactive' : 'Active',
        ]);

        $userId = (int) $this->db->insertID();

        if ($userId <= 0) {
            $this->db->transRollback();

            return false;
        }

        $studentData['user_id'] = $userId;
        $this->db->table('students_tbl')->insert($studentData);

        $studentId = (int) $this->db->insertID();

        if ($studentId <= 0) {
            $this->db->transRollback();

            return false;
        }

        $profileData['student_id'] = $studentId;
        $this->db->table('students_profile_tbl')->insert($profileData);

        if (! $this->syncGuardianRecord($studentId, $guardianData)) {
            $this->db->transRollback();

            return false;
        }

        if (! $this->syncGraduationRecord($studentId, (string) ($studentData['status'] ?? 'Active'))) {
            $this->db->transRollback();

            return false;
        }

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    public function updateStudentRecord(int $studentId, array $studentData, array $profileData, string $email, array $credentialData = [], array $guardianData = []): bool
    {
        $this->db->transStart();

        $student = $this->db->table('students_tbl')
            ->select('student_id, user_id')
            ->where('student_id', $studentId)
            ->limit(1)
            ->get()
            ->getRowArray();

        if (! $student) {
            $this->db->transRollback();

            return false;
        }

        $userId = (int) ($student['user_id'] ?? 0);

        $this->db->table('students_tbl')
            ->where('student_id', $studentId)
            ->update($studentData);

        $profileExists = $this->db->table('students_profile_tbl')
            ->where('student_id', $studentId)
            ->countAllResults() > 0;

        if ($profileExists) {
            $this->db->table('students_profile_tbl')
                ->where('student_id', $studentId)
                ->update($profileData);
        } else {
            $profileData['student_id'] = $studentId;
            $this->db->table('students_profile_tbl')->insert($profileData);
        }

        if ($userId > 0) {
            $this->db->table('users_tbl')
                ->where('user_id', $userId)
                ->update([
                    'username' => trim(strtolower($email)),
                    'status' => ((string) ($studentData['status'] ?? 'Active')) === 'Inactive' ? 'Inactive' : 'Active',
                ]);
        }

        if ($credentialData !== []) {
            $credentialExists = $this->db->table('student_credentials_tbl')
                ->where('student_id', $studentId)
                ->countAllResults() > 0;

            if ($credentialExists) {
                $this->db->table('student_credentials_tbl')
                    ->where('student_id', $studentId)
                    ->update($credentialData);
            } else {
                $credentialData['student_id'] = $studentId;
                $this->db->table('student_credentials_tbl')->insert($credentialData);
            }
        }

        if (! $this->syncGuardianRecord($studentId, $guardianData)) {
            $this->db->transRollback();

            return false;
        }

        if (! $this->syncGraduationRecord($studentId, (string) ($studentData['status'] ?? 'Active'))) {
            $this->db->transRollback();

            return false;
        }

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    private function syncGuardianRecord(int $studentId, array $guardianData): bool
    {
        if (! $this->db->tableExists('guardians_tbl')) {
            return true;
        }

        $name = trim((string) ($guardianData['name'] ?? ''));
        $occupation = trim((string) ($guardianData['occupation'] ?? ''));
        $relationship = trim((string) ($guardianData['relationship'] ?? ''));
        $contact = trim((string) ($guardianData['contact'] ?? ''));

        if ($name === '' && $occupation === '' && $relationship === '' && $contact === '') {
            return true;
        }

        $parts = $name !== '' ? preg_split('/\s+/', $name) : [];
        $fname = $parts[0] ?? '';
        $lname = count($parts) > 1 ? $parts[count($parts) - 1] : '';
        $mname = count($parts) > 2 ? implode(' ', array_slice($parts, 1, -1)) : '';

        $payload = [
            'fname' => $fname,
            'mname' => $mname,
            'lname' => $lname,
            'occupation' => $occupation !== '' ? $occupation : null,
            'contact_number' => $contact !== '' ? $contact : null,
            'relationship' => $relationship !== '' ? $relationship : null,
        ];

        $existing = $this->db->table('guardians_tbl')
            ->select('guardian_id')
            ->where('student_id', $studentId)
            ->orderBy('guardian_id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        if ($existing) {
            return (bool) $this->db->table('guardians_tbl')
                ->where('guardian_id', (int) $existing['guardian_id'])
                ->update($payload);
        }

        $payload['student_id'] = $studentId;
        $payload['guardian_type'] = 'Guardian';

        return (bool) $this->db->table('guardians_tbl')->insert($payload);
    }

    public function updateStudentPhoto(int $studentId, string $photoPath): bool
    {
        $profileExists = $this->db->table('students_profile_tbl')
            ->where('student_id', $studentId)
            ->countAllResults() > 0;

        if (! $profileExists) {
            return (bool) $this->db->table('students_profile_tbl')->insert([
                'student_id' => $studentId,
                'photo' => $photoPath,
            ]);
        }

        return (bool) $this->db->table('students_profile_tbl')
            ->where('student_id', $studentId)
            ->update(['photo' => $photoPath]);
    }

    public function saveRequirementUpload(int $studentId, string $requirementCode, string $storedFileName, int $uploadedBy = 0): bool
    {
        if (! $this->db->tableExists('enrollment_requirement_uploads') || ! $this->db->tableExists('enrollment_tbl')) {
            return false;
        }

        $enrollment = $this->db->table('enrollment_tbl')
            ->select('enrollment_id')
            ->where('student_id', $studentId)
            ->orderBy('enrollment_id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $enrollmentId = (int) ($enrollment['enrollment_id'] ?? 0);

        if ($enrollmentId <= 0) {
            return false;
        }

        $this->db->transStart();

        $this->db->table('enrollment_requirement_uploads')
            ->where('enrollment_id', $enrollmentId)
            ->where('requirement_code', $requirementCode)
            ->delete();

        $this->db->table('enrollment_requirement_uploads')->insert([
            'enrollment_id' => $enrollmentId,
            'requirement_code' => $requirementCode,
            'stored_file_name' => $storedFileName,
            'file_path' => 'writable/uploads/enrollment_requirements/' . $storedFileName,
            'uploaded_by' => $uploadedBy > 0 ? $uploadedBy : null,
        ]);

        if ($this->db->tableExists('student_credentials_tbl') && in_array($requirementCode, self::REQUIREMENT_CREDENTIAL_CODES, true)) {
            $credentialExists = $this->db->table('student_credentials_tbl')
                ->where('student_id', $studentId)
                ->countAllResults() > 0;

            if ($credentialExists) {
                $this->db->table('student_credentials_tbl')
                    ->where('student_id', $studentId)
                    ->update([$requirementCode => 1]);
            } else {
                $this->db->table('student_credentials_tbl')->insert([
                    'student_id' => $studentId,
                    $requirementCode => 1,
                ]);
            }
        }

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    public function deleteStudentRecord(int $studentId): bool
    {
        $this->db->transStart();

        $student = $this->db->table('students_tbl')
            ->select('user_id')
            ->where('student_id', $studentId)
            ->get()
            ->getRowArray();

        if (! $student) {
            $this->db->transRollback();

            return false;
        }

        $userId = (int) ($student['user_id'] ?? 0);

        if ($this->db->tableExists('parent_student_map_tbl')) {
            $this->db->table('parent_student_map_tbl')->where('student_id', $studentId)->delete();
        }

        if ($this->db->tableExists('graduates_tbl')) {
            $this->db->table('graduates_tbl')->where('student_id', $studentId)->delete();
        }

        $this->db->table('enrollment_tbl')->where('student_id', $studentId)->delete();
        $this->db->table('student_credentials_tbl')->where('student_id', $studentId)->delete();
        $this->db->table('students_profile_tbl')->where('student_id', $studentId)->delete();
        $this->db->table('students_tbl')->where('student_id', $studentId)->delete();

        if ($userId > 0) {
            $this->db->table('users_tbl')->where('user_id', $userId)->delete();
        }

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    public function promoteStudent(int $studentId): array
    {
        $student = $this->db->table('students_tbl')
            ->select('student_id, grade_level_id, section_id, status')
            ->where('student_id', $studentId)
            ->get()
            ->getRowArray();

        if (! $student) {
            return [
                'success' => false,
                'message' => 'Student record not found.',
            ];
        }

        if ((string) ($student['status'] ?? '') === 'Graduated') {
            return [
                'success' => false,
                'message' => 'Student is already marked as Graduated.',
            ];
        }

        $currentGradeLevelId = (int) ($student['grade_level_id'] ?? 0);
        $nextGrade = $this->db->table('grade_level_tbl')
            ->select('grade_level_id, grade_name')
            ->where('grade_level_id >', $currentGradeLevelId)
            ->orderBy('grade_level_id', 'ASC')
            ->limit(1)
            ->get()
            ->getRowArray();

        if (! $nextGrade) {
            $updated = $this->db->table('students_tbl')
                ->where('student_id', $studentId)
                ->update(['status' => 'Graduated']);

            if ($updated && ! $this->syncGraduationRecord($studentId, 'Graduated')) {
                return [
                    'success' => false,
                    'message' => 'Unable to record graduation details.',
                ];
            }

            return [
                'success' => (bool) $updated,
                'message' => $updated ? 'Student has no next grade level and was marked as Graduated.' : 'Unable to update student status.',
            ];
        }

        $nextGradeLevelId = (int) ($nextGrade['grade_level_id'] ?? 0);
        $currentSectionId = (int) ($student['section_id'] ?? 0);

        $nextSection = null;
        $currentSectionName = '';

        if ($currentSectionId > 0) {
            $currentSection = $this->db->table('section_tbl')
                ->select('section_name')
                ->where('section_id', $currentSectionId)
                ->limit(1)
                ->get()
                ->getRowArray();

            $currentSectionName = trim((string) ($currentSection['section_name'] ?? ''));
        }

        if ($currentSectionName !== '') {
            $nextSection = $this->db->table('section_tbl')
                ->select('section_id')
                ->where('grade_level_id', $nextGradeLevelId)
                ->where('section_name', $currentSectionName)
                ->limit(1)
                ->get()
                ->getRowArray();
        }

        if (! $nextSection) {
            $nextSection = $this->db->table('section_tbl')
                ->select('section_id')
                ->where('grade_level_id', $nextGradeLevelId)
                ->orderBy('section_name', 'ASC')
                ->limit(1)
                ->get()
                ->getRowArray();
        }

        if (! $nextSection) {
            return [
                'success' => false,
                'message' => 'No section available for the next grade level.',
            ];
        }

        $updated = $this->db->table('students_tbl')
            ->where('student_id', $studentId)
            ->update([
                'grade_level_id' => $nextGradeLevelId,
                'section_id' => (int) ($nextSection['section_id'] ?? 0),
                'status' => 'Active',
            ]);

        if (! $updated) {
            return [
                'success' => false,
                'message' => 'Unable to promote student.',
            ];
        }

        return [
            'success' => true,
            'message' => 'Student promoted to the next grade level successfully.',
        ];
    }

    public function markStudentAsGraduated(int $studentId): array
    {
        $student = $this->db->table('students_tbl')
            ->select('student_id, status')
            ->where('student_id', $studentId)
            ->limit(1)
            ->get()
            ->getRowArray();

        if (! $student) {
            return [
                'success' => false,
                'message' => 'Student record not found.',
            ];
        }

        if ((string) ($student['status'] ?? '') === 'Graduated') {
            return [
                'success' => true,
                'message' => 'Student is already marked as Graduated.',
            ];
        }

        $updated = $this->db->table('students_tbl')
            ->where('student_id', $studentId)
            ->update(['status' => 'Graduated']);

        if (! $updated) {
            return [
                'success' => false,
                'message' => 'Unable to update student status.',
            ];
        }

        if (! $this->syncGraduationRecord($studentId, 'Graduated')) {
            return [
                'success' => false,
                'message' => 'Unable to record graduation details.',
            ];
        }

        return [
            'success' => true,
            'message' => 'Student marked as Graduated successfully.',
        ];
    }

    public function updateAcademicStatus(int $studentId, string $academicStatus): array
    {
        $allowed = ['Promoted', 'Conditionally Promoted', 'Retained', 'Transferred Out', 'Graduated'];

        if (! in_array($academicStatus, $allowed, true)) {
            return ['success' => false, 'message' => 'Invalid academic status.'];
        }

        $student = $this->db->table('students_tbl')
            ->select('student_id')
            ->where('student_id', $studentId)
            ->limit(1)
            ->get()
            ->getRowArray();

        if (! $student) {
            return ['success' => false, 'message' => 'Student not found.'];
        }

        $updated = $this->db->table('students_tbl')
            ->where('student_id', $studentId)
            ->update(['academic_status' => $academicStatus]);

        if (! $updated) {
            return ['success' => false, 'message' => 'Unable to update academic status.'];
        }

        return ['success' => true, 'message' => 'Academic status updated successfully.'];
    }

    private function syncGraduationRecord(int $studentId, string $status): bool
    {
        if (! $this->db->tableExists('graduates_tbl')) {
            return true;
        }

        $normalizedStatus = trim($status);

        if ($normalizedStatus !== 'Graduated') {
            $this->db->table('graduates_tbl')
                ->where('student_id', $studentId)
                ->delete();

            return true;
        }

        $existing = $this->db->table('graduates_tbl')
            ->select('graduate_id')
            ->where('student_id', $studentId)
            ->limit(1)
            ->get()
            ->getRowArray();

        $data = [
            'student_id' => $studentId,
            'graduation_date' => date('Y-m-d'),
            'school_year' => $this->resolveStudentSchoolYear($studentId),
        ];

        if ($existing) {
            return (bool) $this->db->table('graduates_tbl')
                ->where('graduate_id', (int) ($existing['graduate_id'] ?? 0))
                ->update($data);
        }

        $data['honors'] = null;

        return (bool) $this->db->table('graduates_tbl')->insert($data);
    }

    private function hasColumn(string $table, string $column): bool
    {
        try {
            return in_array($column, $this->db->getFieldNames($table), true);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function latestEnrollmentSubquery(): string
    {
        return '(SELECT e1.student_id, e1.grade_level_id, e1.section_id
            FROM enrollment_tbl e1
            INNER JOIN (
                SELECT student_id, MAX(enrollment_id) AS latest_enrollment_id
                FROM enrollment_tbl
                GROUP BY student_id
            ) latest_e ON latest_e.latest_enrollment_id = e1.enrollment_id
        ) latest_enrollment';
    }

    private function resolveStudentSchoolYear(int $studentId): string
    {
        $enrollment = $this->db->table('enrollment_tbl')
            ->select('school_year')
            ->where('student_id', $studentId)
            ->orderBy('enrollment_date', 'DESC')
            ->orderBy('enrollment_id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        $schoolYear = trim((string) ($enrollment['school_year'] ?? ''));

        if ($schoolYear !== '') {
            return $schoolYear;
        }

        $currentYear = (int) date('Y');

        return $currentYear . '-' . ($currentYear + 1);
    }

    private function buildUniqueUsername(string $email): string
    {
        $email = trim(strtolower($email));

        if ($email === '') {
            $email = 'student' . time() . '@acadify.edu.ph';
        }

        if (! $this->usernameExists($email)) {
            return $email;
        }

        $parts = explode('@', $email);
        $local = $parts[0] ?? 'student';
        $domain = $parts[1] ?? 'acadify.edu.ph';
        $counter = 1;

        do {
            $candidate = $local . $counter . '@' . $domain;
            $counter++;
        } while ($this->usernameExists($candidate));

        return $candidate;
    }

    private function usernameExists(string $username): bool
    {
        return $this->db->table('users_tbl')
            ->where('username', trim(strtolower($username)))
            ->countAllResults() > 0;
    }
}
