<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Single source of truth for "where are we in the school year" -- current
 * school year, current term (1/2/3), current phase within that term
 * (Opening/Instructional/EndOfTerm block), and days remaining in that phase.
 *
 * Lives at the root App\Models namespace (like UserModel) rather than under
 * Admin_Models/Teacher_Models/etc. so every role's models/controllers can
 * consume it without a namespace-specific copy -- the exact duplication this
 * model replaces (see resolveCurrentSchoolYear() in DashboardModel,
 * PaymentsBillingModel, and Student_Models/PaymentBillingModel, plus the
 * divergent date-only fallback in Admin_Controller/Enrollment.php).
 */
class AcademicCalendarModel extends Model
{
    private const BLOCK_LABELS = [
        'Opening' => 'Opening Block',
        'Instructional' => 'Instructional Block',
        'EndOfTerm' => 'End-of-Term Block',
    ];

    public function getAllSchoolYears(): array
    {
        return $this->db->table('academic_school_year_tbl')
            ->orderBy('school_year', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getActiveSchoolYear(): ?array
    {
        return $this->db->table('academic_school_year_tbl')
            ->where('status', 'Active')
            ->get()
            ->getRowArray();
    }

    /**
     * Cheap existence check for the "is anything unlocked right now" gate
     * used across Enrollment, Attendance, Grades, and the other academic
     * modules -- avoids computing term/phase/remaining-days when only the
     * yes/no answer is needed.
     */
    public function hasActiveSchoolYear(): bool
    {
        return $this->getActiveSchoolYear() !== null;
    }

    public function getSchoolYearById(int $schoolYearId): ?array
    {
        return $this->db->table('academic_school_year_tbl')
            ->where('school_year_id', $schoolYearId)
            ->get()
            ->getRowArray();
    }

    /**
     * One school year with its 3 terms, each carrying its 3 ordered blocks
     * -- exactly the shape the admin editor renders.
     */
    public function getSchoolYearWithTerms(int $schoolYearId): ?array
    {
        $schoolYear = $this->getSchoolYearById($schoolYearId);
        if (! $schoolYear) {
            return null;
        }

        $terms = $this->db->table('academic_term_tbl')
            ->where('school_year_id', $schoolYearId)
            ->orderBy('term_number', 'ASC')
            ->get()
            ->getResultArray();

        $blockOrder = ['Opening' => 1, 'Instructional' => 2, 'EndOfTerm' => 3];

        foreach ($terms as &$term) {
            $blocks = $this->db->table('academic_block_tbl')
                ->where('term_id', (int) $term['term_id'])
                ->get()
                ->getResultArray();

            usort($blocks, static fn (array $a, array $b) => $blockOrder[$a['block_type']] <=> $blockOrder[$b['block_type']]);

            foreach ($blocks as &$block) {
                $block['block_label'] = self::BLOCK_LABELS[$block['block_type']] ?? $block['block_type'];
            }
            unset($block);

            $term['blocks'] = $blocks;
        }
        unset($term);

        $schoolYear['terms'] = $terms;

        return $schoolYear;
    }

    /**
     * Creates a new school year and auto-generates its 3 terms x 3 blocks
     * (dates left blank for the admin to fill in). New school years start
     * Inactive -- promoting one to Active is a separate, deliberate action.
     */
    public function createSchoolYear(string $schoolYear): int|false
    {
        $schoolYear = trim($schoolYear);
        if (! preg_match('/^\d{4}-\d{4}$/', $schoolYear)) {
            return false;
        }

        try {
            $this->db->table('academic_school_year_tbl')->insert([
                'school_year' => $schoolYear,
                'status' => 'Inactive',
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            $schoolYearId = (int) $this->db->insertID();

            foreach ([1, 2, 3] as $termNumber) {
                $this->db->table('academic_term_tbl')->insert([
                    'school_year_id' => $schoolYearId,
                    'term_number' => $termNumber,
                    'term_name' => 'Term ' . $termNumber,
                ]);
                $termId = (int) $this->db->insertID();

                foreach (array_keys(self::BLOCK_LABELS) as $blockType) {
                    // Opening block defaults to attendance/grading OFF (e.g.
                    // orientation week); Instructional and End-of-Term default
                    // ON. An admin can flip any of these per block afterward.
                    $defaultEnabled = $blockType === 'Opening' ? 0 : 1;

                    $this->db->table('academic_block_tbl')->insert([
                        'term_id' => $termId,
                        'block_type' => $blockType,
                        'start_date' => null,
                        'end_date' => null,
                        'attendance_enabled' => $defaultEnabled,
                        'grading_enabled' => $defaultEnabled,
                    ]);
                }
            }

            return $schoolYearId;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function setActiveSchoolYear(int $schoolYearId): bool
    {
        try {
            $this->db->table('academic_school_year_tbl')->update(['status' => 'Inactive']);
            $this->db->table('academic_school_year_tbl')
                ->where('school_year_id', $schoolYearId)
                ->update(['status' => 'Active']);

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Turns off the master switch -- no school year is Active afterward,
     * which locks Enrollment/Attendance/Grades/etc. Lets an admin test the
     * "no active school year" gate deliberately, or step back if a year
     * was activated by mistake.
     */
    public function deactivateSchoolYear(int $schoolYearId): bool
    {
        try {
            $this->db->table('academic_school_year_tbl')
                ->where('school_year_id', $schoolYearId)
                ->update(['status' => 'Inactive']);

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function updateBlockDates(int $blockId, ?string $startDate, ?string $endDate, bool $attendanceEnabled = false, bool $gradingEnabled = false): bool
    {
        $startDate = $startDate !== '' ? $startDate : null;
        $endDate = $endDate !== '' ? $endDate : null;

        if ($startDate !== null && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            return false;
        }
        if ($endDate !== null && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            return false;
        }
        if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
            return false;
        }

        try {
            $this->db->table('academic_block_tbl')
                ->where('block_id', $blockId)
                ->update([
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'attendance_enabled' => $attendanceEnabled ? 1 : 0,
                    'grading_enabled' => $gradingEnabled ? 1 : 0,
                ]);

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Among the active school year's terms, the one whose blocks span
     * today -- from the Opening block's start to the End-of-Term block's
     * end. Returns null if no school year is active, or today falls
     * outside every term (e.g. summer break between school years).
     */
    public function getCurrentTerm(): ?array
    {
        $schoolYear = $this->getActiveSchoolYear();
        if (! $schoolYear) {
            return null;
        }

        $full = $this->getSchoolYearWithTerms((int) $schoolYear['school_year_id']);
        $today = date('Y-m-d');

        foreach ($full['terms'] ?? [] as $term) {
            $dates = array_filter(array_column($term['blocks'], 'start_date'));
            $endDates = array_filter(array_column($term['blocks'], 'end_date'));

            if (empty($dates) || empty($endDates)) {
                continue;
            }

            $termStart = min($dates);
            $termEnd = max($endDates);

            if ($today >= $termStart && $today <= $termEnd) {
                return $term;
            }
        }

        return null;
    }

    /**
     * Within a term (defaults to the current one), the block whose date
     * range contains today.
     */
    public function getCurrentPhase(?array $term = null): ?array
    {
        $term ??= $this->getCurrentTerm();
        if (! $term) {
            return null;
        }

        $today = date('Y-m-d');

        foreach ($term['blocks'] ?? [] as $block) {
            if ($block['start_date'] === null || $block['end_date'] === null) {
                continue;
            }

            if ($today >= $block['start_date'] && $today <= $block['end_date']) {
                return $block;
            }
        }

        return null;
    }

    /**
     * The next boundary date for each not-yet-finished block in the active
     * school year -- "starts" if the block hasn't begun yet, "ends" if
     * today falls inside it -- merged with any admin-added calendar
     * activities (meetings, holidays, events) on or after today. Already-
     * finished blocks/activities are omitted. Powers the Dashboard's
     * "what's coming up" widget.
     */
    public function getUpcomingMilestones(int $limit = 5): array
    {
        $schoolYear = $this->getActiveSchoolYear();
        if (! $schoolYear) {
            return [];
        }

        $schoolYearId = (int) $schoolYear['school_year_id'];
        $full = $this->getSchoolYearWithTerms($schoolYearId);
        $today = date('Y-m-d');
        $milestones = [];

        foreach ($full['terms'] ?? [] as $term) {
            foreach ($term['blocks'] as $block) {
                if ($block['start_date'] === null || $block['end_date'] === null) {
                    continue;
                }

                if ($today < $block['start_date']) {
                    $milestones[] = [
                        'type' => 'block',
                        'date' => $block['start_date'],
                        'label' => $term['term_name'] . ' — ' . $block['block_label'] . ' starts',
                    ];
                } elseif ($today <= $block['end_date']) {
                    $milestones[] = [
                        'type' => 'block',
                        'date' => $block['end_date'],
                        'label' => $term['term_name'] . ' — ' . $block['block_label'] . ' ends',
                    ];
                }
            }
        }

        foreach ($this->getActivitiesForSchoolYear($schoolYearId) as $activity) {
            if ($activity['activity_date'] < $today) {
                continue;
            }

            $milestones[] = [
                'type' => 'activity',
                'date' => $activity['activity_date'],
                'label' => (string) $activity['title'],
            ];
        }

        usort($milestones, static fn (array $a, array $b) => $a['date'] <=> $b['date']);

        foreach ($milestones as &$milestone) {
            $milestone['days_until'] = max(0, (int) ((strtotime($milestone['date']) - strtotime($today)) / 86400));
        }
        unset($milestone);

        return array_slice($milestones, 0, $limit);
    }

    /**
     * Custom calendar activities (meetings, holidays, events) an admin adds
     * on a specific date for one school year -- distinct from the auto-
     * computed term/block milestones above.
     */
    public function getActivitiesForSchoolYear(int $schoolYearId): array
    {
        return $this->db->table('academic_calendar_activity_tbl')
            ->where('school_year_id', $schoolYearId)
            ->orderBy('activity_date', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function createActivity(int $schoolYearId, string $activityDate, string $title, string $description = ''): bool
    {
        $title = trim($title);
        if ($schoolYearId <= 0 || $title === '' || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $activityDate)) {
            return false;
        }

        try {
            $this->db->table('academic_calendar_activity_tbl')->insert([
                'school_year_id' => $schoolYearId,
                'activity_date' => $activityDate,
                'title' => $title,
                'description' => trim($description) !== '' ? trim($description) : null,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function deleteActivity(int $activityId): bool
    {
        try {
            $this->db->table('academic_calendar_activity_tbl')->where('activity_id', $activityId)->delete();

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function getRemainingDays(?array $phase = null): ?int
    {
        $phase ??= $this->getCurrentPhase();
        if (! $phase || $phase['end_date'] === null) {
            return null;
        }

        $days = (int) ((strtotime($phase['end_date']) - strtotime(date('Y-m-d'))) / 86400);

        return max(0, $days);
    }

    /**
     * The 3-level check a "Take Attendance" entry point should run before
     * allowing anything to be recorded:
     *   1. Is there an Active school year?
     *   2. Does today fall inside a configured term/block?
     *   3. Is attendance_enabled = 1 for that specific block?
     * All three must pass. Returns the first failing level and a
     * ready-to-display reason, or ['allowed' => true] if all pass.
     */
    public function isAttendanceAllowedToday(): array
    {
        return $this->checkPhaseGate('attendance_enabled', 'Attendance');
    }

    /**
     * Same 3-level check as isAttendanceAllowedToday(), but against the
     * grading_enabled flag -- used to gate grade encoding/submission.
     */
    public function isGradingAllowedToday(): array
    {
        return $this->checkPhaseGate('grading_enabled', 'Grading');
    }

    private function checkPhaseGate(string $flagColumn, string $label): array
    {
        if (! $this->hasActiveSchoolYear()) {
            return [
                'allowed' => false,
                'level' => 1,
                'reason' => 'No active school year — ' . strtolower($label) . ' has nowhere to be recorded.',
            ];
        }

        $term = $this->getCurrentTerm();
        if ($term === null) {
            return [
                'allowed' => false,
                'level' => 2,
                'reason' => $label . ' is unavailable because no academic term is currently active.',
            ];
        }

        $phase = $this->getCurrentPhase($term);
        if ($phase === null) {
            return [
                'allowed' => false,
                'level' => 2,
                'reason' => $label . ' is unavailable because today falls outside every configured block for ' . $term['term_name'] . '.',
            ];
        }

        if ((int) ($phase[$flagColumn] ?? 0) !== 1) {
            $phaseLabel = self::BLOCK_LABELS[$phase['block_type']] ?? $phase['block_type'];

            return [
                'allowed' => false,
                'level' => 3,
                'reason' => $label . ' is not enabled during the ' . $phaseLabel . '. An administrator can enable it in the Academic Calendar.',
            ];
        }

        return ['allowed' => true, 'level' => 0, 'reason' => ''];
    }

    /**
     * Everything a consumer (sidebar chip, dashboard widget, attendance
     * banner, etc.) needs in one call, with a safe "not configured yet"
     * shape so nothing has to null-check five different methods.
     */
    public function getContext(): array
    {
        $schoolYear = $this->getActiveSchoolYear();

        if (! $schoolYear) {
            return [
                'has_active_school_year' => false,
                'school_year' => null,
                'term_number' => null,
                'term_name' => null,
                'phase' => null,
                'phase_label' => null,
                'remaining_days' => null,
                'attendance_enabled' => false,
                'grading_enabled' => false,
                'status_message' => 'No active school year configured yet.',
            ];
        }

        $term = $this->getCurrentTerm();
        $phase = $this->getCurrentPhase($term);
        $remainingDays = $this->getRemainingDays($phase);

        $statusMessage = match (true) {
            $term === null => 'Active school year is ' . $schoolYear['school_year'] . ', but today falls outside every configured term.',
            $phase === null => $term['term_name'] . ' is active, but today falls outside every configured block.',
            default => $term['term_name'] . ' — ' . (self::BLOCK_LABELS[$phase['block_type']] ?? $phase['block_type']) . ', ' . $remainingDays . ' day(s) remaining.',
        };

        return [
            'has_active_school_year' => true,
            'school_year' => (string) $schoolYear['school_year'],
            'term_number' => $term['term_number'] ?? null,
            'term_name' => $term['term_name'] ?? null,
            'phase' => $phase['block_type'] ?? null,
            'phase_label' => $phase !== null ? (self::BLOCK_LABELS[$phase['block_type']] ?? $phase['block_type']) : null,
            'remaining_days' => $remainingDays,
            'attendance_enabled' => $phase !== null && (int) ($phase['attendance_enabled'] ?? 0) === 1,
            'grading_enabled' => $phase !== null && (int) ($phase['grading_enabled'] ?? 0) === 1,
            'status_message' => $statusMessage,
        ];
    }
}
