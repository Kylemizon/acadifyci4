<?php

namespace App\Controllers\Student_Controller;

use App\Controllers\BaseController;
use App\Models\Student_Models\DashboardModel;

class Home extends BaseController
{
    public function index()
    {
        $model = new DashboardModel();
        $student = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);

        return $this->renderPage(
            $model,
            'dashboard',
            'Dashboard',
            'Overview of student information.',
            [
                'Name and Grade/Section',
                'Enrollment Status',
                'Recent Announcements',
                'Attendance Summary',
            ],
            [
                'students_tbl',
                'enrollment_tbl',
                'attendance_tbl',
                'announcement_tbl',
            ],
            [
                'student' => $student,
                'enrollment' => $studentId > 0 ? $model->getLatestEnrollment($studentId) : null,
                'attendanceSummary' => $studentId > 0 ? $model->getAttendanceSummary($studentId) : [],
                'announcements' => $model->getAnnouncements(),
            ]
        );
    }

    public function profile()
    {
        $model = new DashboardModel();
        $student = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);

        return $this->renderPage(
            $model,
            'profile',
            'My Profile',
            'View personal information.',
            [
                'Full Name',
                'LRN',
                'Birthdate',
                'Address',
                'Parent Information',
            ],
            [
                'students_tbl',
                'students_profile_tbl',
                'parents_tbl',
            ],
            [
                'student' => $student,
                'profile' => $studentId > 0 ? $model->getStudentProfile($studentId) : null,
                'credentials' => $studentId > 0 ? $model->getCredentialStatus($studentId) : null,
                'profileErrors' => session()->getFlashdata('profileErrors') ?? [],
            ]
        );
    }

    public function updateProfile()
    {
        $rules = [
            'first_name' => 'required|min_length[2]|max_length[50]',
            'mid_name' => 'permit_empty|max_length[255]',
            'last_name' => 'required|min_length[2]|max_length[50]',
            'lrn' => 'permit_empty|max_length[20]',
            'nickname' => 'permit_empty|max_length[50]',
            'birth_date' => 'permit_empty|valid_date[Y-m-d]',
            'birth_place' => 'permit_empty|max_length[100]',
            'gender' => 'permit_empty|in_list[Male,Female]',
            'religion' => 'permit_empty|max_length[50]',
            'address' => 'permit_empty|max_length[255]',
            'father_name' => 'permit_empty|max_length[100]',
            'mother_name' => 'permit_empty|max_length[100]',
            'guardian_name' => 'permit_empty|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('student/profile'))
                ->withInput()
                ->with('profileErrors', $this->validator->getErrors())
                ->with('error', 'Please fix the highlighted profile fields.');
        }

        $studentData = [
            'first_name' => trim((string) $this->request->getPost('first_name')),
            'mid_name' => trim((string) $this->request->getPost('mid_name')),
            'last_name' => trim((string) $this->request->getPost('last_name')),
        ];

        $profileData = [
            'lrn' => trim((string) $this->request->getPost('lrn')),
            'nickname' => trim((string) $this->request->getPost('nickname')),
            'birth_date' => trim((string) $this->request->getPost('birth_date')),
            'birth_place' => trim((string) $this->request->getPost('birth_place')),
            'gender' => trim((string) $this->request->getPost('gender')),
            'religion' => trim((string) $this->request->getPost('religion')),
            'address' => trim((string) $this->request->getPost('address')),
            'father_name' => trim((string) $this->request->getPost('father_name')),
            'mother_name' => trim((string) $this->request->getPost('mother_name')),
            'guardian_name' => trim((string) $this->request->getPost('guardian_name')),
        ];

        $credentialsData = [
            'birth_certificate' => $this->request->getPost('birth_certificate') ? 1 : 0,
            'sf10' => $this->request->getPost('sf10') ? 1 : 0,
            'sf9' => $this->request->getPost('sf9') ? 1 : 0,
        ];

        $model = new DashboardModel();
        $ok = $model->updateStudentProfile((int) session()->get('user_id'), $studentData, $profileData, $credentialsData);

        if (! $ok) {
            return redirect()->to(site_url('student/profile'))
                ->withInput()
                ->with('error', 'Unable to update profile right now. Please try again.');
        }

        return redirect()->to(site_url('student/profile'))
            ->with('success', 'Profile updated successfully.');
    }

    public function enrollment()
    {
        $model = new DashboardModel();
        $student = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);

        return $this->renderPage(
            $model,
            'enrollment',
            'Enrollment',
            'Submit or view enrollment requests.',
            [
                'Fill-up Enrollment Form',
                'Upload requirements',
                'View status (Pending/Approved)',
            ],
            [
                'enrollment_tbl',
                'student_credentials_tbl',
            ],
            [
                'student' => $student,
                'enrollment' => $studentId > 0 ? $model->getLatestEnrollment($studentId) : null,
                'credentials' => $studentId > 0 ? $model->getCredentialStatus($studentId) : null,
            ]
        );
    }

    public function grades()
    {
        $model = new DashboardModel();
        $student = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);

        return $this->renderPage(
            $model,
            'grades',
            'Grades',
            'View academic performance.',
            [
                'Subjects',
                'Quarterly Grades',
            ],
            [
                'students_grade_tbl',
                'subjects_tbl',
            ],
            [
                'student' => $student,
                'grades' => $studentId > 0 ? $model->getGradeRows($studentId) : [],
            ]
        );
    }

    public function attendance()
    {
        $model = new DashboardModel();
        $student = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);

        return $this->renderPage(
            $model,
            'attendance',
            'Attendance',
            'Monitor attendance records.',
            [
                'Date',
                'Status (Present, Absent, Late)',
            ],
            [
                'attendance_tbl',
            ],
            [
                'student' => $student,
                'attendanceSummary' => $studentId > 0 ? $model->getAttendanceSummary($studentId) : [],
                'attendanceRows' => $studentId > 0 ? $model->getAttendanceRows($studentId) : [],
            ]
        );
    }

    public function bookReservation()
    {
        $model = new DashboardModel();
        $student = $model->getStudentByUserId((int) session()->get('user_id'));

        return $this->renderPage(
            $model,
            'book-reservation',
            'Book Reservation',
            'Reserve school books and monitor reservation status.',
            [
                'View available books',
                'Reserve books',
                'Track reservation status',
            ],
            [
                'books_tbl',
                'books_reservation_tbl',
                'book_reservation_items_tbl',
            ],
            [
                'student' => $student,
            ]
        );
    }

    public function announcements()
    {
        $model = new DashboardModel();
        $student = $model->getStudentByUserId((int) session()->get('user_id'));

        return $this->renderPage(
            $model,
            'announcements',
            'Announcements',
            'View school updates and notices.',
            [
                'Latest school announcements',
            ],
            [
                'announcement_tbl',
            ],
            [
                'student' => $student,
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

        return view('Student/Dashboard/main', $data);
    }
}
