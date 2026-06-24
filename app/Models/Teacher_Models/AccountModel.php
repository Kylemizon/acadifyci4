<?php

namespace App\Models\Teacher_Models;

class AccountModel extends DashboardModel
{
    protected $table = 'teachers_tbl';
    protected $primaryKey = 'teacher_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'user_id',
        'first_name',
        'last_name',
        'contact_number',
        'email',
        'status',
    ];
    public function getPageData(array $teacher, string $accountTab = 'profile'): array
    {
        return [
            'teacher' => $teacher,
            'accountTab' => $accountTab,
        ];
    }
}