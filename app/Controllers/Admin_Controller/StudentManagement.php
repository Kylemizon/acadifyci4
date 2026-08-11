<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\StudentManagementModel;

class StudentManagement extends BaseController
{
    private const ALLOWED_PHOTO_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];
    private const ALLOWED_REQUIREMENT_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
    private const REQUIREMENT_CODES = [
        'birth_certificate',
        'municipal_birth_certificate',
        'sf10',
        'sf9',
        'diploma',
        'good_moral',
        'form_138',
        'for_grade1_ecd',
        'for_grade1_sf9',
        'for_grade1_sf10',
        'for_grade1_diploma',
        'for_grade1_birth_certificate',
        'id_picture',
    ];

    public function index()
    {
        $model = new StudentManagementModel();

        $studentTab = trim((string) $this->request->getGet('student_tab'));
        $statusFilter = trim((string) $this->request->getGet('status'));

        if ($studentTab === 'graduated' && $statusFilter === '') {
            $statusFilter = 'Graduated';
        }

        $filters = [
            'search' => trim((string) $this->request->getGet('q')),
            'status' => $statusFilter,
            'grade' => (int) ($this->request->getGet('grade') ?? 0),
            'section' => (int) ($this->request->getGet('section') ?? 0),
        ];

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Student Management/index', [
                'title' => 'Student List',
                'subtitle' => 'Manage students, profiles, and enrollment status.',
                'students' => $model->getStudentList($filters),
                'graduatedTotal' => $model->getGraduatedTotal(),
                'gradeLevels' => $model->getGradeLevels(),
                'sections' => $model->getSections(),
                'filters' => $filters,
            ])
            . view('Admin/Templates/footer');
    }

    public function profile(int $studentId)
    {
        if ($studentId <= 0) {
            return redirect()->to(base_url('admin/student-management'))->with('error', 'Invalid student selected.');
        }

        $model = new StudentManagementModel();
        $studentProfile = $model->getStudentProfile($studentId);

        if (! $studentProfile) {
            return redirect()->to(base_url('admin/student-management'))->with('error', 'Student profile not found.');
        }

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Student Management/view_profile', [
                'title' => 'Student Profile',
                'studentProfile' => $studentProfile,
                'gradeLevels' => $model->getGradeLevels(),
                'sections' => $model->getSections(),
            ])
            . view('Admin/Templates/footer');
    }

    public function graduates()
    {
        $model = new StudentManagementModel();

        $filters = [
            'search' => trim((string) $this->request->getGet('q')),
            'status' => 'Graduated',
            'grade' => (int) ($this->request->getGet('grade') ?? 0),
            'section' => (int) ($this->request->getGet('section') ?? 0),
        ];

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Student Management/graduates', [
                'title' => 'Graduated Students',
                'subtitle' => 'View students transferred to the graduates records.',
                'graduates' => $model->getStudentList($filters),
                'gradeLevels' => $model->getGradeLevels(),
                'sections' => $model->getSections(),
                'filters' => $filters,
            ])
            . view('Admin/Templates/footer');
    }

    public function updateAcademicStatus(int $studentId)
    {
        $academicStatus = (string) $this->request->getPost('academic_status');
        $model = new StudentManagementModel();
        $result = $model->updateAcademicStatus($studentId, $academicStatus);

        return redirect()->to(base_url('admin/student-management'))
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function store()
    {
        if (! $this->validate($this->getValidationRules(false))) {
            return redirect()->to(base_url('admin/student-management'))
                ->withInput()
                ->with('form_errors', $this->validator->getErrors())
                ->with('form_mode', 'create');
        }

        $model = new StudentManagementModel();
        [$studentData, $profileData, $email, , $guardianData] = $this->mapRequestToData();

        if ($model->studentNoExistsForOther((string) $studentData['student_no'], 0)) {
            return redirect()->to(base_url('admin/student-management'))
                ->withInput()
                ->with('error', 'Student ID already exists.');
        }

        if (! $model->sectionMatchesGrade((int) $studentData['section_id'], (int) $studentData['grade_level_id'])) {
            return redirect()->to(base_url('admin/student-management'))
                ->withInput()
                ->with('error', 'Selected section does not belong to the selected grade level.');
        }

        if (! $model->createStudentRecord($studentData, $profileData, $email, $guardianData)) {
            return redirect()->to(base_url('admin/student-management'))
                ->withInput()
                ->with('error', 'Unable to add student. Please try again.');
        }

        return redirect()->to(base_url('admin/student-management'))
            ->with('success', 'Student added successfully.');
    }

    public function update(int $studentId)
    {
        if ($studentId <= 0) {
            return redirect()->to(base_url('admin/student-management'))->with('error', 'Invalid student selected.');
        }

        if (! $this->validate($this->getValidationRules(true))) {
            return redirect()->to(base_url('admin/student-management/view/' . $studentId))
                ->withInput()
                ->with('error', 'Please check the form fields and try again.');
        }

        $model = new StudentManagementModel();
        $existingProfile = $model->getStudentProfile($studentId);

        if (! $existingProfile) {
            return redirect()->to(base_url('admin/student-management'))->with('error', 'Student profile not found.');
        }

        [$studentData, $profileData, $email, $credentialData, $guardianData] = $this->mapRequestToData();

        [$photoPath, $photoError] = $this->handleStudentPhotoUpload((string) ($existingProfile['photo'] ?? ''));

        if ($photoError !== null) {
            return redirect()->to(base_url('admin/student-management/view/' . $studentId))
                ->withInput()
                ->with('error', $photoError);
        }

        if ($photoPath !== null) {
            $profileData['photo'] = $photoPath;
        }

        if ($model->studentNoExistsForOther((string) $studentData['student_no'], $studentId)) {
            return redirect()->to(base_url('admin/student-management/view/' . $studentId))
                ->withInput()
                ->with('error', 'Student ID already exists.');
        }

        if ($model->emailExistsForOther($email, $studentId)) {
            return redirect()->to(base_url('admin/student-management/view/' . $studentId))
                ->withInput()
                ->with('error', 'Email already exists for another account.');
        }

        if (! $model->sectionMatchesGrade((int) $studentData['section_id'], (int) $studentData['grade_level_id'])) {
            return redirect()->to(base_url('admin/student-management/view/' . $studentId))
                ->withInput()
                ->with('error', 'Selected section does not belong to the selected grade level.');
        }

        if (! $model->updateStudentRecord($studentId, $studentData, $profileData, $email, $credentialData, $guardianData)) {
            return redirect()->to(base_url('admin/student-management/view/' . $studentId))
                ->withInput()
                ->with('error', 'Unable to update student. Please try again.');
        }

        return redirect()->to(base_url('admin/student-management/view/' . $studentId))
            ->with('success', 'Student profile updated successfully.');
    }

    public function delete(int $studentId)
    {
        if ($studentId <= 0) {
            return redirect()->to(base_url('admin/student-management'))->with('error', 'Invalid student selected.');
        }

        $model = new StudentManagementModel();

        if (! $model->deleteStudentRecord($studentId)) {
            return redirect()->to(base_url('admin/student-management'))
                ->with('error', 'Unable to delete student.');
        }

        return redirect()->to(base_url('admin/student-management'))
            ->with('success', 'Student deleted successfully.');
    }

    public function promote(int $studentId)
    {
        if ($studentId <= 0) {
            return redirect()->to(base_url('admin/student-management'))->with('error', 'Invalid student selected.');
        }

        $model = new StudentManagementModel();
        $result = $model->promoteStudent($studentId);

        if (! ($result['success'] ?? false)) {
            return redirect()->to(base_url('admin/student-management/view/' . $studentId))
                ->with('error', (string) ($result['message'] ?? 'Unable to promote student.'));
        }

        return redirect()->to(base_url('admin/student-management/view/' . $studentId))
            ->with('success', (string) ($result['message'] ?? 'Student promoted successfully.'));
    }

    public function graduate(int $studentId)
    {
        if ($studentId <= 0) {
            return redirect()->to(base_url('admin/student-management'))->with('error', 'Invalid student selected.');
        }

        $model = new StudentManagementModel();
        $result = $model->markStudentAsGraduated($studentId);

        if (! ($result['success'] ?? false)) {
            return redirect()->to(base_url('admin/student-management/view/' . $studentId))
                ->with('error', (string) ($result['message'] ?? 'Unable to mark student as graduated.'));
        }

        return redirect()->to(base_url('admin/student-management/view/' . $studentId))
            ->with('success', (string) ($result['message'] ?? 'Student marked as Graduated.'));
    }

    public function uploadRequirement(int $studentId)
    {
        $redirectTo = base_url('admin/student-management/view/' . $studentId . '#studentTabDocuments');

        if ($studentId <= 0) {
            return redirect()->to(base_url('admin/student-management'))->with('error', 'Invalid student selected.');
        }

        $requirementCode = trim((string) $this->request->getPost('requirement_code'));

        if (! in_array($requirementCode, self::REQUIREMENT_CODES, true)) {
            return redirect()->to($redirectTo)->with('error', 'Invalid requirement selected.');
        }

        $file = $this->request->getFile('requirement_file');

        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return redirect()->to($redirectTo)->with('error', 'Please choose a file to upload.');
        }

        if (! $file->isValid() || $file->hasMoved()) {
            return redirect()->to($redirectTo)->with('error', 'Unable to upload file. Please try again.');
        }

        $extension = strtolower((string) $file->getExtension());
        $model = new StudentManagementModel();

        if ($requirementCode === 'id_picture') {
            if (! in_array($extension, self::ALLOWED_PHOTO_EXTENSIONS, true)) {
                return redirect()->to($redirectTo)->with('error', 'ID Picture must be a JPG, JPEG, PNG, or WEBP file.');
            }

            $existingProfile = $model->getStudentProfile($studentId);
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/students', $newName);

            $this->deleteStudentPhotoIfExists((string) ($existingProfile['photo'] ?? ''));

            if (! $model->updateStudentPhoto($studentId, 'writable/uploads/students/' . $newName)) {
                return redirect()->to($redirectTo)->with('error', 'Unable to save the uploaded photo. Please try again.');
            }

            return redirect()->to($redirectTo)->with('success', 'Photo uploaded successfully.');
        }

        if (! in_array($extension, self::ALLOWED_REQUIREMENT_EXTENSIONS, true)) {
            return redirect()->to($redirectTo)->with('error', 'File must be JPG, JPEG, PNG, WEBP, or PDF.');
        }

        $newName = $requirementCode . '_' . $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/enrollment_requirements', $newName);

        $uploadedBy = session()->get('isLoggedIn') ? (int) (session()->get('user_id') ?? 0) : 0;

        if (! $model->saveRequirementUpload($studentId, $requirementCode, $newName, $uploadedBy)) {
            $absolutePath = WRITEPATH . 'uploads/enrollment_requirements/' . $newName;

            if (is_file($absolutePath)) {
                unlink($absolutePath);
            }

            return redirect()->to($redirectTo)->with('error', 'Unable to save the uploaded file. Please try again.');
        }

        return redirect()->to($redirectTo)->with('success', 'File uploaded successfully.');
    }

    public function credentialFile(int $studentId, string $key)
    {
        if ($studentId <= 0 || ! in_array($key, self::REQUIREMENT_CODES, true) || $key === 'id_picture') {
            return $this->response->setStatusCode(404);
        }

        $dir = WRITEPATH . 'uploads/credentials/' . $studentId . '/';
        $matches = (array) glob($dir . $key . '.*');

        if (empty($matches)) {
            return $this->response->setStatusCode(404);
        }

        $absolutePath = (string) $matches[0];
        $extension = strtolower((string) pathinfo($absolutePath, PATHINFO_EXTENSION));

        $mimeMap = [
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'webp' => 'image/webp',
            'pdf'  => 'application/pdf',
        ];

        if (! isset($mimeMap[$extension])) {
            return $this->response->setStatusCode(404);
        }

        return $this->response
            ->setHeader('Cache-Control', 'private, max-age=3600')
            ->setContentType($mimeMap[$extension])
            ->setBody((string) file_get_contents($absolutePath));
    }

    public function print(int $studentId)
    {
        if ($studentId <= 0) {
            return redirect()->to(base_url('admin/student-management'))->with('error', 'Invalid student selected.');
        }

        $model = new StudentManagementModel();
        $studentProfile = $model->getStudentProfile($studentId);

        if (! $studentProfile) {
            return redirect()->to(base_url('admin/student-management'))->with('error', 'Student profile not found.');
        }

        return view('Admin/Student Management/print_profile', [
            'title' => 'Student Report',
            'studentProfile' => $studentProfile,
        ]);
    }

    private function getValidationRules(bool $isUpdate): array
    {
        $rules = [
            'student_no' => 'required|max_length[30]',
            'first_name' => 'required|max_length[50]',
            'middle_name' => 'permit_empty|max_length[255]',
            'last_name' => 'required|max_length[50]',
            'gender' => 'required|in_list[Male,Female]',
            'birth_date' => 'required|valid_date',
            'address' => 'required|max_length[255]',
            'contact_number' => 'permit_empty|max_length[20]',
            'email' => 'required|valid_email|max_length[100]',
            'grade_level_id' => 'required|integer',
            'section_id' => 'required|integer',
            'status' => 'required|in_list[Active,Inactive,Graduated]',
            'lrn' => 'permit_empty|max_length[20]',
        ];

        if (! $isUpdate) {
            $rules['student_no'] .= '|is_unique[students_tbl.student_no]';
        }

        return $rules;
    }

    private function mapRequestToData(): array
    {
        $studentNo = trim((string) $this->request->getPost('student_no'));
        $firstName = trim((string) $this->request->getPost('first_name'));
        $middleName = trim((string) $this->request->getPost('middle_name'));
        $lastName = trim((string) $this->request->getPost('last_name'));
        $gender = trim((string) $this->request->getPost('gender'));
        $birthDate = trim((string) $this->request->getPost('birth_date'));
        $birthPlace = trim((string) $this->request->getPost('birth_place'));
        $religion = trim((string) $this->request->getPost('religion'));
        $studentType = trim((string) $this->request->getPost('student_type'));
        $nickname = trim((string) $this->request->getPost('nickname'));
        $address = trim((string) $this->request->getPost('address'));
        $lastSchoolAttended = trim((string) $this->request->getPost('last_school_attended'));
        $lastSchoolYear = trim((string) $this->request->getPost('last_school_year'));
        $generalAverage = trim((string) $this->request->getPost('general_average'));
        $gradeLevelToEnroll = (int) $this->request->getPost('grade_level_to_enroll');
        $fourPsMember = trim((string) $this->request->getPost('four_ps_member'));
        $fatherName = trim((string) $this->request->getPost('father_name'));
        $fatherOccupation = trim((string) $this->request->getPost('father_occupation'));
        $fatherContact = trim((string) $this->request->getPost('father_contact'));
        $motherName = trim((string) $this->request->getPost('mother_name'));
        $motherOccupation = trim((string) $this->request->getPost('mother_occupation'));
        $motherContact = trim((string) $this->request->getPost('mother_contact'));
        $guardianName = trim((string) $this->request->getPost('guardian_name'));
        $guardianOccupation = trim((string) $this->request->getPost('guardian_occupation'));
        $relationship = trim((string) $this->request->getPost('relationship'));
        $guardianContact = trim((string) $this->request->getPost('guardian_contact'));
        $contact = trim((string) $this->request->getPost('contact_number'));
        $email = trim(strtolower((string) $this->request->getPost('email')));
        $gradeLevelId = (int) $this->request->getPost('grade_level_id');
        $sectionId = (int) $this->request->getPost('section_id');
        $status = trim((string) $this->request->getPost('status'));
        $lrn = trim((string) $this->request->getPost('lrn'));

        $studentData = [
            'student_no' => $studentNo,
            'first_name' => $firstName,
            'mid_name' => $middleName,
            'last_name' => $lastName,
            'grade_level_id' => $gradeLevelId,
            'section_id' => $sectionId,
            'status' => $status,
        ];

        $profileData = [
            'student_type' => $studentType,
            'lrn' => $lrn,
            'nickname' => $nickname,
            'gender' => $gender,
            'birth_date' => $birthDate,
            'birth_place' => $birthPlace,
            'religion' => $religion,
            'address' => $address,
            'last_school_attended' => $lastSchoolAttended,
            'last_school_year' => $lastSchoolYear,
            'general_average' => is_numeric($generalAverage) ? (float) $generalAverage : null,
            'grade_level_to_enroll' => $gradeLevelToEnroll > 0 ? $gradeLevelToEnroll : null,
            'four_ps_member' => $fourPsMember !== '' ? $fourPsMember : null,
            'father_name' => $fatherName,
            'father_occupation' => $fatherOccupation,
            'father_contact' => $fatherContact,
            'mother_name' => $motherName,
            'mother_occupation' => $motherOccupation,
            'mother_contact' => $motherContact,
            'enrollment_date' => date('Y-m-d'),
        ];

        $guardianData = [
            'name' => $guardianName,
            'occupation' => $guardianOccupation,
            'relationship' => $relationship,
            'contact' => $guardianContact !== '' ? $guardianContact : $contact,
        ];

        $credentialData = [
            'birth_certificate' => $this->checkbox('birth_certificate'),
            'municipal_birth_certificate' => $this->checkbox('municipal_birth_certificate'),
            'sf10' => $this->checkbox('sf10'),
            'sf9' => $this->checkbox('sf9'),
            'diploma' => $this->checkbox('diploma'),
            'good_moral' => $this->checkbox('good_moral'),
            'form_138' => $this->checkbox('form_138'),
            'for_grade1_ecd' => $this->checkbox('for_grade1_ecd'),
            'for_grade1_sf9' => $this->checkbox('for_grade1_sf9'),
            'for_grade1_sf10' => $this->checkbox('for_grade1_sf10'),
            'for_grade1_diploma' => $this->checkbox('for_grade1_diploma'),
            'for_grade1_birth_certificate' => $this->checkbox('for_grade1_birth_certificate'),
            'remarks' => trim((string) $this->request->getPost('remarks')),
        ];

        return [$studentData, $profileData, $email, $credentialData, $guardianData];
    }

    private function checkbox(string $key): int
    {
        return $this->request->getPost($key) !== null ? 1 : 0;
    }

    private function handleStudentPhotoUpload(string $currentPhotoPath): array
    {
        $photo = $this->request->getFile('student_photo');

        if (! $photo || $photo->getError() === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }

        if (! $photo->isValid() || $photo->hasMoved()) {
            return [null, 'Unable to upload student photo. Please try again.'];
        }

        $extension = strtolower((string) $photo->getExtension());

        if (! in_array($extension, self::ALLOWED_PHOTO_EXTENSIONS, true)) {
            return [null, 'Student photo must be a JPG, JPEG, PNG, or WEBP file.'];
        }

        $newName = $photo->getRandomName();
        $photo->move(WRITEPATH . 'uploads/students', $newName);

        $this->deleteStudentPhotoIfExists($currentPhotoPath);

        return ['writable/uploads/students/' . $newName, null];
    }

    private function deleteStudentPhotoIfExists(string $photoPath): void
    {
        $normalized = trim($photoPath);

        if ($normalized === '') {
            return;
        }

        $absolutePath = ROOTPATH . ltrim($normalized, '/\\');

        if (is_file($absolutePath)) {
            unlink($absolutePath);
        }
    }
}
