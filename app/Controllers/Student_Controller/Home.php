<?php

namespace App\Controllers\Student_Controller;

use App\Controllers\BaseController;
use App\Models\Student_Models\AnnouncementsModel;
use App\Models\Student_Models\BookReservationModel;
use App\Models\Student_Models\DashboardModel;
use App\Models\Student_Models\PaymentBillingModel;

class Home extends BaseController
{
    public function index()
    {
        $model = new DashboardModel();
        $student = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);
        $studentGradeLevelId = (int) ($student['grade_level_id'] ?? 0);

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
                'student'          => $student,
                'profile'          => $studentId > 0 ? $model->getStudentProfile($studentId) : [],
                'credentials'      => $studentId > 0 ? $model->getCredentialStatus($studentId) : null,
                'credentialFiles'  => $studentId > 0 ? $model->getCredentialFiles($studentId) : [],
                'enrollment'       => $studentId > 0 ? $model->getLatestEnrollment($studentId) : null,
                'attendanceSummary'=> $studentId > 0 ? $model->getAttendanceSummary($studentId) : [],
                'announcements'    => $model->getAnnouncements(),
                'grades'           => $studentId > 0 ? $model->getGradeRows($studentId) : [],
                'subjectCount'     => $model->getSubjectCountForGrade($studentGradeLevelId),
                'reservationCount' => $studentId > 0 ? (new BookReservationModel())->getActiveReservationCountForStudent($studentId) : 0,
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
                'student'      => $student,
                'profile'      => $studentId > 0 ? $model->getStudentProfile($studentId) : null,
                'credentials'  => $studentId > 0 ? $model->getCredentialStatus($studentId) : null,
                'guardians'    => $studentId > 0 ? $model->getGuardians($studentId) : [],
                'profileErrors' => session()->getFlashdata('profileErrors') ?? [],
            ]
        );
    }

    public function updateProfile()
    {
        $rules = [
            'first_name'         => 'required|min_length[2]|max_length[50]',
            'mid_name'           => 'permit_empty|max_length[255]',
            'last_name'          => 'required|min_length[2]|max_length[50]',
            'lrn'                => 'permit_empty|max_length[20]',
            'nickname'           => 'permit_empty|max_length[50]',
            'student_type'       => 'permit_empty|in_list[New,Old]',
            'four_ps_member'     => 'permit_empty|in_list[Yes,No]',
            'birth_date'         => 'permit_empty|valid_date[Y-m-d]',
            'birth_place'        => 'permit_empty|max_length[100]',
            'gender'             => 'permit_empty|in_list[Male,Female]',
            'religion'           => 'permit_empty|max_length[50]',
            'address'            => 'permit_empty|max_length[255]',
            'last_school_attended' => 'permit_empty|max_length[150]',
            'last_school_year'   => 'permit_empty|max_length[20]',
            'general_average'    => 'permit_empty|decimal',
            'father_name'        => 'permit_empty|max_length[100]',
            'father_occupation'  => 'permit_empty|max_length[100]',
            'father_contact'     => 'permit_empty|max_length[20]',
            'mother_name'        => 'permit_empty|max_length[100]',
            'mother_occupation'  => 'permit_empty|max_length[100]',
            'mother_contact'     => 'permit_empty|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('student/profile'))
                ->withInput()
                ->with('profileErrors', $this->validator->getErrors())
                ->with('error', 'Please fix the highlighted profile fields.');
        }

        $p = fn(string $k) => trim((string) $this->request->getPost($k));

        $studentData = [
            'first_name' => $p('first_name'),
            'mid_name'   => $p('mid_name'),
            'last_name'  => $p('last_name'),
        ];

        $profileData = [
            'lrn'                  => $p('lrn'),
            'nickname'             => $p('nickname'),
            'student_type'         => $p('student_type') ?: null,
            'four_ps_member'       => $p('four_ps_member') ?: null,
            'birth_date'           => $p('birth_date') ?: null,
            'birth_place'          => $p('birth_place'),
            'gender'               => $p('gender') ?: null,
            'religion'             => $p('religion'),
            'address'              => $p('address'),
            'last_school_attended' => $p('last_school_attended'),
            'last_school_year'     => $p('last_school_year'),
            'general_average'      => $p('general_average') !== '' ? (float) $p('general_average') : null,
            'father_name'          => $p('father_name'),
            'father_occupation'    => $p('father_occupation'),
            'father_contact'       => $p('father_contact'),
            'mother_name'          => $p('mother_name'),
            'mother_occupation'    => $p('mother_occupation'),
            'mother_contact'       => $p('mother_contact'),
        ];

        $chk = fn(string $k) => $this->request->getPost($k) ? 1 : 0;
        $credentialsData = [
            'birth_certificate'           => $chk('birth_certificate'),
            'municipal_birth_certificate' => $chk('municipal_birth_certificate'),
            'sf10'                        => $chk('sf10'),
            'sf9'                         => $chk('sf9'),
            'diploma'                     => $chk('diploma'),
            'good_moral'                  => $chk('good_moral'),
            'form_138'                    => $chk('form_138'),
            'for_grade1_ecd'              => $chk('for_grade1_ecd'),
            'for_grade1_sf9'              => $chk('for_grade1_sf9'),
            'for_grade1_sf10'             => $chk('for_grade1_sf10'),
            'for_grade1_diploma'          => $chk('for_grade1_diploma'),
            'for_grade1_birth_certificate' => $chk('for_grade1_birth_certificate'),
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
        $bookModel = new BookReservationModel();
        $student = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);
        $studentGradeLevelId = (int) ($student['grade_level_id'] ?? 0);

        $gradeLevelId = (int) ($this->request->getGet('grade') ?? 0);

        if ($gradeLevelId > 0 && $gradeLevelId !== $studentGradeLevelId) {
            return redirect()->to(site_url('student/book-reservation'))
                ->with('error', 'You can only view and reserve books for your own grade level.');
        }

        $selectedGrade = $gradeLevelId > 0 ? $bookModel->getGradeLevelById($gradeLevelId) : null;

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
                'gradeLevels' => $bookModel->getGradeLevelSummaries(),
                'selectedGrade' => $selectedGrade,
                'books' => $selectedGrade !== null ? $bookModel->getBooksByGrade($gradeLevelId) : [],
                'myReservations' => $studentId > 0 ? $bookModel->getMyReservations($studentId) : [],
            ]
        );
    }

    public function reserveBook()
    {
        $bookId = (int) ($this->request->getPost('book_id') ?? 0);
        $gradeLevelId = (int) ($this->request->getPost('grade_level_id') ?? 0);
        $redirectUrl = site_url('student/book-reservation') . ($gradeLevelId > 0 ? '?grade=' . $gradeLevelId : '');

        $model = new DashboardModel();
        $student = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);
        $studentGradeLevelId = (int) ($student['grade_level_id'] ?? 0);

        if ($studentId <= 0 || $bookId <= 0) {
            return redirect()->to($redirectUrl)->with('error', 'Unable to process your reservation.');
        }

        $bookModel = new BookReservationModel();
        $book = $bookModel->getBookById($bookId);

        if ($book === null || $studentGradeLevelId <= 0 || (int) ($book['grade_level_id'] ?? 0) !== $studentGradeLevelId) {
            return redirect()->to($redirectUrl)->with('error', 'You can only reserve books for your own grade level.');
        }

        $performedBy = (int) (session()->get('user_id') ?? 0);

        $result = $bookModel->reserveBook($studentId, $bookId, $performedBy > 0 ? $performedBy : null);

        if (! ($result['ok'] ?? false)) {
            return redirect()->to($redirectUrl)->with('error', (string) ($result['error'] ?? 'Unable to process your reservation.'));
        }

        $reservationId = (int) $result['reservation_id'];
        (new PaymentBillingModel())->syncReservationBillingItem($studentId, $reservationId);

        return redirect()->to($redirectUrl)->with('success', 'Reservation Successful! Your reservation has been submitted.');
    }

    public function announcements()
    {
        $model = new DashboardModel();
        $student = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);

        $announcementsModel = new AnnouncementsModel();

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
                'announcement_reads_tbl',
            ],
            [
                'student' => $student,
                'announcements' => $announcementsModel->getForStudent($studentId),
            ]
        );
    }

    public function announcementDetail(int $announcementId)
    {
        $model = new DashboardModel();
        $student = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);

        $announcementsModel = new AnnouncementsModel();
        $announcement = $announcementsModel->getDetailForStudent($announcementId, $studentId);

        if ($announcement === null) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Announcement not found.']);
        }

        $announcementsModel->markRead($studentId, $announcementId);

        $attachmentUrl = null;
        if (trim((string) ($announcement['attachment_path'] ?? '')) !== '') {
            $attachmentUrl = site_url('student/announcements/attachment/' . $announcementId);
        }

        $postedDate = (string) ($announcement['posted_date'] ?? '');
        $postedTimestamp = $postedDate !== '' ? strtotime($postedDate) : false;

        return $this->response->setJSON([
            'announcement_id' => (int) $announcement['announcement_id'],
            'title' => (string) ($announcement['title'] ?? ''),
            'message' => (string) ($announcement['message'] ?? ''),
            'category' => (string) ($announcement['category'] ?? 'General'),
            'posted_by_username' => (string) ($announcement['posted_by_username'] ?? 'System'),
            'posted_date' => $postedDate,
            'posted_date_display' => $postedTimestamp !== false ? date('F j, Y \a\t g:i A', $postedTimestamp) : $postedDate,
            'attachment_name' => trim((string) ($announcement['attachment_name'] ?? '')) !== ''
                ? $announcement['attachment_name']
                : basename((string) ($announcement['attachment_path'] ?? '')),
            'attachment_url' => $attachmentUrl,
        ]);
    }

    public function announcementAttachment(int $announcementId)
    {
        $model = new DashboardModel();
        $student = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);

        $announcementsModel = new AnnouncementsModel();
        $announcement = $announcementsModel->getDetailForStudent($announcementId, $studentId);

        $relativePath = trim((string) ($announcement['attachment_path'] ?? ''));
        if ($announcement === null || $relativePath === '' || ! str_starts_with($relativePath, 'writable/uploads/announcements/')) {
            return $this->response->setStatusCode(404)->setBody('Attachment not found.');
        }

        $absolutePath = FCPATH . ltrim($relativePath, '/\\');
        $resolvedPath = realpath($absolutePath);
        $uploadRoot = realpath(WRITEPATH . 'uploads/announcements');

        if ($resolvedPath === false || $uploadRoot === false || ! str_starts_with($resolvedPath, $uploadRoot) || ! is_file($resolvedPath)) {
            return $this->response->setStatusCode(404)->setBody('Attachment not found.');
        }

        $mimeType = $this->detectAttachmentMimeType($resolvedPath);
        $fileName = trim((string) ($announcement['attachment_name'] ?? '')) !== ''
            ? (string) $announcement['attachment_name']
            : basename($resolvedPath);

        return $this->response
            ->setHeader('Content-Type', $mimeType)
            ->setHeader('Content-Disposition', 'inline; filename="' . $fileName . '"')
            ->setBody((string) file_get_contents($resolvedPath));
    }

    private function detectAttachmentMimeType(string $filePath): string
    {
        if (function_exists('mime_content_type')) {
            $mimeType = (string) mime_content_type($filePath);
            if ($mimeType !== '') {
                return $mimeType;
            }
        }

        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $mimeType = (string) finfo_file($finfo, $filePath);
                finfo_close($finfo);

                if ($mimeType !== '') {
                    return $mimeType;
                }
            }
        }

        $extension = strtolower((string) pathinfo($filePath, PATHINFO_EXTENSION));
        $fallbackMap = [
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'txt' => 'text/plain',
            'csv' => 'text/csv',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'zip' => 'application/zip',
        ];

        return $fallbackMap[$extension] ?? 'application/octet-stream';
    }

    public function uploadPhoto()
    {
        $model     = new DashboardModel();
        $student   = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);

        if ($studentId <= 0) {
            return redirect()->to(site_url('student/dashboard'))->with('error', 'Student record not found.');
        }

        $file = $this->request->getFile('photo');

        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->to(site_url('student/dashboard'))->with('error', 'No valid file uploaded.');
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext     = strtolower($file->getClientExtension());

        if (! in_array($ext, $allowed, true)) {
            return redirect()->to(site_url('student/dashboard'))->with('error', 'Only JPG, PNG, and WEBP images are allowed.');
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return redirect()->to(site_url('student/dashboard'))->with('error', 'Photo must be 2 MB or smaller.');
        }

        $newName = time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $dest    = WRITEPATH . 'uploads/students/';

        if (! is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        $file->move($dest, $newName);

        $model->updateStudentPhoto($studentId, 'writable/uploads/students/' . $newName);

        return redirect()->to(site_url('student/dashboard'))->with('success', 'Photo updated successfully.');
    }

    public function uploadCredential()
    {
        $model     = new DashboardModel();
        $student   = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);

        if ($studentId <= 0) {
            return redirect()->to(site_url('student/dashboard'))->with('error', 'Student record not found.');
        }

        $validKeys = [
            'birth_certificate', 'municipal_birth_certificate', 'sf10', 'sf9', 'diploma',
            'good_moral', 'form_138', 'for_grade1_ecd', 'for_grade1_sf9', 'for_grade1_sf10',
            'for_grade1_diploma', 'for_grade1_birth_certificate',
        ];

        $key = (string) $this->request->getPost('credential_key');
        if (! in_array($key, $validKeys, true)) {
            return redirect()->to(site_url('student/dashboard'))->with('error', 'Invalid credential type.');
        }

        $file = $this->request->getFile('credential_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->to(site_url('student/dashboard'))->with('error', 'No valid file uploaded.');
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
        $ext     = strtolower($file->getClientExtension());
        if (! in_array($ext, $allowed, true)) {
            return redirect()->to(site_url('student/dashboard'))->with('error', 'Only JPG, PNG, WEBP, or PDF files are allowed.');
        }

        if ($file->getSize() > 5 * 1024 * 1024) {
            return redirect()->to(site_url('student/dashboard'))->with('error', 'File must be 5 MB or smaller.');
        }

        $dest = WRITEPATH . 'uploads/credentials/' . $studentId . '/';
        if (! is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        // Remove old file for this credential key (any extension)
        foreach ((array) glob($dest . $key . '.*') as $old) {
            @unlink((string) $old);
        }

        $file->move($dest, $key . '.' . $ext);

        $model->setCredential($studentId, $key, 1);

        return redirect()->to(site_url('student/dashboard'))->with('success', 'Document uploaded successfully.');
    }

    public function credentialFile(string $key)
    {
        $safeName  = basename($key);
        $model     = new DashboardModel();
        $student   = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId = (int) ($student['student_id'] ?? 0);

        if ($studentId <= 0) {
            return $this->response->setStatusCode(403);
        }

        $dir     = WRITEPATH . 'uploads/credentials/' . $studentId . '/';
        $matches = (array) glob($dir . $safeName . '.*');

        if (empty($matches)) {
            return $this->response->setStatusCode(404);
        }

        $path = (string) $matches[0];
        $ext  = strtolower((string) pathinfo($path, PATHINFO_EXTENSION));
        $mimes = [
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'webp' => 'image/webp',
            'pdf'  => 'application/pdf',
        ];

        if (! isset($mimes[$ext])) {
            return $this->response->setStatusCode(404);
        }

        return $this->response
            ->setHeader('Cache-Control', 'private, max-age=3600')
            ->setContentType($mimes[$ext])
            ->setBody((string) file_get_contents($path));
    }

    public function photo(string $fileName)
    {
        $safeName = basename($fileName);

        if ($safeName !== $fileName) {
            return $this->response->setStatusCode(404);
        }

        $ext = strtolower((string) pathinfo($safeName, PATHINFO_EXTENSION));
        $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];

        if (! isset($allowed[$ext])) {
            return $this->response->setStatusCode(404);
        }

        $path = WRITEPATH . 'uploads/students/' . $safeName;

        if (! is_file($path)) {
            return $this->response->setStatusCode(404);
        }

        return $this->response
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setContentType($allowed[$ext])
            ->setBody((string) file_get_contents($path));
    }

    public function paymentBilling()
    {
        $model        = new DashboardModel();
        $billingModel = new PaymentBillingModel();
        $student      = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId    = (int) ($student['student_id'] ?? 0);

        $billing   = $studentId > 0 ? $billingModel->getBilling($studentId) : null;
        $billingId = (int) ($billing['billing_id'] ?? 0);
        $summary   = $billingModel->getBillingSummary($billing);

        return $this->renderPage(
            $model,
            'payment-billing',
            'Payment & Billing',
            'View your tuition, miscellaneous fees, and book reservation billing status.',
            [
                'View billing summary',
                'Track payment history',
            ],
            [
                'student_billing_tbl',
                'billing_items_tbl',
                'billing_installments_tbl',
                'payment_transactions_tbl',
            ],
            [
                'student'         => $student,
                'summary'         => $summary,
                'categories'      => $billingModel->getCategoryBreakdown($billingId ?: null, $summary['paid_amount']),
                'assessmentItems' => $billingModel->getAssessmentItems($billingId ?: null),
                'installments'    => $billingModel->getInstallments($billingId ?: null),
                'paymentHistory'  => $studentId > 0 ? $billingModel->getPaymentHistory($studentId) : [],
                'reservationRows' => $studentId > 0 ? $billingModel->getReservationFeeRows($studentId) : [],
            ]
        );
    }

    public function viewReceipt(int $transactionId)
    {
        $model        = new DashboardModel();
        $billingModel = new PaymentBillingModel();
        $student      = $model->getStudentByUserId((int) session()->get('user_id'));
        $studentId    = (int) ($student['student_id'] ?? 0);

        $receipt = $studentId > 0 ? $billingModel->getReceiptById($studentId, $transactionId) : null;

        if ($receipt === null) {
            return redirect()->to(site_url('student/payment-billing'))->with('error', 'Receipt not found.');
        }

        return view('Student/Pages/payment_receipt', [
            'receipt' => $receipt,
            'student' => $student,
        ]);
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
