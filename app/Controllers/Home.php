<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        // echo "Hello World";
        return "Hello World";
    }

    public function testing(): string
    {
        return view('welcome_message');
    }
}
