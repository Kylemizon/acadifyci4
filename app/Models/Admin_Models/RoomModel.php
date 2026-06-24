<?php

namespace App\Models\Admin_Models;

use CodeIgniter\Model;

class RoomModel extends Model
{
    protected $DBGroup = 'default';

    public function getRooms(?string $search = null, ?int $minCapacity = null): array
    {
        if (! $this->db->tableExists('rooms_tbl')) {
            return [];
        }

        $builder = $this->db->table('rooms_tbl')
            ->select('room_id, room_name, capacity')
            ->orderBy('room_name', 'ASC');

        if ($search !== null && $search !== '') {
            $builder->like('room_name', $search);
        }

        if ($minCapacity !== null && $minCapacity > 0 && $this->hasColumn('rooms_tbl', 'capacity')) {
            $builder->where('capacity >=', $minCapacity);
        }

        return $builder->get()->getResultArray();
    }

    public function createRoom(string $roomName, ?int $capacity): bool
    {
        if (! $this->db->tableExists('rooms_tbl')) {
            return false;
        }

        $payload = ['room_name' => $roomName];
        if ($this->hasColumn('rooms_tbl', 'capacity')) {
            $payload['capacity'] = $capacity;
        }

        return (bool) $this->db->table('rooms_tbl')->insert($payload);
    }

    public function updateRoom(int $roomId, string $roomName, ?int $capacity): bool
    {
        if (! $this->db->tableExists('rooms_tbl')) {
            return false;
        }

        $payload = ['room_name' => $roomName];
        if ($this->hasColumn('rooms_tbl', 'capacity')) {
            $payload['capacity'] = $capacity;
        }

        return (bool) $this->db->table('rooms_tbl')
            ->where('room_id', $roomId)
            ->update($payload);
    }

    public function deleteRoom(int $roomId): bool
    {
        if (! $this->db->tableExists('rooms_tbl')) {
            return false;
        }

        return (bool) $this->db->table('rooms_tbl')
            ->where('room_id', $roomId)
            ->delete();
    }

    private function hasColumn(string $table, string $column): bool
    {
        $rows = $this->db->query('SHOW COLUMNS FROM `' . $table . '`')->getResultArray();
        foreach ($rows as $row) {
            if (isset($row['Field']) && (string) $row['Field'] === $column) {
                return true;
            }
        }

        return false;
    }
}
