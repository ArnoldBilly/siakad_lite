<?php

namespace App\Controllers;

class Admin extends BaseController {
    public function index() 
    {
        $data = [
            'title'   => 'Dashboard Admin',
            'content' => view('admin')
        ];

        return view('template', $data);
    }
}
