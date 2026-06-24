<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;

class ApiController extends BaseController
{
    public function index()
    {
        return $this->response->setJSON(['message' => 'API controller']);
    }
}
