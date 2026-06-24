<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\RoomModel;

class Rooms extends BaseController
{
    private RoomModel $model;

    public function __construct()
    {
        $this->model = new RoomModel();
    }

    public function index()
    {
        $search = trim((string) ($this->request->getGet('search') ?? ''));
        $minCapacity = (int) ($this->request->getGet('min_capacity') ?? 0);
        $minCapacity = $minCapacity > 0 ? $minCapacity : null;

        $data = [
            'rooms' => $this->model->getRooms($search, $minCapacity),
            'filters' => [
                'search' => $search,
                'min_capacity' => $minCapacity ?? 0,
            ],
        ];

        return view('Admin/Templates/header')
            . view('Admin/Templates/sidebar')
            . view('Admin/Academic Management/rooms', $data)
            . view('Admin/Templates/footer');
    }

    public function store()
    {
        $roomName = trim((string) $this->request->getPost('room_name'));
        $capacity = (int) ($this->request->getPost('capacity') ?? 0);
        $capacity = $capacity > 0 ? $capacity : null;

        if ($roomName === '') {
            return redirect()->to(base_url('admin/academic-management/rooms'))->with('error', 'Room name is required.');
        }

        if (! $this->model->createRoom($roomName, $capacity)) {
            return redirect()->to(base_url('admin/academic-management/rooms'))->with('error', 'Unable to create room.');
        }

        return redirect()->to(base_url('admin/academic-management/rooms'))->with('success', 'Room created successfully.');
    }

    public function update(int $roomId)
    {
        $roomName = trim((string) $this->request->getPost('room_name'));
        $capacity = (int) ($this->request->getPost('capacity') ?? 0);
        $capacity = $capacity > 0 ? $capacity : null;

        if ($roomId <= 0 || $roomName === '') {
            return redirect()->to(base_url('admin/academic-management/rooms'))->with('error', 'Invalid room update request.');
        }

        if (! $this->model->updateRoom($roomId, $roomName, $capacity)) {
            return redirect()->to(base_url('admin/academic-management/rooms'))->with('error', 'Unable to update room.');
        }

        return redirect()->to(base_url('admin/academic-management/rooms'))->with('success', 'Room updated successfully.');
    }

    public function delete(int $roomId)
    {
        if ($roomId <= 0 || ! $this->model->deleteRoom($roomId)) {
            return redirect()->to(base_url('admin/academic-management/rooms'))->with('error', 'Unable to delete room. It may be in use.');
        }

        return redirect()->to(base_url('admin/academic-management/rooms'))->with('success', 'Room deleted successfully.');
    }
}
