<?php

namespace App\Controllers\Parent_Controller;

use App\Controllers\BaseController;
use App\Models\Parent_Models\DashboardModel;
// Book catalog/reservation and payment/billing logic are student-agnostic
// (keyed by student_id), so the Parent portal reuses them instead of
// duplicating near-identical models.
use App\Models\Student_Models\BookReservationModel;
use App\Models\Student_Models\PaymentBillingModel;

class Home extends BaseController
{
    public function uploadChildPhoto()
    {
        $model    = new DashboardModel();
        $parent   = $model->getParentByUserId((int) session()->get('user_id'));
        $parentId = (int) ($parent['parent_id'] ?? 0);
        $child    = $model->getLinkedStudent($parentId);
        $childId  = (int) ($child['student_id'] ?? 0);

        if ($childId <= 0) {
            return redirect()->to(site_url('parent/dashboard'))->with('error', 'No linked child found.');
        }

        $file = $this->request->getFile('photo');

        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->to(site_url('parent/dashboard'))->with('error', 'No valid file uploaded.');
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext     = strtolower($file->getClientExtension());

        if (! in_array($ext, $allowed, true)) {
            return redirect()->to(site_url('parent/dashboard'))->with('error', 'Only JPG, PNG, and WEBP images are allowed.');
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return redirect()->to(site_url('parent/dashboard'))->with('error', 'Photo must be 2 MB or smaller.');
        }

        $newName = time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $dest    = WRITEPATH . 'uploads/students/';

        if (! is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        $file->move($dest, $newName);

        $model->updateStudentPhoto($childId, 'writable/uploads/students/' . $newName);

        return redirect()->to(site_url('parent/dashboard'))->with('success', 'Photo updated successfully.');
    }

    public function index()
    {
        $model          = new DashboardModel();
        $parent         = $model->getParentByUserId((int) session()->get('user_id'));
        $parentId       = (int) ($parent['parent_id'] ?? 0);
        $linkedChildren = $model->getLinkedStudents($parentId);
        $child          = $this->pickLinkedChild($linkedChildren, (int) $this->request->getGet('child'));
        $childId        = (int) ($child['student_id'] ?? 0);
        $child          = $childId > 0 ? ($model->getStudentFullData($childId) ?? $child) : $child;
        $childGradeLevelId = (int) ($child['grade_level_id'] ?? 0);
        $childSectionId = (int) ($child['section_id'] ?? 0);

        $dashEligibility = $childId > 0 ? $model->getChildEligibility($childId) : null;
        $hasPendingEnrollment = false;
        if ($dashEligibility && ($dashEligibility['next_school_year'] ?? '') !== '') {
            $hasPendingEnrollment = $model->hasPendingEnrollment($childId, $dashEligibility['next_school_year']);
        }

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
                'grades'           => $childId > 0 ? $model->getGradeRows($childId) : [],
                'subjectCount'     => $model->getSubjectCountForGrade($childGradeLevelId),
                'adviserName'      => $childSectionId > 0 ? $model->getSectionAdviser($childSectionId) : null,
                'bookReservations' => $parentId > 0 ? $model->getBookReservations($parentId, 5) : [],
                'announcements'    => $model->getAnnouncements(),
                'eligibility'      => $dashEligibility,
                'hasPendingEnrollment' => $hasPendingEnrollment,
            ]
        );
    }

    public function childInformation()
    {
        $model          = new DashboardModel();
        $parent         = $model->getParentByUserId((int) session()->get('user_id'));
        $parentId       = (int) ($parent['parent_id'] ?? 0);
        $linkedChildren = $model->getLinkedStudents($parentId);
        $child          = $this->pickLinkedChild($linkedChildren, (int) $this->request->getGet('child'));
        $childId        = (int) ($child['student_id'] ?? 0);
        $child          = $childId > 0 ? ($model->getStudentFullData($childId) ?? $child) : $child;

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
        $child = $this->pickLinkedChild($linkedChildren, (int) $this->request->getGet('child'));
        $childId = (int) ($child['student_id'] ?? 0);
        $child = $childId > 0 ? ($model->getStudentFullData($childId) ?? $child) : $child;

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
        $child = $this->pickLinkedChild($linkedChildren, (int) $this->request->getGet('child'));
        $childId = (int) ($child['student_id'] ?? 0);
        $child = $childId > 0 ? ($model->getStudentFullData($childId) ?? $child) : $child;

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
        $child = $this->pickLinkedChild($linkedChildren, (int) $this->request->getGet('child'));
        $childId = (int) ($child['student_id'] ?? 0);
        $child = $childId > 0 ? ($model->getStudentFullData($childId) ?? $child) : $child;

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
        $model          = new DashboardModel();
        $bookModel      = new BookReservationModel();
        $parent         = $model->getParentByUserId((int) session()->get('user_id'));
        $parentId       = (int) ($parent['parent_id'] ?? 0);
        $linkedChildren = $model->getLinkedStudents($parentId);

        $requestedChildId = (int) ($this->request->getGet('child') ?? 0);
        $selectedChild    = $this->pickLinkedChild($linkedChildren, $requestedChildId);
        $childId          = (int) ($selectedChild['student_id'] ?? 0);
        $childGradeLevelId = (int) ($selectedChild['grade_level_id'] ?? 0);

        $gradeLevelId = (int) ($this->request->getGet('grade') ?? 0);

        if ($gradeLevelId > 0 && $gradeLevelId !== $childGradeLevelId) {
            return redirect()
                ->to(site_url('parent/book-reservation') . ($childId > 0 ? '?child=' . $childId : ''))
                ->with('error', "You can only view and reserve books for your child's own grade level.");
        }

        $selectedGrade = $gradeLevelId > 0 ? $bookModel->getGradeLevelById($gradeLevelId) : null;

        return $this->renderPage(
            $model,
            'book-reservation',
            'Book Reservation',
            'Reserve school books for your child and track approval status.',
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
                'parent'           => $parent,
                'linkedChildren'   => $linkedChildren,
                'selectedChild'    => $selectedChild,
                'gradeLevels'      => $bookModel->getGradeLevelSummaries(),
                'selectedGrade'    => $selectedGrade,
                'books'            => $selectedGrade !== null ? $bookModel->getBooksByGrade($gradeLevelId) : [],
                'bookReservations' => $parentId > 0 ? $model->getBookReservations($parentId) : [],
            ]
        );
    }

    public function reserveBookForChild()
    {
        $bookId           = (int) ($this->request->getPost('book_id') ?? 0);
        $gradeLevelId     = (int) ($this->request->getPost('grade_level_id') ?? 0);
        $requestedChildId = (int) ($this->request->getPost('child_id') ?? 0);
        $redirectUrl      = site_url('parent/book-reservation')
            . '?child=' . $requestedChildId
            . ($gradeLevelId > 0 ? '&grade=' . $gradeLevelId : '');

        $model          = new DashboardModel();
        $parent         = $model->getParentByUserId((int) session()->get('user_id'));
        $parentId       = (int) ($parent['parent_id'] ?? 0);
        $linkedChildren = $model->getLinkedStudents($parentId);
        $selectedChild  = $this->pickLinkedChild($linkedChildren, $requestedChildId, false);

        if ($selectedChild === null || $bookId <= 0) {
            return redirect()->to(site_url('parent/book-reservation'))->with('error', 'Unable to process your reservation.');
        }

        $childId           = (int) $selectedChild['student_id'];
        $childGradeLevelId = (int) ($selectedChild['grade_level_id'] ?? 0);

        $bookModel = new BookReservationModel();
        $book      = $bookModel->getBookById($bookId);

        if ($book === null || $childGradeLevelId <= 0 || (int) ($book['grade_level_id'] ?? 0) !== $childGradeLevelId) {
            return redirect()->to($redirectUrl)->with('error', "You can only reserve books for your child's own grade level.");
        }

        $performedBy = (int) (session()->get('user_id') ?? 0);

        $result = $bookModel->reserveBook($childId, $bookId, $performedBy > 0 ? $performedBy : null);

        if (! ($result['ok'] ?? false)) {
            return redirect()->to($redirectUrl)->with('error', (string) ($result['error'] ?? 'Unable to process your reservation.'));
        }

        $reservationId = (int) $result['reservation_id'];
        (new PaymentBillingModel())->syncReservationBillingItem($childId, $reservationId);

        $childName = trim((string) ($selectedChild['first_name'] ?? 'your child'));

        return redirect()->to($redirectUrl)->with('success', "Reservation submitted for {$childName}!");
    }

    public function paymentBilling()
    {
        $model          = new DashboardModel();
        $billingModel   = new PaymentBillingModel();
        $parent         = $model->getParentByUserId((int) session()->get('user_id'));
        $parentId       = (int) ($parent['parent_id'] ?? 0);
        $linkedChildren = $model->getLinkedStudents($parentId);
        $child          = $this->pickLinkedChild($linkedChildren, (int) $this->request->getGet('child'));
        $childId        = (int) ($child['student_id'] ?? 0);
        $child          = $childId > 0 ? ($model->getStudentFullData($childId) ?? $child) : $child;

        $billing   = $childId > 0 ? $billingModel->getBilling($childId) : null;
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
                'parent'          => $parent,
                'linkedChildren'  => $linkedChildren,
                'child'           => $child,
                'summary'         => $summary,
                'categories'      => $billingModel->getCategoryBreakdown($billingId ?: null, $summary['paid_amount']),
                'assessmentItems' => $billingModel->getAssessmentItems($billingId ?: null),
                'installments'    => $billingModel->getInstallments($billingId ?: null),
                'paymentHistory'  => $childId > 0 ? $billingModel->getPaymentHistory($childId) : [],
                'reservationRows' => $childId > 0 ? $billingModel->getReservationFeeRows($childId) : [],
            ]
        );
    }

    public function viewReceipt(int $transactionId)
    {
        $model          = new DashboardModel();
        $billingModel   = new PaymentBillingModel();
        $parent         = $model->getParentByUserId((int) session()->get('user_id'));
        $parentId       = (int) ($parent['parent_id'] ?? 0);
        $linkedChildren = $model->getLinkedStudents($parentId);

        $receipt = null;
        $student = null;
        foreach ($linkedChildren as $candidate) {
            $sid     = (int) ($candidate['student_id'] ?? 0);
            $receipt = $billingModel->getReceiptById($sid, $transactionId);
            if ($receipt !== null) {
                $student = $model->getStudentFullData($sid) ?? $candidate;
                break;
            }
        }

        if ($receipt === null) {
            return redirect()->to(site_url('parent/payment-billing'))->with('error', 'Receipt not found.');
        }

        return view('Parent/Pages/payment_receipt', [
            'receipt' => $receipt,
            'student' => $student,
        ]);
    }

    /**
     * Only ever returns a child from the parent's own guardians_tbl-linked
     * list — a requested id that isn't in $linkedChildren is never trusted.
     */
    private function pickLinkedChild(array $linkedChildren, int $requestedChildId, bool $fallbackToPrimary = true): ?array
    {
        foreach ($linkedChildren as $candidate) {
            if ((int) ($candidate['student_id'] ?? 0) === $requestedChildId) {
                return $candidate;
            }
        }

        if ($fallbackToPrimary && ! empty($linkedChildren)) {
            return $linkedChildren[0];
        }

        return null;
    }

    public function reEnrollment()
    {
        $model = new DashboardModel();
        $parent = $model->getParentByUserId((int) session()->get('user_id'));
        $linkedChildren = $model->getLinkedStudents((int) ($parent['parent_id'] ?? 0));
        $child = $this->pickLinkedChild($linkedChildren, (int) $this->request->getGet('child'));
        $childId = (int) ($child['student_id'] ?? 0);

        if ($childId <= 0) {
            return redirect()->to(base_url('parent/dashboard'))->with('error', 'No child selected.');
        }

        $eligibility = $model->getChildEligibility($childId);
        if (! ($eligibility['eligible'] ?? false)) {
            return redirect()->to(base_url('parent/dashboard'))->with('error', $eligibility['reason'] ?? 'Not eligible for re-enrollment.');
        }

        $reData = $model->getReEnrollmentData($childId);
        if (! $reData) {
            return redirect()->to(base_url('parent/dashboard'))->with('error', 'Unable to load student data.');
        }

        $hasPending = $model->hasPendingEnrollment($childId, $reData['next_school_year']);
        if ($hasPending) {
            return redirect()->to(base_url('parent/dashboard'))->with('info', 'A re-enrollment application is already pending for this school year.');
        }

        return $this->renderPage(
            $model,
            're_enrollment',
            'Re-enrollment',
            'Review and confirm your child\'s information for the new school year.',
            [
                'Re-enrollment',
            ],
            [
                'students_tbl',
                'students_profile_tbl',
                'enrollment_tbl',
            ],
            [
                'parent' => $parent,
                'linkedChildren' => $linkedChildren,
                'child' => $child,
                'reData' => $reData,
            ]
        );
    }

    public function submitReEnrollment()
    {
        $model = new DashboardModel();
        $parent = $model->getParentByUserId((int) session()->get('user_id'));
        $linkedChildren = $model->getLinkedStudents((int) ($parent['parent_id'] ?? 0));
        $child = $this->pickLinkedChild($linkedChildren, (int) $this->request->getPost('child_id'));
        $childId = (int) ($child['student_id'] ?? 0);

        if ($childId <= 0) {
            return redirect()->to(base_url('parent/dashboard'))->with('error', 'No child selected.');
        }

        $reData = $model->getReEnrollmentData($childId);
        if (! $reData) {
            return redirect()->to(base_url('parent/dashboard'))->with('error', 'Unable to load student data.');
        }

        $certified = (string) $this->request->getPost('certified');
        if ($certified !== '1') {
            return redirect()->to(base_url('parent/re-enrollment?child=' . $childId))
                ->withInput()
                ->with('error', 'You must certify that the information is true and correct.');
        }

        $updates = [
            'address' => trim((string) $this->request->getPost('address')),
            'contact_number' => trim((string) $this->request->getPost('contact_number')),
            'email' => trim((string) $this->request->getPost('email')),
        ];

        $result = $model->createReEnrollment(
            $childId,
            $reData['next_school_year'],
            (int) $reData['next_grade_id'],
            $updates
        );

        if (! ($result['success'] ?? false)) {
            return redirect()->to(base_url('parent/re-enrollment?child=' . $childId))
                ->withInput()
                ->with('error', $result['message'] ?? 'Unable to submit re-enrollment.');
        }

        return redirect()->to(base_url('parent/re-enrollment/confirmation/' . $result['enrollment_id']))
            ->with('success', 'Re-enrollment submitted successfully.');
    }

    public function reEnrollmentConfirmation(int $enrollmentId)
    {
        $model = new DashboardModel();
        $parent = $model->getParentByUserId((int) session()->get('user_id'));
        $linkedChildren = $model->getLinkedStudents((int) ($parent['parent_id'] ?? 0));
        $child = $this->pickLinkedChild($linkedChildren, (int) $this->request->getGet('child'));

        $enrollment = $model->getEnrollmentStatus($enrollmentId);
        if (! $enrollment) {
            return redirect()->to(base_url('parent/dashboard'))->with('error', 'Enrollment record not found.');
        }

        return $this->renderPage(
            $model,
            're_enrollment_confirmation',
            'Enrollment Confirmation',
            'Your re-enrollment application has been submitted.',
            [
                'Enrollment Confirmation',
            ],
            [
                'enrollment_tbl',
            ],
            [
                'parent' => $parent,
                'linkedChildren' => $linkedChildren,
                'child' => $child,
                'enrollment' => $enrollment,
            ]
        );
    }

    public function announcements()
    {
        $model = new DashboardModel();
        $parent = $model->getParentByUserId((int) session()->get('user_id'));
        $linkedChildren = $model->getLinkedStudents((int) ($parent['parent_id'] ?? 0));
        $child = $this->pickLinkedChild($linkedChildren, (int) $this->request->getGet('child'));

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
