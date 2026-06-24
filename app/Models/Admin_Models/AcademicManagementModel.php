<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class AcademicManagementModel extends Model
{
    protected $DBGroup = 'default';
    private array $tableColumnsCache = [];

    public function getGradeLevels(): array
    {
        return $this->db->table('grade_level_tbl')
            ->select('grade_level_id, grade_name')
            ->orderBy('grade_name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function createGradeLevel(string $gradeName): bool
    {
        return (bool) $this->db->table('grade_level_tbl')->insert([
            'grade_name' => $gradeName,
        ]);
    }

    public function updateGradeLevel(int $gradeLevelId, string $gradeName): bool
    {
        return (bool) $this->db->table('grade_level_tbl')
            ->where('grade_level_id', $gradeLevelId)
            ->update(['grade_name' => $gradeName]);
    }

    public function deleteGradeLevel(int $gradeLevelId): bool
    {
        return (bool) $this->db->table('grade_level_tbl')
            ->where('grade_level_id', $gradeLevelId)
            ->delete();
    }

    public function getSections(?int $gradeLevelId = null): array
    {
        $selectFields = ['s.section_id', 's.section_name', 's.grade_level_id', 'g.grade_name'];
        if ($this->hasColumn('section_tbl', 'adviser')) {
            $selectFields[] = 's.adviser';
        }
        if ($this->hasColumn('section_tbl', 'capacity')) {
            $selectFields[] = 's.capacity';
        }

        $builder = $this->db->table('section_tbl s')
            ->select(implode(', ', $selectFields))
            ->join('grade_level_tbl g', 'g.grade_level_id = s.grade_level_id', 'left')
            ->orderBy('g.grade_name', 'ASC')
            ->orderBy('s.section_name', 'ASC');

        if ($gradeLevelId !== null && $gradeLevelId > 0) {
            $builder->where('s.grade_level_id', $gradeLevelId);
        }

        return $builder->get()->getResultArray();
    }

    public function createSection(string $sectionName, int $gradeLevelId, ?string $adviser = null, ?int $capacity = null): bool
    {
        $payload = [
            'section_name' => $sectionName,
            'grade_level_id' => $gradeLevelId,
        ];

        if ($this->hasColumn('section_tbl', 'adviser')) {
            $payload['adviser'] = $adviser;
        }

        if ($this->hasColumn('section_tbl', 'capacity')) {
            $payload['capacity'] = $capacity;
        }

        return (bool) $this->db->table('section_tbl')->insert($payload);
    }

    public function updateSection(int $sectionId, string $sectionName, int $gradeLevelId, ?string $adviser = null, ?int $capacity = null): bool
    {
        $payload = [
            'section_name' => $sectionName,
            'grade_level_id' => $gradeLevelId,
        ];

        if ($this->hasColumn('section_tbl', 'adviser')) {
            $payload['adviser'] = $adviser;
        }

        if ($this->hasColumn('section_tbl', 'capacity')) {
            $payload['capacity'] = $capacity;
        }

        return (bool) $this->db->table('section_tbl')
            ->where('section_id', $sectionId)
            ->update($payload);
    }

    public function deleteSection(int $sectionId): bool
    {
        return (bool) $this->db->table('section_tbl')
            ->where('section_id', $sectionId)
            ->delete();
    }

    public function getSubjects(?int $gradeLevelId = null): array
    {
        $selectFields = ['sub.subject_id', 'sub.subject_name', 'sub.grade_level_id', 'g.grade_name'];
        if ($this->hasColumn('subjects_tbl', 'subject_code')) {
            $selectFields[] = 'sub.subject_code';
        }
        if ($this->hasColumn('subjects_tbl', 'subject_type')) {
            $selectFields[] = 'sub.subject_type';
        }

        $builder = $this->db->table('subjects_tbl sub')
            ->select(implode(', ', $selectFields))
            ->join('grade_level_tbl g', 'g.grade_level_id = sub.grade_level_id', 'left')
            ->orderBy('g.grade_name', 'ASC')
            ->orderBy('sub.subject_name', 'ASC');

        if ($gradeLevelId !== null && $gradeLevelId > 0) {
            $builder->where('sub.grade_level_id', $gradeLevelId);
        }

        return $builder->get()->getResultArray();
    }

    public function createSubject(string $subjectName, int $gradeLevelId, ?string $subjectCode = null, ?string $subjectType = 'Core'): bool
    {
        $payload = [
            'subject_name' => $subjectName,
            'grade_level_id' => $gradeLevelId,
        ];

        if ($this->hasColumn('subjects_tbl', 'subject_code')) {
            $payload['subject_code'] = $subjectCode;
        }

        if ($this->hasColumn('subjects_tbl', 'subject_type')) {
            $payload['subject_type'] = $subjectType;
        }

        return (bool) $this->db->table('subjects_tbl')->insert($payload);
    }

    public function updateSubject(int $subjectId, string $subjectName, int $gradeLevelId, ?string $subjectCode = null, ?string $subjectType = 'Core'): bool
    {
        $payload = [
            'subject_name' => $subjectName,
            'grade_level_id' => $gradeLevelId,
        ];

        if ($this->hasColumn('subjects_tbl', 'subject_code')) {
            $payload['subject_code'] = $subjectCode;
        }

        if ($this->hasColumn('subjects_tbl', 'subject_type')) {
            $payload['subject_type'] = $subjectType;
        }

        return (bool) $this->db->table('subjects_tbl')
            ->where('subject_id', $subjectId)
            ->update($payload);
    }

    private function hasColumn(string $table, string $column): bool
    {
        if (! isset($this->tableColumnsCache[$table])) {
            $this->tableColumnsCache[$table] = [];
            $rows = $this->db->query('SHOW COLUMNS FROM `' . $table . '`')->getResultArray();
            foreach ($rows as $row) {
                if (isset($row['Field'])) {
                    $this->tableColumnsCache[$table][] = (string) $row['Field'];
                }
            }
        }

        return in_array($column, $this->tableColumnsCache[$table], true);
    }

    public function deleteSubject(int $subjectId): bool
    {
        return (bool) $this->db->table('subjects_tbl')
            ->where('subject_id', $subjectId)
            ->delete();
    }

    public function getTeacherOptions(): array
    {
        return $this->db->table('teachers_tbl t')
            ->select('t.teacher_id, t.first_name, t.last_name')
            ->where('t.status', 'Active')
            ->orderBy('t.last_name', 'ASC')
            ->orderBy('t.first_name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getRooms(): array
    {
        if (! $this->db->tableExists('rooms_tbl')) {
            return [];
        }

        $selectFields = ['room_id', 'room_name'];
        if ($this->hasColumn('rooms_tbl', 'capacity')) {
            $selectFields[] = 'capacity';
        }

        return $this->db->table('rooms_tbl')
            ->select(implode(', ', $selectFields))
            ->orderBy('room_name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getSchedules(): array
    {
        if (! $this->db->tableExists('schedule_tbl')) {
            return [];
        }

        $selectFields = [
            'sch.schedule_id',
            'sch.teacher_id',
            'sch.subject_id',
            'sch.grade_level_id',
            'sch.section_id',
            't.first_name',
            't.last_name',
            'sub.subject_name',
            's.section_name',
            'g.grade_name',
        ];

        if ($this->hasColumn('schedule_tbl', 'room_id')) {
            $selectFields[] = 'sch.room_id';
        } else {
            $selectFields[] = 'NULL AS room_id';
        }

        if ($this->hasColumn('schedule_tbl', 'room_id') && $this->db->tableExists('rooms_tbl')) {
            $selectFields[] = 'r.room_name';
        }

        $optionalScheduleColumns = [
            'day_pattern' => "'' AS day_pattern",
            'start_time' => 'NULL AS start_time',
            'end_time' => 'NULL AS end_time',
            'room' => "'' AS room",
            'status' => "'Active' AS status",
        ];

        foreach ($optionalScheduleColumns as $column => $fallback) {
            if ($this->hasColumn('schedule_tbl', $column)) {
                $selectFields[] = 'sch.' . $column;
            } else {
                $selectFields[] = $fallback;
            }
        }

        $builder = $this->db->table('schedule_tbl sch')
            ->select(implode(', ', $selectFields), false)
            ->join('teachers_tbl t', 't.teacher_id = sch.teacher_id', 'left')
            ->join('subjects_tbl sub', 'sub.subject_id = sch.subject_id', 'left')
            ->join('section_tbl s', 's.section_id = sch.section_id', 'left')
            ->join('grade_level_tbl g', 'g.grade_level_id = sch.grade_level_id', 'left')
            ->orderBy('g.grade_name', 'ASC')
            ->orderBy('s.section_name', 'ASC');

        if ($this->hasColumn('schedule_tbl', 'room_id') && $this->db->tableExists('rooms_tbl')) {
            $builder->join('rooms_tbl r', 'r.room_id = sch.room_id', 'left');
        }

        if ($this->hasColumn('schedule_tbl', 'day_pattern')) {
            $builder->orderBy('sch.day_pattern', 'ASC');
        }

        if ($this->hasColumn('schedule_tbl', 'start_time')) {
            $builder->orderBy('sch.start_time', 'ASC');
        }

        return $builder->get()->getResultArray();
    }

    private function hasScheduleOverlap(string $column, int $value, string $dayPattern, string $startTime, string $endTime, ?int $ignoreScheduleId = null): bool
    {
        if ($value <= 0) {
            return false;
        }

        if (! $this->db->tableExists('schedule_tbl')) {
            return false;
        }

        if (! $this->hasColumn('schedule_tbl', $column)) {
            return false;
        }

        if (! $this->hasColumn('schedule_tbl', 'day_pattern') || ! $this->hasColumn('schedule_tbl', 'start_time') || ! $this->hasColumn('schedule_tbl', 'end_time')) {
            return false;
        }

        $builder = $this->db->table('schedule_tbl')
            ->where($column, $value)
            ->where('day_pattern', $dayPattern)
            ->where('start_time <', $endTime)
            ->where('end_time >', $startTime);

        if ($ignoreScheduleId !== null && $ignoreScheduleId > 0) {
            $builder->where('schedule_id !=', $ignoreScheduleId);
        }

        return $builder->countAllResults() > 0;
    }

    public function getScheduleConflicts(
        int $teacherId,
        int $sectionId,
        ?int $roomId,
        string $dayPattern,
        string $startTime,
        string $endTime,
        ?int $ignoreScheduleId = null
    ): array {
        if (! $this->db->tableExists('schedule_tbl')) {
            return [];
        }

        if (! $this->hasColumn('schedule_tbl', 'day_pattern') || ! $this->hasColumn('schedule_tbl', 'start_time') || ! $this->hasColumn('schedule_tbl', 'end_time')) {
            return [];
        }

        $conflicts = [];

        if ($this->hasScheduleOverlap('section_id', $sectionId, $dayPattern, $startTime, $endTime, $ignoreScheduleId)) {
            $conflicts[] = 'section';
        }

        if ($this->hasScheduleOverlap('teacher_id', $teacherId, $dayPattern, $startTime, $endTime, $ignoreScheduleId)) {
            $conflicts[] = 'teacher';
        }

        if ($roomId !== null && $roomId > 0) {
            if ($this->hasScheduleOverlap('room_id', $roomId, $dayPattern, $startTime, $endTime, $ignoreScheduleId)) {
                $conflicts[] = 'room';
            }
        }

        return $conflicts;
    }

    public function hasScheduleConflict(int $sectionId, string $dayPattern, string $startTime, string $endTime, ?int $ignoreScheduleId = null): bool
    {
        return $this->hasScheduleOverlap('section_id', $sectionId, $dayPattern, $startTime, $endTime, $ignoreScheduleId);
    }

    public function createSchedule(array $payload): bool
    {
        if (! $this->db->tableExists('schedule_tbl')) {
            return false;
        }

        $filteredPayload = $this->filterSchedulePayload($payload);
        return (bool) $this->db->table('schedule_tbl')->insert($filteredPayload);
    }

    public function updateSchedule(int $scheduleId, array $payload): bool
    {
        if (! $this->db->tableExists('schedule_tbl')) {
            return false;
        }

        $filteredPayload = $this->filterSchedulePayload($payload);
        return (bool) $this->db->table('schedule_tbl')
            ->where('schedule_id', $scheduleId)
            ->update($filteredPayload);
    }

    public function deleteSchedule(int $scheduleId): bool
    {
        if (! $this->db->tableExists('schedule_tbl')) {
            return false;
        }

        return (bool) $this->db->table('schedule_tbl')
            ->where('schedule_id', $scheduleId)
            ->delete();
    }

    private function filterSchedulePayload(array $payload): array
    {
        $filtered = [
            'teacher_id' => $payload['teacher_id'],
            'subject_id' => $payload['subject_id'],
            'grade_level_id' => $payload['grade_level_id'],
            'section_id' => $payload['section_id'],
        ];

        $optionalColumns = ['day_pattern', 'start_time', 'end_time', 'status'];
        foreach ($optionalColumns as $column) {
            if ($this->hasColumn('schedule_tbl', $column) && array_key_exists($column, $payload)) {
                $filtered[$column] = $payload[$column];
            }
        }

        if ($this->hasColumn('schedule_tbl', 'room_id') && array_key_exists('room_id', $payload)) {
            $filtered['room_id'] = $payload['room_id'];
        }

        if ($this->hasColumn('schedule_tbl', 'room') && array_key_exists('room', $payload)) {
            $filtered['room'] = $payload['room'];
        }

        return $filtered;
    }

    /**
     * Get grade levels organized with their subjects and sections
     * Used for the new tab-based view in Academic Management
     */
    public function getGradeLevelsWithSubjectsAndSections(): array
    {
        $gradeLevels = $this->getGradeLevels();

        usort($gradeLevels, static function (array $left, array $right): int {
            $leftName = (string) ($left['grade_name'] ?? '');
            $rightName = (string) ($right['grade_name'] ?? '');

            preg_match('/(\d+)/', $leftName, $leftMatch);
            preg_match('/(\d+)/', $rightName, $rightMatch);

            $leftNumber = isset($leftMatch[1]) ? (int) $leftMatch[1] : PHP_INT_MAX;
            $rightNumber = isset($rightMatch[1]) ? (int) $rightMatch[1] : PHP_INT_MAX;

            if ($leftNumber !== $rightNumber) {
                return $leftNumber <=> $rightNumber;
            }

            return strcasecmp($leftName, $rightName);
        });

        $result = [];

        foreach ($gradeLevels as $gradeLevel) {
            $gradeLevelId = (int) ($gradeLevel['grade_level_id'] ?? 0);
            $gradeName = (string) ($gradeLevel['grade_name'] ?? '');

            $result[] = [
                'grade_level_id' => $gradeLevelId,
                'grade_name' => $gradeName,
                'subjects' => $this->getSubjects($gradeLevelId),
                'sections' => $this->getSections($gradeLevelId),
            ];
        }

        return $result;
    }
}
