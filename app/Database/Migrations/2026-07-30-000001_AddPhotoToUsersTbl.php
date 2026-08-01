<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPhotoToUsersTbl extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users_tbl', [
            'photo' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'status'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users_tbl', ['photo']);
    }
}
