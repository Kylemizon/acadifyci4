<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users_tbl';
    protected $primaryKey = 'user_id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'username',
        'password',
        'role',
        'status',
        'created_at',
        // Add more fields here if you add new columns in users_tbl
    ];
    protected $useTimestamps = false;
}
