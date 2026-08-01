<?php

namespace App\Controllers\Admin_Controller;

use App\Controllers\BaseController;
use App\Models\Admin_Models\GlobalSearchModel;

class GlobalSearch extends BaseController
{
    public function suggest()
    {
        $query = trim((string) ($this->request->getGet('q') ?? ''));

        $model = new GlobalSearchModel();

        return $this->response->setJSON($model->search($query));
    }
}
