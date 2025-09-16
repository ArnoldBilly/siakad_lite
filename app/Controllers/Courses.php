<?php

namespace App\Controllers;

use App\Models\CoursesModels;

class Courses extends BaseController 
{
    public function index()
    {
        $model = new CoursesModels();
        $data = [
            'title'   => 'Daftar Mata Kuliah',
            'content' => view('courses', [
                'courses' => $model->findAll()
            ])
        ];

        return view('template', $data);
    }

    public function inputcourses()
    {
        $data = [
            'title'   => 'Tambah Mata Kuliah',
            'content' => view('inputcourses')
        ];

        return view('template', $data);
    }

    public function storecourses()
    {
        $model = new CoursesModels();
        $data = [
            'course_name' => $this->request->getPost('course_name'),
            'credits'     => $this->request->getPost('credits'),
        ];

        $model->insert($data);
        return redirect()->to(site_url('/admin/courses'));
    }

    public function editcourses($course_id)
    {
        $model = new CoursesModels();
        $course = $model->find($course_id);

        $data = [
            'title'   => 'Edit Mata Kuliah',
            'content' => view('editcourses', [
                'course' => $course
            ])
        ];

        return view('template', $data);
    }

    public function update() 
    {
        $model = new CoursesModels();
        $course_id = $this->request->getPost('course_id');
        $data = [
            'course_name' => $this->request->getPost('course_name'),
            'credits'     => $this->request->getPost('credits'),
        ];

        $model->where('course_id', $course_id)->set($data)->update();
        return redirect()->to(site_url('/admin/courses'));
    }

    public function deletecourses($course_id)
    {
        $model = new CoursesModels();
        $model->where('course_id', $course_id)->delete();

        return redirect()->to(site_url('/admin/courses'));
    }
}
