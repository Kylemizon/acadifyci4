<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\AcademicCalendarModel;

class AcademicCalendar extends BaseController
{
    public function index()
    {
        $model = new AcademicCalendarModel();

        $schoolYears = $model->getAllSchoolYears();
        $activeSchoolYear = $model->getActiveSchoolYear();

        $selectedId = (int) ($this->request->getGet('school_year_id') ?? 0);
        if ($selectedId <= 0) {
            $selectedId = (int) ($activeSchoolYear['school_year_id'] ?? ($schoolYears[0]['school_year_id'] ?? 0));
        }

        $selectedSchoolYear = $selectedId > 0 ? $model->getSchoolYearWithTerms($selectedId) : null;
        $activities = $selectedId > 0 ? $model->getActivitiesForSchoolYear($selectedId) : [];

        $data = [
            'schoolYears' => $schoolYears,
            'activeSchoolYearId' => (int) ($activeSchoolYear['school_year_id'] ?? 0),
            'selectedSchoolYear' => $selectedSchoolYear,
            'activities' => $activities,
            'context' => $model->getContext(),
        ];

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/AcademicCalendar/index', $data)
            . view('Admin/Templates/footer');
    }

    public function store()
    {
        $schoolYear = trim((string) $this->request->getPost('school_year'));
        $model = new AcademicCalendarModel();

        $newId = $model->createSchoolYear($schoolYear);

        if ($newId === false) {
            return redirect()->to(base_url('admin/academic-calendar'))
                ->with('error', 'School year must be in the format YYYY-YYYY (e.g. 2026-2027).');
        }

        return redirect()->to(base_url('admin/academic-calendar?school_year_id=' . $newId))
            ->with('success', 'School year ' . $schoolYear . ' created with Term 1-3 ready to configure.');
    }

    public function setActive($schoolYearId)
    {
        $schoolYearId = (int) $schoolYearId;
        $model = new AcademicCalendarModel();

        if ($schoolYearId <= 0 || ! $model->getSchoolYearById($schoolYearId)) {
            return redirect()->to(base_url('admin/academic-calendar'))->with('error', 'School year not found.');
        }

        $model->setActiveSchoolYear($schoolYearId);

        return redirect()->to(base_url('admin/academic-calendar?school_year_id=' . $schoolYearId))
            ->with('success', 'Active school year updated. Attendance, grades, and dashboards will now reflect it.');
    }

    public function deactivate($schoolYearId)
    {
        $schoolYearId = (int) $schoolYearId;
        $model = new AcademicCalendarModel();

        if ($schoolYearId <= 0 || ! $model->getSchoolYearById($schoolYearId)) {
            return redirect()->to(base_url('admin/academic-calendar'))->with('error', 'School year not found.');
        }

        $model->deactivateSchoolYear($schoolYearId);

        return redirect()->to(base_url('admin/academic-calendar?school_year_id=' . $schoolYearId))
            ->with('success', 'School year deactivated. Enrollment, Attendance, Grades, and other academic modules are now locked.');
    }

    /**
     * Saves every block's date range for one school year in a single
     * submit -- the editor posts all 9 blocks (3 terms x 3 blocks) at once.
     */
    public function saveBlocks()
    {
        $schoolYearId = (int) $this->request->getPost('school_year_id');
        $blocks = (array) ($this->request->getPost('blocks') ?? []);
        $model = new AcademicCalendarModel();

        if ($schoolYearId <= 0 || ! $model->getSchoolYearById($schoolYearId)) {
            return redirect()->to(base_url('admin/academic-calendar'))->with('error', 'School year not found.');
        }

        $failures = 0;
        foreach ($blocks as $blockId => $range) {
            $ok = $model->updateBlockDates(
                (int) $blockId,
                trim((string) ($range['start_date'] ?? '')),
                trim((string) ($range['end_date'] ?? '')),
                (string) ($range['attendance_enabled'] ?? '') === '1',
                (string) ($range['grading_enabled'] ?? '') === '1'
            );
            if (! $ok) {
                $failures++;
            }
        }

        $redirectUrl = base_url('admin/academic-calendar?school_year_id=' . $schoolYearId);

        if ($failures > 0) {
            return redirect()->to($redirectUrl)->with('error', $failures . ' block(s) had an invalid date range and were not saved.');
        }

        return redirect()->to($redirectUrl)->with('success', 'Calendar dates saved.');
    }

    public function storeActivity()
    {
        $schoolYearId = (int) $this->request->getPost('school_year_id');
        $activityDate = trim((string) $this->request->getPost('activity_date'));
        $title = trim((string) $this->request->getPost('title'));
        $description = trim((string) ($this->request->getPost('description') ?? ''));
        $model = new AcademicCalendarModel();

        $redirectUrl = base_url('admin/academic-calendar?school_year_id=' . $schoolYearId);

        if (! $model->getSchoolYearById($schoolYearId)) {
            return redirect()->to(base_url('admin/academic-calendar'))->with('error', 'School year not found.');
        }

        if (! $model->createActivity($schoolYearId, $activityDate, $title, $description)) {
            return redirect()->to($redirectUrl)->with('error', 'Unable to add activity. Check the date and title.');
        }

        return redirect()->to($redirectUrl)->with('success', 'Activity added to the calendar.');
    }

    public function deleteActivity($activityId)
    {
        $activityId = (int) $activityId;
        $schoolYearId = (int) $this->request->getPost('school_year_id');
        $model = new AcademicCalendarModel();

        $model->deleteActivity($activityId);

        return redirect()->to(base_url('admin/academic-calendar?school_year_id=' . $schoolYearId))
            ->with('success', 'Activity removed.');
    }
}
