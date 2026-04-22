<?php

namespace App\Controllers\Api;

class StudentsController extends BaseApiController
{
    public function index()
    {
        return $this->success([
            ['id' => 1, 'name' => 'Rob'],
            ['id' => 2, 'name' => 'Pomarejos']
        ]);
    }
}