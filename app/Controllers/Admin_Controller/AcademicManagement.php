<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\AcademicCalendarModel;
use App\Models\Admin_Models\AcademicManagementModel;

class AcademicManagement extends BaseController
{
    private AcademicManagementModel $model;

    public function __construct()
    {
        $this->model = new AcademicManagementModel();
    }

    public function index()
    {
        $activeGradeTab = (int) ($this->request->getGet('grade_tab') ?? 0);

        $gradeLevels = $this->model->getGradeLevels();
        $subjects = $this->model->getSubjects();
        $sections = $this->model->getSections();
        $schedules = $this->model->getSchedules();
        $adviserAssignedKeys = $this->model->getActiveAdviserAssignmentKeys();

        $data = [
            'activeGradeTab' => $activeGradeTab,
            'gradeLevelsWithContent' => $this->model->getGradeLevelsWithSubjectsAndSections(),
            'gradeLevels' => $gradeLevels,
            'teachers' => $this->model->getTeacherOptions(),
            'subjects' => $subjects,
            'sections' => $sections,
            'schedules' => $schedules,
            'rooms' => $this->model->getRooms(),
            'adviserAssignments' => $this->model->getAdviserAssignments(),
            'adviserAssignedKeys' => $adviserAssignedKeys,
            'supportsAdviserAssignment' => $this->model->supportsAdviserAssignment(),
            'defaultSchoolYear' => $this->getDefaultSchoolYear(),
            'hasActiveSchoolYear' => (new AcademicCalendarModel())->hasActiveSchoolYear(),
            'summary' => [
                'gradeLevels' => count($gradeLevels),
                'subjects' => count($subjects),
                'sections' => count($sections),
                'schedules' => count($schedules),
                'sectionsWithAdviser' => count($adviserAssignedKeys),
                'sectionsWithoutAdviser' => max(0, count($sections) - count($adviserAssignedKeys)),
            ],
        ];

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Academic Management/index', $data)
            . view('Admin/Templates/footer');
    }

    public function storeGradeLevel()
    {
        $gradeName = trim((string) $this->request->getPost('grade_name'));

        if ($gradeName === '') {
            return $this->redirectWithError('overview', 'Grade level name is required.');
        }

        if (! $this->model->createGradeLevel($gradeName)) {
            return $this->redirectWithError('overview', 'Unable to create grade level.');
        }

        return $this->redirectWithSuccess('overview', 'Grade level created successfully.');
    }

    public function updateGradeLevel(int $gradeLevelId)
    {
        $gradeName = trim((string) $this->request->getPost('grade_name'));

        if ($gradeLevelId <= 0 || $gradeName === '') {
            return $this->redirectWithError('overview', 'Invalid grade level update request.');
        }

        if (! $this->model->updateGradeLevel($gradeLevelId, $gradeName)) {
            return $this->redirectWithError('overview', 'Unable to update grade level.');
        }

        return $this->redirectWithSuccess('overview', 'Grade level updated successfully.');
    }

    public function deleteGradeLevel(int $gradeLevelId)
    {
        if ($gradeLevelId <= 0 || ! $this->model->deleteGradeLevel($gradeLevelId)) {
            return $this->redirectWithError('overview', 'Unable to delete grade level. It may be in use.');
        }

        return $this->redirectWithSuccess('overview', 'Grade level deleted successfully.');
    }

    public function storeSection()
    {
        if (! (new AcademicCalendarModel())->hasActiveSchoolYear()) {
            return $this->redirectWithError('overview', 'No active school year — activate one before creating sections.');
        }

        $sectionName = trim((string) $this->request->getPost('section_name'));
        $gradeLevelId = (int) $this->request->getPost('grade_level_id');
        $roomId = (int) $this->request->getPost('room_id');

        if ($sectionName === '' || $gradeLevelId <= 0) {
            return $this->redirectWithError('overview', 'Section name and grade level are required.');
        }

        if (! $this->model->createSection($sectionName, $gradeLevelId, $roomId > 0 ? $roomId : null)) {
            return $this->redirectWithError('overview', 'Unable to create section.');
        }

        return $this->redirectWithSuccess('overview', 'Section created successfully.');
    }

    public function updateSection(int $sectionId)
    {
        $sectionName = trim((string) $this->request->getPost('section_name'));
        $gradeLevelId = (int) $this->request->getPost('grade_level_id');
        $roomId = (int) $this->request->getPost('room_id');

        if ($sectionId <= 0 || $sectionName === '' || $gradeLevelId <= 0) {
            return $this->redirectWithError('overview', 'Invalid section update request.');
        }

        if (! $this->model->updateSection($sectionId, $sectionName, $gradeLevelId, $roomId > 0 ? $roomId : null)) {
            return $this->redirectWithError('overview', 'Unable to update section.');
        }

        return $this->redirectWithSuccess('overview', 'Section updated successfully.');
    }

    public function deleteSection(int $sectionId)
    {
        if ($sectionId <= 0 || ! $this->model->deleteSection($sectionId)) {
            return $this->redirectWithError('overview', 'Unable to delete section. It may be in use.');
        }

        return $this->redirectWithSuccess('overview', 'Section deleted successfully.');
    }

    public function storeSubject()
    {
        $subjectName = trim((string) $this->request->getPost('subject_name'));
        $gradeLevelId = (int) $this->request->getPost('grade_level_id');
        $subjectCode = strtoupper(trim((string) $this->request->getPost('subject_code')));
        $subjectType = trim((string) ($this->request->getPost('subject_type') ?? 'Core'));

        if ($subjectName === '' || $gradeLevelId <= 0) {
            return $this->redirectWithError('overview', 'Subject name and grade level are required.');
        }

        if (! in_array($subjectType, ['Core', 'Elective'], true)) {
            $subjectType = 'Core';
        }

        if (! $this->model->createSubject($subjectName, $gradeLevelId, $subjectCode !== '' ? $subjectCode : null, $subjectType)) {
            return $this->redirectWithError('overview', 'Unable to create subject.');
        }

        return $this->redirectWithSuccess('overview', 'Subject created successfully.');
    }

    public function updateSubject(int $subjectId)
    {
        $subjectName = trim((string) $this->request->getPost('subject_name'));
        $gradeLevelId = (int) $this->request->getPost('grade_level_id');
        $subjectCode = strtoupper(trim((string) $this->request->getPost('subject_code')));
        $subjectType = trim((string) ($this->request->getPost('subject_type') ?? 'Core'));

        if ($subjectId <= 0 || $subjectName === '' || $gradeLevelId <= 0) {
            return $this->redirectWithError('overview', 'Invalid subject update request.');
        }

        if (! in_array($subjectType, ['Core', 'Elective'], true)) {
            $subjectType = 'Core';
        }

        if (! $this->model->updateSubject($subjectId, $subjectName, $gradeLevelId, $subjectCode !== '' ? $subjectCode : null, $subjectType)) {
            return $this->redirectWithError('overview', 'Unable to update subject.');
        }

        return $this->redirectWithSuccess('overview', 'Subject updated successfully.');
    }

    public function deleteSubject(int $subjectId)
    {
        if ($subjectId <= 0 || ! $this->model->deleteSubject($subjectId)) {
            return $this->redirectWithError('overview', 'Unable to delete subject. It may be in use.');
        }

        return $this->redirectWithSuccess('overview', 'Subject deleted successfully.');
    }

    public function storeSchedule()
    {
        if (! (new AcademicCalendarModel())->hasActiveSchoolYear()) {
            return $this->redirectWithError('overview', 'No active school year — activate one before creating class schedules.');
        }

        $payload = $this->buildSchedulePayload();
        if ($payload === null) {
            return $this->redirectWithError('overview', 'All schedule fields are required.');
        }

        if (! $this->model->sectionHasRoom($payload['section_id'])) {
            return $this->redirectWithError('overview', 'The selected section has no room assigned. Assign a room to the section first.');
        }

        if (! $this->isScheduleTimeValid($payload['start_time'], $payload['end_time'])) {
            return $this->redirectWithError('overview', 'End time must be after start time.');
        }

        $conflicts = $this->model->getScheduleConflicts(
            $payload['teacher_id'],
            $payload['section_id'],
            $payload['room_id'] ?? null,
            $payload['day_pattern'],
            $payload['start_time'],
            $payload['end_time']
        );
        if (! empty($conflicts)) {
            $labels = array_map('ucfirst', $conflicts);
            return $this->redirectWithError('overview', 'Schedule conflict detected for: ' . implode(', ', $labels) . '.');
        }

        if (! $this->model->createSchedule($payload)) {
            return $this->redirectWithError('overview', 'Unable to create schedule entry.');
        }

        return $this->redirectWithSuccess('overview', 'Schedule entry created successfully.');
    }

    public function updateSchedule(int $scheduleId)
    {
        $payload = $this->buildSchedulePayload();
        if ($scheduleId <= 0 || $payload === null) {
            return $this->redirectWithError('overview', 'Invalid schedule update request.');
        }

        if (! $this->model->sectionHasRoom($payload['section_id'])) {
            return $this->redirectWithError('overview', 'The selected section has no room assigned. Assign a room to the section first.');
        }

        if (! $this->isScheduleTimeValid($payload['start_time'], $payload['end_time'])) {
            return $this->redirectWithError('overview', 'End time must be after start time.');
        }

        $conflicts = $this->model->getScheduleConflicts(
            $payload['teacher_id'],
            $payload['section_id'],
            $payload['room_id'] ?? null,
            $payload['day_pattern'],
            $payload['start_time'],
            $payload['end_time'],
            $scheduleId
        );
        if (! empty($conflicts)) {
            $labels = array_map('ucfirst', $conflicts);
            return $this->redirectWithError('overview', 'Schedule conflict detected for: ' . implode(', ', $labels) . '.');
        }

        if (! $this->model->updateSchedule($scheduleId, $payload)) {
            return $this->redirectWithError('overview', 'Unable to update schedule entry.');
        }

        return $this->redirectWithSuccess('overview', 'Schedule entry updated successfully.');
    }

    public function deleteSchedule(int $scheduleId)
    {
        if ($scheduleId <= 0 || ! $this->model->deleteSchedule($scheduleId)) {
            return $this->redirectWithError('overview', 'Unable to delete schedule entry.');
        }

        return $this->redirectWithSuccess('overview', 'Schedule entry deleted successfully.');
    }

    public function assignAdviser()
    {
        $teacherId = (int) $this->request->getPost('teacher_id');
        $sectionId = (int) $this->request->getPost('section_id');
        $schoolYear = trim((string) $this->request->getPost('school_year'));
        $term = trim((string) ($this->request->getPost('term') ?? ''));
        $isAjax = $this->request->isAJAX();

        if (! (new AcademicCalendarModel())->hasActiveSchoolYear()) {
            $message = 'No active school year — activate one before assigning advisers.';

            return $isAjax
                ? $this->response->setJSON(['success' => false, 'message' => $message])
                : $this->redirectWithError('overview', $message);
        }

        if ($teacherId <= 0 || $sectionId <= 0 || $schoolYear === '') {
            $message = 'All adviser assignment fields are required.';

            return $isAjax
                ? $this->response->setJSON(['success' => false, 'message' => $message])
                : $this->redirectWithError('overview', $message);
        }

        if ($this->model->isAdviserAssigned($sectionId)) {
            $message = 'This section already has an assigned adviser. Unassign the current adviser first.';

            return $isAjax
                ? $this->response->setJSON(['success' => false, 'message' => $message])
                : $this->redirectWithError('overview', $message);
        }

        if ($this->model->isTeacherAlreadyAdviser($teacherId)) {
            $message = 'This teacher is already assigned as an adviser for another section.';

            return $isAjax
                ? $this->response->setJSON(['success' => false, 'message' => $message])
                : $this->redirectWithError('overview', $message);
        }

        $payload = [
            'teacher_id' => $teacherId,
            'section_id' => $sectionId,
            'school_year' => $schoolYear,
            'term' => $term !== '' ? $term : 'Whole Year',
            'status' => 'Active',
        ];

        if (! $this->model->assignAdviser($payload)) {
            $message = 'Unable to assign adviser.';

            return $isAjax
                ? $this->response->setJSON(['success' => false, 'message' => $message])
                : $this->redirectWithError('overview', $message);
        }

        if ($isAjax) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Adviser assigned successfully.',
                'teacher_name' => $this->model->getTeacherName($teacherId),
            ]);
        }

        return $this->redirectWithSuccess('overview', 'Adviser assigned successfully.');
    }

    public function teachersByGrade(int $gradeLevelId)
    {
        return $this->response->setJSON([
            'teachers' => $this->model->getTeacherOptionsByGrade($gradeLevelId),
        ]);
    }

    public function unassignAdviser(int $adviserAssignmentId)
    {
        if ($adviserAssignmentId <= 0 || ! $this->model->deleteAdviserAssignment($adviserAssignmentId)) {
            return $this->redirectWithError('overview', 'Unable to remove adviser assignment.');
        }

        return $this->redirectWithSuccess('overview', 'Adviser assignment removed.');
    }

    /**
     * Prefers the Academic Calendar's Active school year (the real source
     * of truth); falls back to a date-based guess for schools that haven't
     * configured the calendar yet.
     */
    private function getDefaultSchoolYear(): string
    {
        $active = (new AcademicCalendarModel())->getActiveSchoolYear();
        $activeSchoolYear = trim((string) ($active['school_year'] ?? ''));
        if ($activeSchoolYear !== '') {
            return $activeSchoolYear;
        }

        $year = (int) date('Y');

        return $year . '-' . ($year + 1);
    }

    private function buildSchedulePayload(): ?array
    {
        $teacherId = (int) $this->request->getPost('teacher_id');
        $subjectId = (int) $this->request->getPost('subject_id');
        $sectionId = (int) $this->request->getPost('section_id');
        $dayPattern = trim((string) $this->request->getPost('day_pattern'));
        $startTime = trim((string) $this->request->getPost('start_time'));
        $endTime = trim((string) $this->request->getPost('end_time'));
        $roomId = (int) $this->request->getPost('room_id');
        $roomId = $roomId > 0 ? $roomId : null;

        if ($teacherId <= 0 || $subjectId <= 0 || $sectionId <= 0 || $dayPattern === '' || $startTime === '' || $endTime === '') {
            return null;
        }

        return [
            'teacher_id' => $teacherId,
            'subject_id' => $subjectId,
            'section_id' => $sectionId,
            'day_pattern' => $dayPattern,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'room_id' => $roomId,
            'status' => 'Active',
        ];
    }

    private function isScheduleTimeValid(string $startTime, string $endTime): bool
    {
        $startTimestamp = strtotime('1970-01-01 ' . $startTime);
        $endTimestamp = strtotime('1970-01-01 ' . $endTime);

        if ($startTimestamp === false || $endTimestamp === false) {
            return false;
        }

        return $startTimestamp < $endTimestamp;
    }


    private function redirectWithSuccess(string $tab, string $message)
    {
        return redirect()->to(base_url('admin/academic-management'))->with('success', $message);
    }

    private function redirectWithError(string $tab, string $message)
    {
        return redirect()->to(base_url('admin/academic-management'))->with('error', $message);
    }
}

