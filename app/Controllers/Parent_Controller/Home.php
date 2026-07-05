<?php

namespace App\Controllers\Parent_Controller;

use App\Controllers\BaseController;
use App\Models\Parent_Models\DashboardModel;

class Home extends BaseController
{
    public function index()
    {
        $model          = new DashboardModel();
        $parent         = $model->getParentByUserId((int) session()->get('user_id'));
        $parentId       = (int) ($parent['parent_id'] ?? 0);
        $linkedChildren = $model->getLinkedStudents($parentId);
        $child          = $model->getLinkedStudent($parentId);
        $childId        = (int) ($child['student_id'] ?? 0);

        return $this->renderPage(
            $model,
            'dashboard',
            'Dashboard',
            'Overview of child status.',
            [
                'Child Name',
                'Grade/Section',
                'Enrollment Status',
                'Notifications',
            ],
            [
                'students_tbl',
                'enrollment_tbl',
                'announcement_tbl',
            ],
            [
                'parent'           => $parent,
                'linkedChildren'   => $linkedChildren,
                'child'            => $child,
                'profile'          => $childId > 0 ? $model->getStudentProfile($childId) : null,
                'enrollment'       => $childId > 0 ? $model->getLatestEnrollment($childId) : null,
                'attendanceSummary' => $childId > 0 ? $model->getAttendanceSummary($childId) : [],
                'attendanceRows'   => $childId > 0 ? $model->getAttendanceRows($childId, 5) : [],
                'grades'           => $childId > 0 ? $model->getGradeRows($childId) : [],
                'bookReservations' => $parentId > 0 ? $model->getBookReservations($parentId, 5) : [],
                'announcements'    => $model->getAnnouncements(),
            ]
        );
    }

    public function childInformation()
    {
        $model          = new DashboardModel();
        $parent         = $model->getParentByUserId((int) session()->get('user_id'));
        $parentId       = (int) ($parent['parent_id'] ?? 0);
        $linkedChildren = $model->getLinkedStudents($parentId);
        $child          = $model->getLinkedStudent($parentId);
        $childId        = (int) ($child['student_id'] ?? 0);

        return $this->renderPage(
            $model,
            'child-information',
            'Child Information',
            'View child details and school profile.',
            [
                'Student Profile',
                'Personal Information',
                'School Information',
            ],
            [
                'students_tbl',
                'students_profile_tbl',
            ],
            [
                'parent'      => $parent,
                'linkedChildren' => $linkedChildren,
                'child'       => $child,
                'profile'     => $childId > 0 ? $model->getStudentProfile($childId) : null,
                'credentials' => $childId > 0 ? $model->getCredentialStatus($childId) : null,
                'guardians'   => $childId > 0 ? $model->getGuardians($childId) : [],
                'enrollment'  => $childId > 0 ? $model->getLatestEnrollment($childId) : null,
            ]
        );
    }

    public function enrollment()
    {
        $model = new DashboardModel();
        $parent = $model->getParentByUserId((int) session()->get('user_id'));
        $linkedChildren = $model->getLinkedStudents((int) ($parent['parent_id'] ?? 0));
        $child = $model->getLinkedStudent((int) ($parent['parent_id'] ?? 0));
        $childId = (int) ($child['student_id'] ?? 0);

        return $this->renderPage(
            $model,
            'enrollment',
            'Enrollment',
            'Submit enrollment for child and track progress.',
            [
                'Fill-up form',
                'Upload credentials',
                'Track status',
            ],
            [
                'enrollment_tbl',
                'student_credentials_tbl',
            ],
            [
                'parent' => $parent,
                'linkedChildren' => $linkedChildren,
                'child' => $child,
                'enrollment' => $childId > 0 ? $model->getLatestEnrollment($childId) : null,
            ]
        );
    }

    public function attendance()
    {
        $model = new DashboardModel();
        $parent = $model->getParentByUserId((int) session()->get('user_id'));
        $linkedChildren = $model->getLinkedStudents((int) ($parent['parent_id'] ?? 0));
        $child = $model->getLinkedStudent((int) ($parent['parent_id'] ?? 0));
        $childId = (int) ($child['student_id'] ?? 0);

        return $this->renderPage(
            $model,
            'attendance',
            'Attendance Monitoring',
            'Check child attendance records.',
            [
                'Daily attendance record',
            ],
            [
                'attendance_tbl',
            ],
            [
                'parent' => $parent,
                'linkedChildren' => $linkedChildren,
                'child' => $child,
                'attendanceRows' => $childId > 0 ? $model->getAttendanceRows($childId) : [],
            ]
        );
    }

    public function grades()
    {
        $model = new DashboardModel();
        $parent = $model->getParentByUserId((int) session()->get('user_id'));
        $linkedChildren = $model->getLinkedStudents((int) ($parent['parent_id'] ?? 0));
        $child = $model->getLinkedStudent((int) ($parent['parent_id'] ?? 0));
        $childId = (int) ($child['student_id'] ?? 0);

        return $this->renderPage(
            $model,
            'grades',
            'Grades Monitoring',
            'View child grades per quarter.',
            [
                'Subjects',
                'Grades per quarter',
            ],
            [
                'students_grade_tbl',
                'subjects_tbl',
            ],
            [
                'parent' => $parent,
                'linkedChildren' => $linkedChildren,
                'child' => $child,
                'grades' => $childId > 0 ? $model->getGradeRows($childId) : [],
            ]
        );
    }

    public function bookReservation()
    {
        $model = new DashboardModel();
        $parent = $model->getParentByUserId((int) session()->get('user_id'));
        $linkedChildren = $model->getLinkedStudents((int) ($parent['parent_id'] ?? 0));
        $child = $model->getLinkedStudent((int) ($parent['parent_id'] ?? 0));

        return $this->renderPage(
            $model,
            'book-reservation',
            'Book Reservation',
            'Reserve books for child.',
            [
                'View available books',
                'Reserve books for child',
                'Track reservation status',
            ],
            [
                'books_tbl',
                'books_reservation_tbl',
                'book_reservation_items_tbl',
            ],
            [
                'parent' => $parent,
                'linkedChildren' => $linkedChildren,
                'child' => $child,
                'bookReservations' => isset($parent['parent_id']) ? $model->getBookReservations((int) $parent['parent_id']) : [],
            ]
        );
    }

    public function announcements()
    {
        $model = new DashboardModel();
        $parent = $model->getParentByUserId((int) session()->get('user_id'));
        $linkedChildren = $model->getLinkedStudents((int) ($parent['parent_id'] ?? 0));
        $child = $model->getLinkedStudent((int) ($parent['parent_id'] ?? 0));

        return $this->renderPage(
            $model,
            'announcements',
            'Announcements',
            'Stay updated with school notices.',
            [
                'School updates and announcements',
            ],
            [
                'announcement_tbl',
            ],
            [
                'parent' => $parent,
                'linkedChildren' => $linkedChildren,
                'child' => $child,
                'announcements' => $model->getAnnouncements(20),
            ]
        );
    }

    private function renderPage(
        DashboardModel $model,
        string $activeMenu,
        string $title,
        string $purpose,
        array $features,
        array $tables,
        array $datasets = []
    )
    {
        $data = [
            'summary' => $model->getSummary(),
            'activeMenu' => $activeMenu,
            'title' => $title,
            'purpose' => $purpose,
            'features' => $features,
            'tables' => $tables,
            'datasets' => $datasets,
        ];

        return view('Parent/Dashboard/main', $data);
    }
}
