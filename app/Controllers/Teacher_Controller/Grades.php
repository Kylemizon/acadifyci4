<?php

namespace App\Controllers\Teacher_Controller;

use App\Controllers\BaseController;
use App\Models\AcademicCalendarModel;
use App\Models\Teacher_Models\GradesModel;

class Grades extends BaseController
{
    public function index()
    {
        $model = new GradesModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        if ($lock = $this->lockIfNoActiveSchoolYear($teacher)) {
            return $lock;
        }

        $path = trim((string) parse_url(current_url(), PHP_URL_PATH), '/');
        $path = preg_replace('#^index\.php/#', '', $path) ?? $path;
        $gradeTabParam = (string) ($this->request->getGet('grade_tab') ?? '');
        $resolvedGradeTab = $gradeTabParam;
        if ($resolvedGradeTab === '') {
            $resolvedGradeTab = match (true) {
                preg_match('#^teacher/grades/gradebook(?:/index)?$#', $path) === 1 => 'gradebook',
                preg_match('#^teacher/grades/summary$#', $path) === 1 => 'summary',
                preg_match('#^teacher/grades/submission$#', $path) === 1 => 'submission',
                preg_match('#^teacher/grades/report-cards$#', $path) === 1 => 'cards',
                default => 'encode',
            };
        }

        if ($resolvedGradeTab === 'summary') {
            return $this->summary();
        }

        if ($resolvedGradeTab === 'submission') {
            return $this->submission();
        }

        $context = $this->resolveGradesContextFromRequest();
        $data = $model->getPageData((int) $teacher['teacher_id'], [
            'schedule_id' => $context['schedule_id'],
            'assign_id' => $context['assign_id'],
            'quarter' => $context['quarter'],
            'grade_tab' => $resolvedGradeTab,
            'grade_level_id' => (int) ($this->request->getGet('grade_level_id') ?? 0),
            'subject_id' => (int) ($this->request->getGet('subject_id') ?? 0),
            'search' => trim((string) ($this->request->getGet('search') ?? '')),
            'status' => (string) ($this->request->getGet('status') ?? 'all'),
            'sort' => (string) ($this->request->getGet('sort') ?? 'highest'),
        ]);
        $this->rememberGradesContext($data);

        $data['teacher'] = $teacher;
        $data['activeMenu'] = 'grades';

        $gradeTab = (string) ($data['grade_tab'] ?? 'encode');
        $view = match ($gradeTab) {
            'gradebook' => 'Teacher/Grades/Gradebook/index',
            'summary' => 'Teacher/Grades/GradeSummary/index',
            'submission' => 'Teacher/Grades/GradeSubmission/index',
            'cards' => 'Teacher/Grades/ReportCards/index',
            default => 'Teacher/Grades/EncodeGrades/index',
        };

        return $this->renderPage($teacher, $data, $view);
    }

    public function gradebook()
    {
        $model = new GradesModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        if ($lock = $this->lockIfNoActiveSchoolYear($teacher)) {
            return $lock;
        }

        $context = $this->resolveGradesContextFromRequest();
        $data = $model->getPageData((int) $teacher['teacher_id'], [
            'schedule_id' => $context['schedule_id'],
            'assign_id' => $context['assign_id'],
            'quarter' => $context['quarter'],
            'grade_tab' => 'gradebook',
            'grade_level_id' => (int) ($this->request->getGet('grade_level_id') ?? 0),
            'subject_id' => (int) ($this->request->getGet('subject_id') ?? 0),
            'search' => trim((string) ($this->request->getGet('search') ?? '')),
            'status' => (string) ($this->request->getGet('status') ?? 'all'),
            'sort' => (string) ($this->request->getGet('sort') ?? 'highest'),
        ]);
        $this->rememberGradesContext($data);

        $data['teacher'] = $teacher;
        $data['activeMenu'] = 'grades';

        return $this->renderPage($teacher, $data, 'Teacher/Grades/Gradebook/index');
    }

    public function summary()
    {
        $model = new GradesModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        if ($lock = $this->lockIfNoActiveSchoolYear($teacher)) {
            return $lock;
        }

        $context = $this->resolveGradesContextFromRequest();
        $data = $model->getPageData((int) $teacher['teacher_id'], [
            'schedule_id' => $context['schedule_id'],
            'assign_id' => $context['assign_id'],
            'quarter' => $context['quarter'],
            'grade_tab' => 'summary',
            'grade_level_id' => (int) ($this->request->getGet('grade_level_id') ?? 0),
            'subject_id' => (int) ($this->request->getGet('subject_id') ?? 0),
            'search' => trim((string) ($this->request->getGet('search') ?? '')),
            'status' => (string) ($this->request->getGet('status') ?? 'all'),
            'sort' => (string) ($this->request->getGet('sort') ?? 'highest'),
        ]);
        $this->rememberGradesContext($data);

        $data['teacher'] = $teacher;
        $data['activeMenu'] = 'grades';
        $summaryData = $this->prepareGradeSummaryData($data);
        $data = array_merge($data, $summaryData);

        if ((string) $this->request->getGet('export') === 'csv') {
            return $this->csvResponse($this->buildSummaryFileName($data), $summaryData['summaryCsvRows']);
        }

        return $this->renderPage($teacher, $data, 'Teacher/Grades/GradeSummary/index');
    }

    public function submission()
    {
        $model = new GradesModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        if ($lock = $this->lockIfNoActiveSchoolYear($teacher)) {
            return $lock;
        }

        $context = $this->resolveGradesContextFromRequest();
        $data = $model->getPageData((int) $teacher['teacher_id'], [
            'schedule_id' => $context['schedule_id'],
            'assign_id' => $context['assign_id'],
            'quarter' => $context['quarter'],
            'grade_tab' => 'submission',
            'grade_level_id' => (int) ($this->request->getGet('grade_level_id') ?? 0),
            'subject_id' => (int) ($this->request->getGet('subject_id') ?? 0),
            'search' => trim((string) ($this->request->getGet('search') ?? '')),
            'status' => (string) ($this->request->getGet('status') ?? 'all'),
            'sort' => (string) ($this->request->getGet('sort') ?? 'highest'),
        ]);
        $this->rememberGradesContext($data);

        $contextId = (int) ($data['selectedScheduleId'] ?? 0) > 0
            ? (int) ($data['selectedScheduleId'] ?? 0)
            : (int) ($data['selectedAssignId'] ?? 0);
        $submissionMeta = $contextId > 0
            ? $model->getGradeSubmissionMeta((int) $teacher['teacher_id'], $contextId, (string) ($data['selectedQuarter'] ?? 'Q1'))
            : [
                'status' => 'Draft',
                'updated_at' => null,
                'reason' => '',
            ];

        $submissionHistory = $contextId > 0
            ? $model->getGradeSubmissionHistory((int) $teacher['teacher_id'], $contextId, (string) ($data['selectedQuarter'] ?? 'Q1'))
            : [];

        $submissionData = $this->prepareSubmissionData($data, $submissionMeta, (string) ($teacher['username'] ?? 'Teacher'), $submissionHistory);
        $data = array_merge($data, $submissionData);
        $data['teacher'] = $teacher;
        $data['activeMenu'] = 'grades';

        return $this->renderPage($teacher, $data, 'Teacher/Grades/GradeSubmission/index');
    }

    public function saveGrades()
    {
        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $assignId = (int) ($this->request->getPost('assign_id') ?? 0);
        $quarter = (string) ($this->request->getPost('quarter') ?? 'Q1');
        $redirectTab = (string) ($this->request->getPost('redirect_tab') ?? 'encode');
        $grades = (array) ($this->request->getPost('grades') ?? []);

        $model = new GradesModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || ($scheduleId <= 0 && $assignId <= 0)) {
            return redirect()->to(site_url('teacher/grades'))->with('error', 'Invalid grade request.');
        }

        $gate = (new AcademicCalendarModel())->isGradingAllowedToday();
        if (! $gate['allowed']) {
            return redirect()->to(site_url('teacher/grades'))->with('error', $gate['reason']);
        }

        if (! in_array($redirectTab, ['encode', 'gradebook', 'summary', 'submission', 'cards'], true)) {
            $redirectTab = 'encode';
        }

        $targetParams = [
            'quarter' => $quarter,
            'grade_tab' => $redirectTab,
        ];
        if ($scheduleId > 0) {
            $targetParams['schedule_id'] = $scheduleId;
        } elseif ($assignId > 0) {
            $targetParams['assign_id'] = $assignId;
        }
        $targetUrl = site_url('teacher/grades') . '?' . http_build_query($targetParams);

        $saved = $model->saveGrades((int) $teacher['teacher_id'], $scheduleId, $quarter, $grades, $assignId);

        if (! $saved) {
            return redirect()->to($targetUrl)->with('error', 'Unable to save grades. Grades may be locked.');
        }

        $saveSummary = $model->getLastSaveSummary();
        $inserted = (int) ($saveSummary['inserted'] ?? 0);
        $updated = (int) ($saveSummary['updated'] ?? 0);
        $skipped = (int) ($saveSummary['skipped'] ?? 0);

        $successMessage = 'Grades saved successfully.'
            . ' Inserted: ' . $inserted
            . ', Updated: ' . $updated;
        if ($skipped > 0) {
            $successMessage .= ', Skipped: ' . $skipped;
        }

        return redirect()->to($targetUrl)->with('success', $successMessage);
    }

    public function submitGrades()
    {
        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $assignId = (int) ($this->request->getPost('assign_id') ?? 0);
        $quarter = (string) ($this->request->getPost('quarter') ?? 'Q1');

        $model = new GradesModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || ($scheduleId <= 0 && $assignId <= 0)) {
            return redirect()->to(site_url('teacher/grades'))->with('error', 'Invalid grade request.');
        }

        $gate = (new AcademicCalendarModel())->isGradingAllowedToday();
        if (! $gate['allowed']) {
            return redirect()->to(site_url('teacher/grades'))->with('error', $gate['reason']);
        }

        $data = $model->getPageData((int) $teacher['teacher_id'], [
            'schedule_id' => $scheduleId,
            'assign_id' => $assignId,
            'quarter' => $quarter,
            'grade_tab' => 'submission',
        ]);
        $snapshot = $this->buildSubmissionSnapshot($data);
        if ((int) ($snapshot['missing_grades'] ?? 0) > 0) {
            return redirect()->to(site_url('teacher/grades/submission?' . ($scheduleId > 0 ? 'schedule_id=' . $scheduleId : 'assign_id=' . $assignId) . '&quarter=' . urlencode($quarter)))
                ->with('error', 'You still have students without grades. Complete all entries before submission.');
        }

        $contextId = $scheduleId > 0 ? $scheduleId : $assignId;
        $submitted = $model->submitGrades((int) $teacher['teacher_id'], $contextId, $quarter);

        if (! $submitted) {
            return redirect()->to(site_url('teacher/grades?' . ($scheduleId > 0 ? 'schedule_id=' . $scheduleId : 'assign_id=' . $assignId) . '&quarter=' . urlencode($quarter) . '&grade_tab=submission'))->with('error', 'Unable to submit grades.');
        }

        return redirect()->to(site_url('teacher/grades?' . ($scheduleId > 0 ? 'schedule_id=' . $scheduleId : 'assign_id=' . $assignId) . '&quarter=' . urlencode($quarter) . '&grade_tab=submission'))->with('success', 'Grades submitted successfully.');
    }

    public function saveDraft()
    {
        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $assignId = (int) ($this->request->getPost('assign_id') ?? 0);
        $quarter = (string) ($this->request->getPost('quarter') ?? 'Q1');

        $model = new GradesModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || ($scheduleId <= 0 && $assignId <= 0)) {
            return redirect()->to(site_url('teacher/grades/submission'))->with('error', 'Invalid draft request.');
        }

        $gate = (new AcademicCalendarModel())->isGradingAllowedToday();
        if (! $gate['allowed']) {
            return redirect()->to(site_url('teacher/grades/submission'))->with('error', $gate['reason']);
        }

        $contextId = $scheduleId > 0 ? $scheduleId : $assignId;
        $saved = $model->saveDraftStatus((int) $teacher['teacher_id'], $contextId, $quarter);

        $target = site_url('teacher/grades/submission?' . ($scheduleId > 0 ? 'schedule_id=' . $scheduleId : 'assign_id=' . $assignId) . '&quarter=' . urlencode($quarter));
        if (! $saved) {
            return redirect()->to($target)->with('error', 'Unable to save draft status.');
        }

        return redirect()->to($target)->with('success', 'Draft saved successfully.');
    }

    public function cancelSubmission()
    {
        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $assignId = (int) ($this->request->getPost('assign_id') ?? 0);
        $quarter = (string) ($this->request->getPost('quarter') ?? 'Q1');

        $model = new GradesModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || ($scheduleId <= 0 && $assignId <= 0)) {
            return redirect()->to(site_url('teacher/grades/submission'))->with('error', 'Invalid cancellation request.');
        }

        $contextId = $scheduleId > 0 ? $scheduleId : $assignId;
        $cancelled = $model->cancelSubmission((int) $teacher['teacher_id'], $contextId, $quarter);

        $target = site_url('teacher/grades/submission?' . ($scheduleId > 0 ? 'schedule_id=' . $scheduleId : 'assign_id=' . $assignId) . '&quarter=' . urlencode($quarter));
        if (! $cancelled) {
            return redirect()->to($target)->with('error', 'Unable to cancel submission.');
        }

        return redirect()->to($target)->with('success', 'Submission cancelled. Draft mode restored.');
    }

    public function resubmitGrades()
    {
        return $this->submitGrades();
    }

    public function lockGrades()
    {
        $scheduleId = (int) ($this->request->getPost('schedule_id') ?? 0);
        $assignId = (int) ($this->request->getPost('assign_id') ?? 0);
        $quarter = (string) ($this->request->getPost('quarter') ?? 'Q1');

        $model = new GradesModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher || ($scheduleId <= 0 && $assignId <= 0)) {
            return redirect()->to(site_url('teacher/grades'))->with('error', 'Invalid grade request.');
        }

        $contextId = $scheduleId > 0 ? $scheduleId : $assignId;
        $locked = $model->lockGrades((int) $teacher['teacher_id'], $contextId, $quarter);

        if (! $locked) {
            return redirect()->to(site_url('teacher/grades?' . ($scheduleId > 0 ? 'schedule_id=' . $scheduleId : 'assign_id=' . $assignId) . '&quarter=' . urlencode($quarter) . '&grade_tab=submission'))->with('error', 'Unable to lock grades.');
        }

        return redirect()->to(site_url('teacher/grades?' . ($scheduleId > 0 ? 'schedule_id=' . $scheduleId : 'assign_id=' . $assignId) . '&quarter=' . urlencode($quarter) . '&grade_tab=submission'))->with('success', 'Grades locked successfully.');
    }

    private function resolveTeacher(GradesModel $model): ?array
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        return $model->ensureTeacherProfile($userId, (string) (session()->get('username') ?? ''));
    }

    private function renderPage(array $teacher, array $data, string $view): string
    {
        return view('Teacher/Templates/header', ['activeMenu' => 'grades', 'teacher' => $teacher])
            . view('Teacher/Templates/sidebar', ['activeMenu' => 'grades', 'teacher' => $teacher])
            . view($view, $data)
            . view('Teacher/Templates/footer');
    }

    /**
     * Returns the rendered lock screen if there's no active school year,
     * or null if grading should proceed normally.
     */
    private function lockIfNoActiveSchoolYear(array $teacher): ?string
    {
        if ((new AcademicCalendarModel())->hasActiveSchoolYear()) {
            return null;
        }

        return view('Teacher/Templates/header', ['activeMenu' => 'grades', 'teacher' => $teacher])
            . view('Teacher/Templates/sidebar', ['activeMenu' => 'grades', 'teacher' => $teacher])
            . view('Shared/NoActiveSchoolYear', ['moduleLabel' => 'Grades', 'isAdmin' => false])
            . view('Teacher/Templates/footer');
    }

    private function prepareGradeSummaryData(array $data): array
    {
        $gradeRows = is_array($data['gradeRows'] ?? null) ? $data['gradeRows'] : [];
        $gradeMap = is_array($data['gradeMap'] ?? null) ? $data['gradeMap'] : [];
        $filters = is_array($data['filters'] ?? null) ? $data['filters'] : [];
        $searchTerm = trim((string) ($filters['search'] ?? ''));
        $statusFilter = strtolower(trim((string) ($filters['status'] ?? 'all')));
        $sortFilter = strtolower(trim((string) ($filters['sort'] ?? 'highest')));

        $rows = [];
        $totalGrade = 0.0;
        $gradedCount = 0;
        $passedCount = 0;
        $failedCount = 0;
        $missingCount = 0;
        $needsUpdateCount = 0;
        $highestGrade = null;
        $lowestGrade = null;
        $topStudents = [];
        $failedStudents = [];

        foreach ($gradeRows as $row) {
            $studentId = (int) ($row['student_id'] ?? 0);
            $studentName = trim((string) ($row['student_name'] ?? ''));
            $rawGrade = $gradeMap[$studentId]['grade'] ?? null;
            $gradeValue = is_numeric($rawGrade) ? (float) $rawGrade : null;
            $remarks = trim((string) ($gradeMap[$studentId]['remarks'] ?? ($row['remarks'] ?? '')));
            $resultStatus = $gradeValue === null ? 'Missing' : ($gradeValue >= 75 ? 'Passed' : 'Failed');
            $needsUpdate = $gradeValue !== null && ($remarks === '' || ($gradeValue >= 75 && $remarks !== 'Passed') || ($gradeValue < 75 && $remarks !== 'Failed'));

            $gradeLabel = $gradeValue === null ? '—' : number_format($gradeValue, 2);
            $progressValue = $gradeValue === null ? 0 : max(0, min(100, (float) $gradeValue));

            $rows[] = [
                'student_id' => $studentId,
                'student_name' => $studentName !== '' ? $studentName : 'Unknown',
                'grade' => $gradeValue,
                'grade_label' => $gradeLabel,
                'remarks' => $remarks !== '' ? $remarks : ($gradeValue !== null ? ($gradeValue >= 75 ? 'Passed' : 'Failed') : '—'),
                'status' => $resultStatus,
                'progress' => $progressValue,
                'status_class' => match ($resultStatus) {
                    'Passed' => 'summary-status-passed',
                    'Failed' => 'summary-status-failed',
                    'Missing' => 'summary-status-missing',
                    default => 'summary-status-neutral',
                },
                'status_badge' => match ($resultStatus) {
                    'Passed' => 'Passed',
                    'Failed' => 'Failed',
                    'Missing' => 'Missing',
                    default => $resultStatus,
                },
                'needs_update' => $needsUpdate,
            ];

            if ($gradeValue !== null) {
                $totalGrade += $gradeValue;
                $gradedCount++;
                $highestGrade = $highestGrade === null ? $gradeValue : max($highestGrade, $gradeValue);
                $lowestGrade = $lowestGrade === null ? $gradeValue : min($lowestGrade, $gradeValue);

                $topStudents[] = [
                    'student_name' => $studentName !== '' ? $studentName : 'Unknown',
                    'grade' => $gradeValue,
                    'remarks' => $gradeValue >= 75 ? 'Passed' : 'Failed',
                ];

                if ($gradeValue >= 75) {
                    $passedCount++;
                } else {
                    $failedCount++;
                    $failedStudents[] = [
                        'student_name' => $studentName !== '' ? $studentName : 'Unknown',
                        'grade' => $gradeValue,
                    ];
                }
            } elseif ($resultStatus === 'Missing') {
                $missingCount++;
            }

            if ($needsUpdate) {
                $needsUpdateCount++;
            }
        }

        usort($topStudents, static function (array $left, array $right): int {
            return $right['grade'] <=> $left['grade'];
        });
        usort($failedStudents, static function (array $left, array $right): int {
            return $left['grade'] <=> $right['grade'];
        });

        $filteredRows = array_values(array_filter($rows, static function (array $row) use ($searchTerm, $statusFilter): bool {
            if ($searchTerm !== '') {
                $haystack = strtolower((string) ($row['student_name'] ?? '') . ' ' . (string) ($row['remarks'] ?? '') . ' ' . (string) ($row['status'] ?? ''));
                if (stripos($haystack, $searchTerm) === false) {
                    return false;
                }
            }

            if ($statusFilter !== 'all' && strtolower((string) ($row['status'] ?? '')) !== $statusFilter) {
                return false;
            }

            return true;
        }));

        usort($filteredRows, function (array $left, array $right) use ($sortFilter): int {
            $leftGrade = is_numeric($left['grade']) ? (float) $left['grade'] : null;
            $rightGrade = is_numeric($right['grade']) ? (float) $right['grade'] : null;

            return match ($sortFilter) {
                'lowest' => $this->compareSummaryRows($leftGrade, $rightGrade, (string) $left['student_name'], (string) $right['student_name'], false),
                'name' => strnatcasecmp((string) $left['student_name'], (string) $right['student_name']),
                default => $this->compareSummaryRows($leftGrade, $rightGrade, (string) $left['student_name'], (string) $right['student_name'], true),
            };
        });

        foreach ($filteredRows as $index => &$row) {
            $row['rank'] = $index + 1;
        }
        unset($row);

        $averageGrade = $gradedCount > 0 ? round($totalGrade / $gradedCount, 2) : 0.0;
        $highestGrade = $highestGrade ?? 0.0;
        $lowestGrade = $lowestGrade ?? 0.0;

        $performanceLabel = 'NEEDS IMPROVEMENT';
        $performanceClass = 'summary-performance-low';
        if ($averageGrade >= 90) {
            $performanceLabel = 'EXCELLENT';
            $performanceClass = 'summary-performance-excellent';
        } elseif ($averageGrade >= 80) {
            $performanceLabel = 'GOOD';
            $performanceClass = 'summary-performance-good';
        } elseif ($averageGrade >= 75) {
            $performanceLabel = 'AVERAGE';
            $performanceClass = 'summary-performance-average';
        }

        $summaryCsvRows = [[
            'Rank',
            'Student Name',
            'Final Grade',
            'Remarks',
            'Status',
        ]];

        foreach ($filteredRows as $row) {
            $summaryCsvRows[] = [
                (string) ($row['rank'] ?? ''),
                (string) ($row['student_name'] ?? ''),
                (string) ($row['grade_label'] ?? '—'),
                (string) ($row['remarks'] ?? '—'),
                (string) ($row['status_badge'] ?? 'Missing'),
            ];
        }

        return [
            'summaryRows' => $filteredRows,
            'summaryCsvRows' => $summaryCsvRows,
            'summaryStats' => [
                'average' => $averageGrade,
                'passed' => $passedCount,
                'failed' => $failedCount,
                'highest' => $highestGrade,
                'lowest' => $lowestGrade,
                'graded_count' => $gradedCount,
                'missing' => $missingCount,
                'needs_update' => $needsUpdateCount,
                'performance_label' => $performanceLabel,
                'performance_class' => $performanceClass,
            ],
            'summaryTopStudents' => array_slice($topStudents, 0, 5),
            'summaryFailedStudents' => array_slice($failedStudents, 0, 5),
            'summaryTotals' => [
                'record_count' => count($rows),
                'filtered_count' => count($filteredRows),
            ],
        ];
    }

    private function compareSummaryRows(?float $leftGrade, ?float $rightGrade, string $leftName, string $rightName, bool $descending): int
    {
        $leftValue = $leftGrade ?? ($descending ? -1 : 101);
        $rightValue = $rightGrade ?? ($descending ? -1 : 101);

        if ($descending) {
            $gradeCompare = $rightValue <=> $leftValue;
        } else {
            $gradeCompare = $leftValue <=> $rightValue;
        }

        if ($gradeCompare !== 0) {
            return $gradeCompare;
        }

        return strnatcasecmp($leftName, $rightName);
    }

    private function csvResponse(string $fileName, array $rows)
    {
        $stream = fopen('php://temp', 'r+');
        foreach ($rows as $row) {
            fputcsv($stream, $row);
        }

        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->setBody((string) $csv);
    }

    private function buildSummaryFileName(array $data): string
    {
        $selectedClass = is_array($data['selectedClass'] ?? null) ? $data['selectedClass'] : [];
        $gradeLabel = trim((string) (($selectedClass['grade_name'] ?? '') . ' ' . ($selectedClass['section_name'] ?? '')));
        $subjectLabel = trim((string) ($selectedClass['subject_name'] ?? ''));
        $quarter = trim((string) ($data['selectedQuarter'] ?? 'Q1'));

        return 'grade_summary_' . $this->slugify($gradeLabel !== '' ? $gradeLabel : 'class') . '_' . $this->slugify($subjectLabel !== '' ? $subjectLabel : 'subject') . '_' . $this->slugify($quarter !== '' ? $quarter : 'Q1') . '.csv';
    }

    private function slugify(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/i', '_', $value) ?? $value;

        return trim($value, '_') ?: 'summary';
    }

    private function prepareSubmissionData(array $data, array $meta, string $teacherDisplayName, array $submissionHistory = []): array
    {
        $snapshot = $this->buildSubmissionSnapshot($data);
        $status = $this->normalizeSubmissionStatus((string) ($meta['status'] ?? 'Draft'));

        $statusMap = [
            'draft' => ['label' => 'Draft', 'badge' => 'bg-warning text-dark', 'icon' => 'fas fa-pencil-alt'],
            'submitted' => ['label' => 'Submitted', 'badge' => 'bg-info text-white', 'icon' => 'fas fa-paper-plane'],
            'approved' => ['label' => 'Approved', 'badge' => 'bg-success text-white', 'icon' => 'fas fa-check-circle'],
            'rejected' => ['label' => 'Rejected', 'badge' => 'bg-danger text-white', 'icon' => 'fas fa-times-circle'],
        ];

        $statusConfig = $statusMap[$status] ?? $statusMap['draft'];
        $lastUpdatedRaw = (string) ($meta['updated_at'] ?? '');
        $lastUpdatedLabel = 'Not yet updated';
        if ($lastUpdatedRaw !== '') {
            try {
                $lastUpdatedLabel = date('F d, Y h:i A', strtotime($lastUpdatedRaw));
            } catch (\Throwable $e) {
                $lastUpdatedLabel = $lastUpdatedRaw;
            }
        }

        $missingGrades = (int) ($snapshot['missing_grades'] ?? 0);
        $canSubmit = $missingGrades === 0 && (int) ($snapshot['total_students'] ?? 0) > 0;
        $warningMessage = $missingGrades > 0
            ? 'You still have ' . $missingGrades . ' students without grades. Please complete all entries before submission.'
            : '';

        $history = [];
        foreach ($submissionHistory as $item) {
            $history[] = [
                'action' => (string) ($item['action'] ?? 'Status Updated'),
                'date' => (string) ($item['date'] ?? ''),
                'by' => (string) ($item['by'] ?? ($teacherDisplayName !== '' ? $teacherDisplayName : 'Teacher')),
            ];
        }

        if (empty($history) && $lastUpdatedRaw !== '') {
            $history[] = [
                'action' => $statusConfig['label'],
                'date' => $lastUpdatedLabel,
                'by' => $teacherDisplayName !== '' ? $teacherDisplayName : 'Teacher',
            ];
        }

        return [
            'submissionSnapshot' => $snapshot,
            'submissionStatus' => [
                'key' => $status,
                'label' => $statusConfig['label'],
                'badge_class' => $statusConfig['badge'],
                'icon' => $statusConfig['icon'],
                'last_updated' => $lastUpdatedLabel,
                'reason' => trim((string) ($meta['reason'] ?? '')),
                'can_submit' => $canSubmit,
                'warning' => $warningMessage,
                'is_locked' => in_array($status, ['submitted', 'approved'], true),
            ],
            'submissionHistory' => $history,
        ];
    }

    private function buildSubmissionSnapshot(array $data): array
    {
        $gradeRows = is_array($data['gradeRows'] ?? null) ? $data['gradeRows'] : [];
        $gradeMap = is_array($data['gradeMap'] ?? null) ? $data['gradeMap'] : [];

        $totalStudents = count($gradeRows);
        $withGrades = 0;
        $missingGrades = 0;
        $totalGrade = 0.0;

        foreach ($gradeRows as $row) {
            $studentId = (int) ($row['student_id'] ?? 0);
            $hasGrade = isset($gradeMap[$studentId]);
            if (! $hasGrade) {
                $missingGrades++;
                continue;
            }

            $withGrades++;
            $value = $gradeMap[$studentId]['grade'] ?? null;
            if (is_numeric($value)) {
                $totalGrade += (float) $value;
            }
        }

        $classAverage = $withGrades > 0 ? round($totalGrade / $withGrades, 2) : 0.0;

        return [
            'total_students' => $totalStudents,
            'with_grades' => $withGrades,
            'missing_grades' => $missingGrades,
            'class_average' => $classAverage,
        ];
    }

    private function normalizeSubmissionStatus(string $status): string
    {
        $normalized = strtolower(trim($status));

        return match ($normalized) {
            'submitted' => 'submitted',
            'approved', 'locked' => 'approved',
            'rejected' => 'rejected',
            default => 'draft',
        };
    }

    private function resolveGradesContextFromRequest(): array
    {
        $stored = session()->get('teacher_grades_context');
        $stored = is_array($stored) ? $stored : [];

        $scheduleId = (int) ($this->request->getGet('schedule_id') ?? 0);
        $assignId = (int) ($this->request->getGet('assign_id') ?? 0);
        $quarter = trim((string) ($this->request->getGet('quarter') ?? ''));

        if ($scheduleId <= 0 && $assignId <= 0) {
            $scheduleId = (int) ($stored['schedule_id'] ?? 0);
            $assignId = (int) ($stored['assign_id'] ?? 0);
        }

        if ($quarter === '') {
            $quarter = trim((string) ($stored['quarter'] ?? 'Q1'));
        }

        if ($quarter === '') {
            $quarter = 'Q1';
        }

        return [
            'schedule_id' => $scheduleId,
            'assign_id' => $assignId,
            'quarter' => $quarter,
        ];
    }

    private function rememberGradesContext(array $data): void
    {
        $scheduleId = (int) ($data['selectedScheduleId'] ?? 0);
        $assignId = (int) ($data['selectedAssignId'] ?? 0);
        $quarter = trim((string) ($data['selectedQuarter'] ?? 'Q1'));

        if ($scheduleId <= 0 && $assignId <= 0) {
            return;
        }

        session()->set('teacher_grades_context', [
            'schedule_id' => $scheduleId,
            'assign_id' => $assignId,
            'quarter' => $quarter !== '' ? $quarter : 'Q1',
        ]);
    }
}
