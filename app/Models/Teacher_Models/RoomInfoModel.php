<?php

namespace App\Models\Teacher_Models;

class RoomInfoModel extends DashboardModel
{
    protected $table = 'rooms_tbl';
    protected $primaryKey = 'room_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'room_name',
        'building',
        'floor',
        'capacity',
        'status',
    ];
    public function getPageData(int $teacherId): array
    {
        return [
            'roomInfoRows' => $this->getRoomInfo($teacherId),
        ];
    }
}