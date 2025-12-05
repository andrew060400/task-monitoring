<?php

namespace App\Controllers;

class AuthPage extends BaseController
{
    public function login()
    {
        return view('auth/login', [
            'title' => 'Task Monitoring - Login',
        ]);
    }
}

