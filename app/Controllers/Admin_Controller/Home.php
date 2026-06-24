<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index()
    {
        return view('Admin/Templates/header') .
                view('Admin/Templates/sidebar') .
                view('Admin/Dashboard/main') .
                view('Admin/Templates/footer');
    }    
}
