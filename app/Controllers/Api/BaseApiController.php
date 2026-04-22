<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class BaseApiController extends ResourceController
{
    protected function success($data)
    {
        return $this->respond([
            'status' => 'success',
            'data' => $data
        ]);
    }

    protected function error($message)
    {
        return $this->fail([
            'status' => 'error',
            'message' => $message
        ]);
    }
}