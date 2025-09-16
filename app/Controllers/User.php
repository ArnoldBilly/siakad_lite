<?php

namespace App\Controllers;

use App\Models\CoursesModels;
use App\Models\StudentsModels;
use App\Models\TakesModels;

class User extends BaseController {
    public function index() 
    {
        $data = [
            'title'   => 'Dashboard User',
            'content' => view('user')
        ];

        return view('templateuser', $data);
    }

    public function courses()
    {
        $courseModel = new CoursesModels();
        $data = [
            'title'   => 'Daftar Course',
            'content' => view('studentcourses', ['courses' => $courseModel->findAll()])
        ];
        return view('templateuser', $data);
    }

    public function enroll($course_id)
    {
        $session = session();
        $takesModel = new TakesModels();

        $userId = $session->get('user_id');

        $studentModel = new StudentsModels();
        $student = $studentModel->where('student_id', $userId)->first();

        if ($student) {
            $takesModel->insert([
                'student_id' => $student['student_id'],
                'course_id'  => $course_id,
                'enroll_date'=> date('Y-m-d')
            ]);

            return redirect()->to(site_url('user/mycourses'))->with('success', 'Course berhasil diambil!');
        } else {
            return redirect()->back()->with('error', 'Student tidak ditemukan!');
        }
    }

    public function myCourses()
    {
        $takesModel = new TakesModels();

        $studentId = session()->get('user_id');

        $mycourses = $takesModel
            ->select('courses.course_name, courses.credits, takes.enroll_date')
            ->join('courses', 'courses.course_id = takes.course_id')
            ->where('takes.student_id', $studentId)
            ->findAll();

        $data = [
            'title'   => 'Course Saya',
            'content' => view('mycourses', ['mycourses' => $mycourses])
        ];

        return view('templateuser', $data);
    }
}