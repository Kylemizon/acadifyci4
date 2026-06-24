<?php

namespace App\Models\Teacher_Models;

class ReportsModel extends DashboardModel
{
    protected $table = 'reports_tbl';
    protected $primaryKey = 'report_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'grade_level_id',
        'section_id',
        'month',
        'total_present',
        'total_absent',
        'generated_date',
    ];
    public function getPageData(int $teacherId): array
    {
        return [
            'reportsData' => $this->getReportsData($teacherId),
        ];
    }
}