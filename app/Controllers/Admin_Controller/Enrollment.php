<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\Enrollemt_Models;

class Enrollment extends BaseController
{
    private const ALLOWED_PHOTO_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function index()
    {
        $model = new Enrollemt_Models();
        $studentId = (int) $this->request->getGet('student_id');
        $prefill = [];

        if ($studentId > 0) {
            $prefill = $model->getEnrollmentFormDataByStudentId($studentId) ?? [];
            $prefill = $this->prepareEnrollmentPrefill($prefill);
        }

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Enrollment/new_enrollment', [
                'gradeLevels' => $model->getGradeLevels(),
                'sections' => $model->getSections(),
                'defaultSchoolYear' => $this->getDefaultSchoolYear(),
                'prefill' => $prefill,
            ])
            . view('Admin/Templates/footer');
    }

    public function store()
    {
        if (! $this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $additionalErrors = $this->getAdditionalValidationErrors();

        if ($additionalErrors !== []) {
            return redirect()->back()->withInput()->with('errors', $additionalErrors);
        }

        $model = new Enrollemt_Models();
        $assignment = $this->getAssignmentData();
        $assignedGradeLevelId = $assignment['assigned_grade_level_id'];
        $assignedSectionId = $assignment['assigned_section_id'];

        if (! $model->sectionMatchesGrade($assignedSectionId, $assignedGradeLevelId)) {
            return redirect()->back()->withInput()->with('error', 'Selected section does not belong to the selected grade level.');
        }

        [$photoPath, $photoError] = $this->handlePhotoUpload();

        if ($photoError !== null) {
            return redirect()->back()->withInput()->with('error', $photoError);
        }

        $studentData = $this->buildStudentData($assignedGradeLevelId, $assignedSectionId);
        $profileData = $this->buildProfileData($photoPath);
        $guardiansData = $this->buildGuardiansData();
        $credentialData = $this->buildCredentialData();
        $enrollmentData = $this->buildEnrollmentData($assignedGradeLevelId, $assignedSectionId);

        $result = $model->createEnrollmentRecord($studentData, $profileData, $guardiansData, $credentialData, $enrollmentData);

        if (! ($result['success'] ?? false)) {
            $this->deleteUploadedPhoto($photoPath);

            return redirect()->back()->withInput()->with('error', 'Unable to save enrollment. Please try again.');
        }

        return redirect()->to(base_url('admin/enrollment/ready/' . (int) $result['enrollment_id']))
            ->with('success', 'Enrollment saved successfully. Account generated.');
    }

    public function ready(int $enrollmentId)
    {
        $model = new Enrollemt_Models();
        $record = $model->getEnrollmentExportData($enrollmentId);

        if ($record === null) {
            return redirect()->to(base_url('admin/enrollment'))->with('error', 'Enrollment record not found.');
        }

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Enrollment/ready', [
                'record' => $record,
            ])
            . view('Admin/Templates/footer');
    }

    public function photo(string $fileName)
    {
        $safeName = basename($fileName);

        if ($safeName !== $fileName) {
            return $this->response->setStatusCode(404);
        }

        $extension = strtolower((string) pathinfo($safeName, PATHINFO_EXTENSION));

        if (! in_array($extension, self::ALLOWED_PHOTO_EXTENSIONS, true)) {
            return $this->response->setStatusCode(404);
        }

        $photoAbsolutePath = WRITEPATH . 'uploads/students/' . $safeName;

        if (! is_file($photoAbsolutePath)) {
            return $this->response->setStatusCode(404);
        }

        $mimeByExtension = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
        ];

        $mimeType = $mimeByExtension[$extension] ?? 'application/octet-stream';

        return $this->response
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setContentType($mimeType)
            ->setBody((string) file_get_contents($photoAbsolutePath));
    }

    public function history()
    {
        $model = new Enrollemt_Models();
        $defaultSchoolYear = $this->getDefaultSchoolYear();
        $counts = $model->getEnrollmentCounts();
        $filters = [
            'search' => trim((string) $this->request->getGet('q')),
            'status' => trim((string) $this->request->getGet('status')),
            'grade' => (int) ($this->request->getGet('grade') ?? 0),
            'section' => (int) ($this->request->getGet('section') ?? 0),
        ];

        return $this->renderEnrollmentPage('enrollment_history', [
            'enrollments' => $model->getEnrollmentList($filters),
            'gradeLevels' => $model->getGradeLevels(),
            'sections' => $model->getSections(),
            'filters' => $filters,
            'timeBased' => [
                'total_all_time' => $counts['total'] ?? 0,
                'this_school_year' => $model->getEnrollmentsBySchoolYear($defaultSchoolYear),
                'this_month' => $model->getEnrollmentsThisMonth(),
            ],
        ]);
    }

    private function getDefaultSchoolYear(): string
    {
        $year = (int) date('Y');

        return $year . '-' . ($year + 1);
    }

    private function renderEnrollmentPage(string $viewName, array $data = [])
    {
        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Enrollment/' . $viewName, $data)
            . view('Admin/Templates/footer');
    }

    private function getValidationRules(): array
    {
        return [
            'first_name' => [
                'label' => 'First Name',
                'rules' => 'required|min_length[2]|max_length[50]|regex_match[/^[A-Za-z][A-Za-z\s\.\'\-]*$/]',
            ],
            'middle_name' => [
                'label' => 'Middle Name',
                'rules' => 'permit_empty|max_length[255]|regex_match[/^[A-Za-z][A-Za-z\s\.\'\-]*$/]',
            ],
            'last_name' => [
                'label' => 'Last Name',
                'rules' => 'required|min_length[2]|max_length[50]|regex_match[/^[A-Za-z][A-Za-z\s\.\'\-]*$/]',
            ],
            'lrn' => [
                'label' => 'LRN',
                'rules' => 'required|numeric|exact_length[12]',
            ],
            'nickname' => [
                'label' => 'Nickname',
                'rules' => 'permit_empty|max_length[50]',
            ],
            'birth_date' => [
                'label' => 'Birth Date',
                'rules' => 'required|valid_date',
            ],
            'birth_place' => [
                'label' => 'Birth Place',
                'rules' => 'permit_empty|max_length[100]',
            ],
            'gender' => [
                'label' => 'Gender',
                'rules' => 'required|in_list[Male,Female]',
            ],
            'religion' => [
                'label' => 'Religion',
                'rules' => 'permit_empty|max_length[100]',
            ],
            'address' => [
                'label' => 'Address',
                'rules' => 'required|max_length[255]',
            ],
            'last_school_attended' => [
                'label' => 'Last School Attended',
                'rules' => 'permit_empty|max_length[255]',
            ],
            'last_school_year' => [
                'label' => 'Last School Year',
                'rules' => 'permit_empty|regex_match[/^\d{4}-\d{4}$/]',
            ],
            'general_average' => [
                'label' => 'General Average',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            ],
            'grade_level_to_enroll' => [
                'label' => 'Grade Level To Enroll',
                'rules' => 'required|integer|greater_than[0]',
            ],
            'four_ps_member' => [
                'label' => '4Ps Member',
                'rules' => 'permit_empty|in_list[Yes,No]',
            ],
            'father_first_name' => [
                'label' => 'Father First Name',
                'rules' => 'permit_empty|max_length[50]',
            ],
            'father_middle_name' => [
                'label' => 'Father Middle Name',
                'rules' => 'permit_empty|max_length[100]',
            ],
            'father_last_name' => [
                'label' => 'Father Last Name',
                'rules' => 'permit_empty|max_length[50]',
            ],
            'father_occupation' => [
                'label' => 'Father Occupation',
                'rules' => 'permit_empty|max_length[100]',
            ],
            'father_contact' => [
                'label' => 'Father Contact',
                'rules' => 'permit_empty|regex_match[/^[0-9+\-\s]{7,20}$/]',
            ],
            'mother_first_name' => [
                'label' => 'Mother First Name',
                'rules' => 'permit_empty|max_length[50]',
            ],
            'mother_middle_name' => [
                'label' => 'Mother Middle Name',
                'rules' => 'permit_empty|max_length[100]',
            ],
            'mother_last_name' => [
                'label' => 'Mother Last Name',
                'rules' => 'permit_empty|max_length[50]',
            ],
            'mother_occupation' => [
                'label' => 'Mother Occupation',
                'rules' => 'permit_empty|max_length[100]',
            ],
            'mother_contact' => [
                'label' => 'Mother Contact',
                'rules' => 'permit_empty|regex_match[/^[0-9+\-\s]{7,20}$/]',
            ],
            'guardian_first_name' => [
                'label' => 'Guardian First Name',
                'rules' => 'permit_empty|max_length[50]',
            ],
            'guardian_middle_name' => [
                'label' => 'Guardian Middle Name',
                'rules' => 'permit_empty|max_length[100]',
            ],
            'guardian_last_name' => [
                'label' => 'Guardian Last Name',
                'rules' => 'permit_empty|max_length[50]',
            ],
            'guardian_role' => [
                'label' => 'Guardian Role',
                'rules' => 'permit_empty|in_list[Father,Mother,Guardian,Other]',
            ],
            'guardian_occupation' => [
                'label' => 'Guardian Occupation',
                'rules' => 'permit_empty|max_length[100]',
            ],
            'relationship' => [
                'label' => 'Relationship',
                'rules' => 'permit_empty|max_length[100]',
            ],
            'guardian_contact' => [
                'label' => 'Guardian Contact',
                'rules' => 'permit_empty|regex_match[/^[0-9+\-\s]{7,20}$/]',
            ],
            'remarks' => [
                'label' => 'Remarks',
                'rules' => 'permit_empty|max_length[500]',
            ],
            'school_year' => [
                'label' => 'School Year',
                'rules' => 'required|regex_match[/^\d{4}-\d{4}$/]',
            ],
            'assigned_grade_level_id' => [
                'label' => 'Assigned Grade Level',
                'rules' => 'required|integer|greater_than[0]',
            ],
            'assigned_section_id' => [
                'label' => 'Assigned Section',
                'rules' => 'required|integer|greater_than[0]',
            ],
        ];
    }

    private function getAdditionalValidationErrors(): array
    {
        $errors = [];

        $birthDate = $this->post('birth_date');
        if ($birthDate !== '' && strtotime($birthDate) > strtotime(date('Y-m-d'))) {
            $this->setFieldError($errors, 'birth_date', 'Birth Date cannot be a future date.');
        }

        $schoolYear = $this->post('school_year');
        if (preg_match('/^(\d{4})-(\d{4})$/', $schoolYear, $matches) === 1) {
            $start = (int) $matches[1];
            $end = (int) $matches[2];

            if ($end !== $start + 1) {
                $this->setFieldError($errors, 'school_year', 'School Year must be consecutive years (example: 2025-2026).');
            }
        }

        $this->appendGuardianValidationErrors(
            $errors,
            'Father',
            'father_first_name',
            $this->buildNameFromParts('father_first_name', 'father_middle_name', 'father_last_name'),
            $this->post('father_occupation'),
            'father_contact',
            $this->post('father_contact')
        );

        $this->appendGuardianValidationErrors(
            $errors,
            'Mother',
            'mother_first_name',
            $this->buildNameFromParts('mother_first_name', 'mother_middle_name', 'mother_last_name'),
            $this->post('mother_occupation'),
            'mother_contact',
            $this->post('mother_contact')
        );

        $this->appendGuardianValidationErrors(
            $errors,
            'Guardian',
            'guardian_first_name',
            $this->buildNameFromParts('guardian_first_name', 'guardian_middle_name', 'guardian_last_name'),
            $this->post('guardian_occupation'),
            'guardian_contact',
            $this->post('guardian_contact'),
            'relationship',
            $this->post('relationship'),
            'guardian_role',
            $this->post('guardian_role')
        );

        if (! $this->hasAtLeastOneCompleteGuardianContact()) {
            $this->setFieldError(
                $errors,
                '__global_guardian',
                'Please provide at least one parent or guardian with both name and contact number.'
            );
        }

        return $errors;
    }

    private function appendGuardianValidationErrors(
        array &$errors,
        string $label,
        string $nameKey,
        string $fullName,
        string $occupation,
        string $contactKey,
        string $contactNumber,
        string $relationshipKey = '',
        string $relationship = '',
        string $roleKey = '',
        string $role = ''
    ): void {
        $hasAnyValue = $fullName !== '' || $occupation !== '' || $contactNumber !== '' || $relationship !== '';

        if (! $hasAnyValue) {
            return;
        }

        if ($fullName === '') {
            $this->setFieldError($errors, $nameKey, $label . ' Name is required when ' . $label . ' information is provided.');
        }

        if ($contactNumber === '') {
            $this->setFieldError($errors, $contactKey, $label . ' Contact is required when ' . $label . ' information is provided.');
        }

        if ($relationshipKey !== '' && $relationship === '') {
            $this->setFieldError($errors, $relationshipKey, 'Relationship is required when Guardian information is provided.');
        }

        if ($roleKey !== '' && $role === '') {
            $this->setFieldError($errors, $roleKey, 'Guardian Role is required when Guardian information is provided.');
        }
    }

    private function setFieldError(array &$errors, string $key, string $message): void
    {
        if (! array_key_exists($key, $errors)) {
            $errors[$key] = $message;
        }
    }

    private function hasAtLeastOneCompleteGuardianContact(): bool
    {
        $pairs = [
            ['name' => $this->buildNameFromParts('father_first_name', 'father_middle_name', 'father_last_name'), 'contact' => $this->post('father_contact')],
            ['name' => $this->buildNameFromParts('mother_first_name', 'mother_middle_name', 'mother_last_name'), 'contact' => $this->post('mother_contact')],
            ['name' => $this->buildNameFromParts('guardian_first_name', 'guardian_middle_name', 'guardian_last_name'), 'contact' => $this->post('guardian_contact')],
        ];

        foreach ($pairs as $pair) {
            if ($pair['name'] !== '' && $pair['contact'] !== '') {
                return true;
            }
        }

        return false;
    }

    private function getAssignmentData(): array
    {
        return [
            'assigned_grade_level_id' => (int) $this->request->getPost('assigned_grade_level_id'),
            'assigned_section_id' => (int) $this->request->getPost('assigned_section_id'),
        ];
    }

    private function handlePhotoUpload(): array
    {
        $photo = $this->request->getFile('student_photo');

        if (! $photo) {
            return [null, null];
        }

        if (! $photo->isValid()) {
            if ($photo->getError() === UPLOAD_ERR_NO_FILE) {
                return [null, null];
            }

            return [null, 'Uploaded student photo is invalid. Please try another image.'];
        }

        if ($photo->hasMoved()) {
            return [null, 'Uploaded student photo has already been processed. Please upload again.'];
        }

        $sizeInMb = (float) $photo->getSizeByUnit('mb');
        if ($sizeInMb > 5) {
            return [null, 'Student photo must not exceed 5 MB.'];
        }

        $extension = strtolower((string) $photo->getExtension());

        if (! in_array($extension, self::ALLOWED_PHOTO_EXTENSIONS, true)) {
            return [null, 'Student photo must be a JPG, JPEG, PNG, or WEBP file.'];
        }

        $newName = $photo->getRandomName();
        $photo->move(WRITEPATH . 'uploads/students', $newName);

        return ['writable/uploads/students/' . $newName, null];
    }

    private function buildStudentData(int $assignedGradeLevelId, int $assignedSectionId): array
    {
        return [
            'user_id' => null,
            'student_no' => null,
            'first_name' => $this->post('first_name'),
            'mid_name' => $this->post('middle_name'),
            'last_name' => $this->post('last_name'),
            'grade_level_id' => $assignedGradeLevelId,
            'section_id' => $assignedSectionId,
            'status' => 'Active',
        ];
    }

    private function buildProfileData(?string $photoPath): array
    {
        return [
            'student_type' => null, // 'New' or 'Old' (enum)
            'lrn' => $this->post('lrn'),
            'nickname' => $this->post('nickname'),
            'birth_date' => $this->post('birth_date'),
            'birth_place' => $this->post('birth_place'),
            'gender' => $this->post('gender'),
            'religion' => $this->post('religion'),
            'address' => $this->post('address'),
            'last_school_attended' => $this->post('last_school_attended'),
            'last_school_year' => $this->post('last_school_year'),
            'general_average' => $this->normalizeDecimal($this->request->getPost('general_average')),
            'grade_level_to_enroll' => (int) $this->request->getPost('grade_level_to_enroll'),
            'four_ps_member' => $this->getFourPsMemberEnum(),
            'photo' => $photoPath,
            'enrollment_date' => date('Y-m-d'),
            'father_name' => $this->buildNameFromParts('father_first_name', 'father_middle_name', 'father_last_name'),
            'father_occupation' => $this->post('father_occupation'),
            'father_contact' => $this->post('father_contact'),
            'mother_name' => $this->buildNameFromParts('mother_first_name', 'mother_middle_name', 'mother_last_name'),
            'mother_occupation' => $this->post('mother_occupation'),
            'mother_contact' => $this->post('mother_contact'),
        ];
    }

    private function buildGuardiansData(): array
    {
        $rows = [];

        $this->appendGuardianRow(
            $rows,
            $this->post('guardian_role'),
            $this->post('guardian_first_name'),
            $this->post('guardian_middle_name'),
            $this->post('guardian_last_name'),
            $this->post('guardian_occupation'),
            $this->post('guardian_contact'),
            $this->post('relationship')
        );

        return $rows;
    }

    private function appendGuardianRow(
        array &$rows,
        string $guardianType,
        string $firstName,
        string $middleName,
        string $lastName,
        string $occupation,
        string $contactNumber,
        ?string $relationship = null
    ): void {
        $guardianType = $this->normalizeGuardianType($guardianType);

        if ($firstName === '' && $middleName === '' && $lastName === '' && $occupation === '' && $contactNumber === '' && ($relationship ?? '') === '') {
            return;
        }

        $rows[] = [
            'guardian_type' => $guardianType,
            'fname' => $firstName,
            'mname' => $middleName,
            'lname' => $lastName,
            'occupation' => $occupation,
            'contact_number' => $contactNumber,
            'relationship' => $relationship,
        ];
    }

    private function buildCredentialData(): array
    {
        return [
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
            'remarks' => $this->post('remarks'),
        ];
    }

    private function buildEnrollmentData(int $assignedGradeLevelId, int $assignedSectionId): array
    {
        return [
            'school_year' => $this->post('school_year'),
            'grade_level_id' => $assignedGradeLevelId,
            'section_id' => $assignedSectionId,
            'enrollment_status' => 'Approved',
            'enrollment_date' => date('Y-m-d'),
        ];
    }

    private function deleteUploadedPhoto(?string $photoPath): void
    {
        if ($photoPath === null) {
            return;
        }

        $absolutePhotoPath = ROOTPATH . $photoPath;

        if (is_file($absolutePhotoPath)) {
            unlink($absolutePhotoPath);
        }
    }

    private function post(string $key): string
    {
        return trim((string) $this->request->getPost($key));
    }

    private function nullablePost(string $key): ?string
    {
        $value = $this->post($key);

        return $value === '' ? null : $value;
    }

    private function buildNameFromParts(string $firstKey, string $middleKey, string $lastKey): string
    {
        $parts = array_values(array_filter([
            $this->post($firstKey),
            $this->post($middleKey),
            $this->post($lastKey),
        ], static fn (string $part): bool => $part !== ''));

        return trim(implode(' ', $parts));
    }

    private function splitNameParts(string $fullName): array
    {
        $normalized = trim(preg_replace('/\s+/', ' ', $fullName) ?? '');

        if ($normalized === '') {
            return ['first' => '', 'middle' => '', 'last' => ''];
        }

        $parts = explode(' ', $normalized);
        $first = $parts[0] ?? '';
        $last = count($parts) > 1 ? (string) end($parts) : '';
        $middle = count($parts) > 2 ? implode(' ', array_slice($parts, 1, -1)) : '';

        if (count($parts) === 2) {
            $middle = '';
        }

        return [
            'first' => $first,
            'middle' => $middle,
            'last' => $last,
        ];
    }

    private function prepareEnrollmentPrefill(array $prefill): array
    {
        $fatherParts = $this->splitNameParts((string) ($prefill['father_name'] ?? ''));
        $motherParts = $this->splitNameParts((string) ($prefill['mother_name'] ?? ''));
        $guardianParts = $this->splitNameParts((string) ($prefill['guardian_name'] ?? ''));

        return array_merge($prefill, [
            'father_first_name' => $fatherParts['first'],
            'father_middle_name' => $fatherParts['middle'],
            'father_last_name' => $fatherParts['last'],
            'mother_first_name' => $motherParts['first'],
            'mother_middle_name' => $motherParts['middle'],
            'mother_last_name' => $motherParts['last'],
            'guardian_first_name' => $guardianParts['first'],
            'guardian_middle_name' => $guardianParts['middle'],
            'guardian_last_name' => $guardianParts['last'],
        ]);
    }

    private function normalizeGuardianType(string $guardianType): string
    {
        return in_array($guardianType, ['Father', 'Mother', 'Guardian'], true) ? $guardianType : 'Guardian';
    }

    private function checkbox(string $key): int
    {
        return $this->request->getPost($key) ? 1 : 0;
    }

    private function normalizeDecimal(mixed $value): ?string
    {
        $normalized = trim((string) $value);

        return $normalized === '' ? null : $normalized;
    }

    /**
     * Helper for four_ps_member enum field
     */
    private function getFourPsMemberEnum(): ?string
    {
        $val = strtolower($this->post('four_ps_member'));
        if ($val === 'yes') return 'Yes';
        if ($val === 'no') return 'No';
        return null;
    }
}
