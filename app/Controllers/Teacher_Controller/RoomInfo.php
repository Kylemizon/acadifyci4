<?php

namespace App\Controllers\Teacher_Controller;

use App\Controllers\BaseController;
use App\Models\Teacher_Models\RoomInfoModel;

class RoomInfo extends BaseController
{
    public function index()
    {
        $model = new RoomInfoModel();
        $teacher = $this->resolveTeacher($model);

        if (! $teacher) {
            return redirect()->to(site_url('auth/logout'))->with('error', 'Teacher account not found.');
        }

        $data = $model->getPageData((int) $teacher['teacher_id']);
        $data['teacher'] = $teacher;
        $data['activeMenu'] = 'room-info';

        $view = 'Teacher/RoomInfo/AssignedRoomsSchedule/index';

        return view('Teacher/Templates/header', ['activeMenu' => 'room-info', 'teacher' => $teacher])
            . view('Teacher/Templates/sidebar', ['activeMenu' => 'room-info', 'teacher' => $teacher])
            . view($view, $data)
            . view('Teacher/Templates/footer');
    }

    private function resolveTeacher(RoomInfoModel $model): ?array
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        return $model->ensureTeacherProfile($userId, (string) (session()->get('username') ?? ''));
    }
}