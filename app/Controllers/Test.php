<?php

namespace App\Controllers;

use Config\Database;

class Test extends BaseController
{
    public function index()
    {
        $db = Database::connect();

        if ($db->connect()) {
            return "Database Connected ✅";
        }

        return "Database Failed ❌";
    }
}