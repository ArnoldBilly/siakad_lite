<?php

namespace App\Controllers;

use App\Models\UserModels;
use App\Models\StudentsModels;

class AdminMahasiswa extends BaseController 
{
    public function index()
    {
        $model = new UserModels();
        $data = [
            'title'   => 'Data Mahasiswa',
            'content' => view('adminmahasiswa', [
                'users' => $model->getUserAndStudentData()
            ])
        ];

        return view('template', $data);
    }

    public function input()
    {
        $data = [
            'title'   => 'Tambah Mahasiswa',
            'content' => view('inputstudent')
        ];

        return view('template', $data);
    }

    public function store()
    {
        $userModel = new UserModels();
        $studentModel = new StudentsModels();

        $username  = $this->request->getPost('username');
        $password  = $this->request->getPost('password');
        $fullName  = $this->request->getPost('full_name');
        $entryYear = $this->request->getPost('entry_year');

        $userData = [
            'username'  => $username,
            'password'  => password_hash($password, PASSWORD_DEFAULT),
            'role'      => 'student',
            'full_name' => $fullName
        ];
        
        $userModel->insert($userData);
        $lastUserId = $userModel->getInsertID();

        $studentData = [
            'student_id' => $lastUserId,
            'entry_year' => $entryYear
        ];

        $studentModel->insert($studentData);

        return redirect()->to(site_url('/admin/students'));
    }

    public function details($userid)
    {
        $userModel = new UserModels();
        $data = [
            'title'   => 'Detail Mahasiswa',
            'content' => view('display_students', [
                'mhs' => $userModel->getStudentDetails($userid)
            ])
        ];

        return view('template', $data);
    }

    public function edit($userid)
    {
        $userModel = new UserModels();
        $data = [
            'title'   => 'Edit Mahasiswa',
            'content' => view('edit_student', [
                'mhs' => $userModel->getStudentDetails($userid)
            ])
        ];

        return view('template', $data);
    }

    public function update($userid)
    {
        $userModel = new UserModels();
        $studentModel = new StudentsModels();

        $userData = [
            'username'  => $this->request->getPost('username'),
            'full_name' => $this->request->getPost('full_name')
        ];
        
        $studentData = [
            'entry_year' => $this->request->getPost('entry_year')
        ];

        $userModel->update($userid, $userData);
        $studentModel->update($userid, $studentData);

        return redirect()->to(site_url('/admin/students'));
    }

    public function delete($userid)
    {
        $model = new UserModels();
        $model->where('user_id', $userid)->delete();

        return redirect()->to(site_url('/admin/students'));
    }
}
