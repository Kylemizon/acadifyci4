<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class TeacherManagementModel extends Model
{
    protected $table = 'teachers_tbl';
    protected $primaryKey = 'teacher_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id',
        'first_name',
        'last_name',
        'contact_number',
        'email',
        'status',
    ];
    protected $DBGroup = 'default';
    private array $tableColumnCache = [];

    public function getGradeSubmissions(): array
    {
        if (! $this->db->tableExists('teacher_grade_submission_tbl')) {
            return [];
        }

        return $this->db->table('teacher_grade_submission_tbl gs')
            ->select('gs.submission_id, gs.teacher_id, gs.schedule_id, gs.quarter, gs.status, gs.updated_at, t.first_name, t.last_name, sub.subject_name, sec.section_name, g.grade_name')
            ->join('teachers_tbl t', 't.teacher_id = gs.teacher_id', 'left')
            ->join('schedule_tbl sch', 'sch.schedule_id = gs.schedule_id', 'left')
            ->join('subjects_tbl sub', 'sub.subject_id = sch.subject_id', 'left')
            ->join('section_tbl sec', 'sec.section_id = sch.section_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left')
            ->orderBy('gs.updated_at', 'DESC')
            ->orderBy('gs.submission_id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function setGradeSubmissionStatus(int $submissionId, string $status): bool
    {
        if ($submissionId <= 0 || ! in_array($status, ['Draft', 'Submitted', 'Locked'], true)) {
            return false;
        }

        if (! $this->db->tableExists('teacher_grade_submission_tbl')) {
            return false;
        }

        return (bool) $this->db->table('teacher_grade_submission_tbl')
            ->where('submission_id', $submissionId)
            ->update([
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
    }

    public function getTeacherDependencyCountsMap(): array
    {
        $scheduleRows = $this->db->table('schedule_tbl')
            ->select('teacher_id, COUNT(*) AS total_count')
            ->groupBy('teacher_id')
            ->get()
            ->getResultArray();

        $assignmentRows = [];

        if ($this->db->tableExists('assign_teachers_tbl')) {
            $assignmentRows = $this->db->table('assign_teachers_tbl')
                ->select('teacher_id, COUNT(*) AS total_count')
                ->groupBy('teacher_id')
                ->get()
                ->getResultArray();
        }

        $map = [];

        foreach ($scheduleRows as $row) {
            $teacherId = (int) ($row['teacher_id'] ?? 0);
            if ($teacherId <= 0) {
                continue;
            }

            if (! isset($map[$teacherId])) {
                $map[$teacherId] = ['schedules' => 0, 'assignments' => 0, 'total' => 0];
            }
            $map[$teacherId]['schedules'] = (int) ($row['total_count'] ?? 0);
        }

        foreach ($assignmentRows as $row) {
            $teacherId = (int) ($row['teacher_id'] ?? 0);
            if ($teacherId <= 0) {
                continue;
            }

            if (! isset($map[$teacherId])) {
                $map[$teacherId] = ['schedules' => 0, 'assignments' => 0, 'total' => 0];
            }
            $map[$teacherId]['assignments'] = (int) ($row['total_count'] ?? 0);
        }

        foreach ($map as $teacherId => $counts) {
            $map[$teacherId]['total'] = (int) ($counts['schedules'] + $counts['assignments']);
        }

        return $map;
    }

    public function getTeacherDependencyCountFor(int $teacherId): array
    {
        $map = $this->getTeacherDependencyCountsMap();
        return $map[$teacherId] ?? ['schedules' => 0, 'assignments' => 0, 'total' => 0];
    }

    public function usernameExists(string $username, ?int $excludeUserId = null): bool
    {
        $builder = $this->db->table('users_tbl')->where('username', $username);
        if ($excludeUserId !== null && $excludeUserId > 0) {
            $builder->where('user_id !=', $excludeUserId);
        }

        return $builder->countAllResults() > 0;
    }

    public function getTeachers(): array
    {
        return $this->db->table('teachers_tbl t')
            ->select('t.teacher_id, t.user_id, t.first_name, t.last_name, t.contact_number, t.email, t.status, u.username')
            ->join('users_tbl u', 'u.user_id = t.user_id', 'left')
            ->orderBy('t.last_name', 'ASC')
            ->orderBy('t.first_name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function createTeacher(array $payload): bool
    {
        $this->db->transStart();

        $this->db->table('users_tbl')->insert([
            'username' => $payload['username'],
            'password' => password_hash((string) $payload['password'], PASSWORD_DEFAULT),
            'role' => 'Teacher',
            'status' => $payload['status'],
        ]);

        $userId = (int) $this->db->insertID();
        if ($userId <= 0) {
            $this->db->transRollback();
            return false;
        }

        $this->db->table('teachers_tbl')->insert([
            'user_id' => $userId,
            'first_name' => $payload['first_name'],
            'last_name' => $payload['last_name'],
            'contact_number' => $payload['contact_number'],
            'email' => $payload['email'],
            'status' => $payload['status'],
        ]);

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    public function updateTeacher(int $teacherId, array $payload): bool
    {
        $teacherRow = $this->db->table('teachers_tbl')
            ->select('teacher_id, user_id')
            ->where('teacher_id', $teacherId)
            ->get()
            ->getRowArray();

        if (empty($teacherRow)) {
            return false;
        }

        $userId = (int) ($teacherRow['user_id'] ?? 0);
        if ($userId <= 0) {
            return false;
        }

        $this->db->transStart();

        $userUpdate = [
            'username' => $payload['username'],
            'status' => $payload['status'],
        ];
        if (! empty($payload['password'])) {
            $userUpdate['password'] = password_hash((string) $payload['password'], PASSWORD_DEFAULT);
        }

        $this->db->table('users_tbl')
            ->where('user_id', $userId)
            ->update($userUpdate);

        $this->db->table('teachers_tbl')
            ->where('teacher_id', $teacherId)
            ->update([
                'first_name' => $payload['first_name'],
                'last_name' => $payload['last_name'],
                'contact_number' => $payload['contact_number'],
                'email' => $payload['email'],
                'status' => $payload['status'],
            ]);

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    public function deactivateTeacher(int $teacherId): bool
    {
        $teacherRow = $this->db->table('teachers_tbl')
            ->select('teacher_id, user_id')
            ->where('teacher_id', $teacherId)
            ->get()
            ->getRowArray();

        if (empty($teacherRow)) {
            return false;
        }

        $userId = (int) ($teacherRow['user_id'] ?? 0);

        $this->db->transStart();

        if ($userId > 0) {
            $this->db->table('users_tbl')
                ->where('user_id', $userId)
                ->update(['status' => 'Inactive']);
        }

        $this->db->table('teachers_tbl')
            ->where('teacher_id', $teacherId)
            ->update(['status' => 'Inactive']);

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    public function hardDeleteTeacher(int $teacherId): bool
    {
        $teacherRow = $this->db->table('teachers_tbl')
            ->select('teacher_id, user_id')
            ->where('teacher_id', $teacherId)
            ->get()
            ->getRowArray();

        if (empty($teacherRow)) {
            return false;
        }

        $userId = (int) ($teacherRow['user_id'] ?? 0);
        $dependency = $this->getTeacherDependencyCountFor($teacherId);
        if ((int) ($dependency['total'] ?? 0) > 0) {
            return false;
        }

        $this->db->transStart();

        $this->db->table('teachers_tbl')
            ->where('teacher_id', $teacherId)
            ->delete();

        if ($userId > 0) {
            $this->db->table('users_tbl')
                ->where('user_id', $userId)
                ->where('role', 'Teacher')
                ->delete();
        }

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    public function getTeacherSchedules(): array
    {
        if (! $this->db->tableExists('schedule_tbl')) {
            return [];
        }

        $selectParts = [
            'sch.schedule_id',
            'sch.teacher_id',
            't.first_name',
            't.last_name',
            'sub.subject_name',
            'sec.section_name',
            'g.grade_name',
        ];

        $optionalScheduleColumns = [
            'day_pattern' => "'' AS day_pattern",
            'start_time' => "NULL AS start_time",
            'end_time' => "NULL AS end_time",
            'room' => "'' AS room",
            'status' => "'Active' AS status",
        ];

        foreach ($optionalScheduleColumns as $column => $fallback) {
            if ($this->hasColumn('schedule_tbl', $column)) {
                $selectParts[] = 'sch.' . $column;
            } else {
                $selectParts[] = $fallback;
            }
        }

        $builder = $this->db->table('schedule_tbl sch')
            ->select(implode(', ', $selectParts), false)
            ->join('teachers_tbl t', 't.teacher_id = sch.teacher_id', 'left')
            ->join('subjects_tbl sub', 'sub.subject_id = sch.subject_id', 'left')
            ->join('section_tbl sec', 'sec.section_id = sch.section_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = sec.grade_level_id', 'left')
            ->orderBy('t.last_name', 'ASC')
            ->orderBy('t.first_name', 'ASC');

        if ($this->hasColumn('schedule_tbl', 'day_pattern')) {
            $builder->orderBy('sch.day_pattern', 'ASC');
        }

        if ($this->hasColumn('schedule_tbl', 'start_time')) {
            $builder->orderBy('sch.start_time', 'ASC');
        }

        return $builder->get()->getResultArray();
    }

    private function hasColumn(string $table, string $column): bool
    {
        if (! isset($this->tableColumnCache[$table])) {
            try {
                $this->tableColumnCache[$table] = $this->db->getFieldNames($table);
            } catch (\Throwable $e) {
                $this->tableColumnCache[$table] = [];
            }
        }

        return in_array($column, $this->tableColumnCache[$table], true);
    }
}
