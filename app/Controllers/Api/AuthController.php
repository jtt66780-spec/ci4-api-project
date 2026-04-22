<?php

namespace App\Controllers\Api;

class AuthController extends BaseApiController
{
    public function login()
    {
        // fake login (adaptation lang)
        return $this->success([
            'token' => 'my-token'
        ]);
    }
}