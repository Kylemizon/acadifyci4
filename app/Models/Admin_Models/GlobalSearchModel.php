<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class GlobalSearchModel extends Model
{
    protected $DBGroup = 'default';

    private const RESULT_LIMIT = 5;

    public function search(string $query): array
    {
        $query = trim($query);

        if (mb_strlen($query) < 2) {
            return ['students' => [], 'teachers' => [], 'payments' => []];
        }

        return [
            'students' => $this->searchStudents($query),
            'teachers' => $this->searchTeachers($query),
            'payments' => $this->searchPayments($query),
        ];
    }

    private function searchStudents(string $query): array
    {
        $studentModel = new StudentManagementModel();
        $rows = array_slice($studentModel->getStudentList(['search' => $query]), 0, self::RESULT_LIMIT);

        return array_map(static function (array $row): array {
            $middle = trim((string) ($row['mid_name'] ?? ''));
            $middleInitial = $middle !== '' ? ' ' . strtoupper(substr($middle, 0, 1)) . '.' : '';
            $name = trim(trim((string) ($row['first_name'] ?? '')) . $middleInitial . ' ' . trim((string) ($row['last_name'] ?? '')));

            $subtitleParts = array_filter([
                trim((string) ($row['grade_name'] ?? '')) !== '' ? (string) $row['grade_name'] : null,
                trim((string) ($row['section_name'] ?? '')) !== '' ? (string) $row['section_name'] : null,
            ]);

            return [
                'label' => $name,
                'subtitle' => 'Student No. ' . (string) ($row['student_no'] ?? 'N/A') . (empty($subtitleParts) ? '' : ' · ' . implode(' - ', $subtitleParts)),
                'url' => base_url('admin/student-management/view/' . (int) ($row['student_id'] ?? 0)),
            ];
        }, $rows);
    }

    private function searchTeachers(string $query): array
    {
        $likeValue = $this->db->escape('%' . $this->db->escapeLikeString($query) . '%');

        $rows = $this->db->table('teachers_tbl t')
            ->select('t.teacher_id, t.first_name, t.last_name, t.email, t.status')
            ->where("(t.first_name LIKE {$likeValue} OR t.last_name LIKE {$likeValue} OR t.email LIKE {$likeValue} OR CONCAT(t.first_name, ' ', t.last_name) LIKE {$likeValue})", null, false)
            ->orderBy('t.last_name', 'ASC')
            ->limit(self::RESULT_LIMIT)
            ->get()
            ->getResultArray();

        return array_map(static function (array $row): array {
            $name = trim(trim((string) ($row['first_name'] ?? '')) . ' ' . trim((string) ($row['last_name'] ?? '')));

            return [
                'label' => $name,
                'subtitle' => trim((string) ($row['email'] ?? '')) !== '' ? (string) $row['email'] : (string) ($row['status'] ?? ''),
                'url' => base_url('admin/teacher-management?tab=list'),
            ];
        }, $rows);
    }

    private function searchPayments(string $query): array
    {
        $billingModel = new PaymentsBillingModel();
        $rows = array_slice($billingModel->searchStudents($query), 0, self::RESULT_LIMIT);

        return array_map(static function (array $row): array {
            $name = trim(trim((string) ($row['first_name'] ?? '')) . ' ' . trim((string) ($row['last_name'] ?? '')));

            $subtitleParts = array_filter([
                trim((string) ($row['grade_name'] ?? '')) !== '' ? (string) $row['grade_name'] : null,
                trim((string) ($row['section_name'] ?? '')) !== '' ? (string) $row['section_name'] : null,
            ]);

            return [
                'label' => $name,
                'subtitle' => 'Billing · ' . (empty($subtitleParts) ? 'Student No. ' . (string) ($row['student_no'] ?? 'N/A') : implode(' - ', $subtitleParts)),
                'url' => base_url('admin/payments-billing?tab=process&student_id=' . (int) ($row['student_id'] ?? 0)),
            ];
        }, $rows);
    }
}
