<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModels extends Model 
{
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    protected $allowedFields = ['username', 'password', 'role', 'full_name'];

    public function getUserAndStudentData()
    {
        return $this->select('users.user_id, users.username, users.full_name, users.role, students.student_id, students.entry_year')
                    ->join('students', 'students.student_id = users.user_id', 'left')
                    ->findAll();
    }

    public function getStudentDetails($userId)
    {
        return $this->select('users.user_id, users.username, users.full_name, students.entry_year, students.student_id')
                    ->join('students', 'students.student_id = users.user_id', 'left')
                    ->where('users.user_id', $userId)
                    ->first();
    }
}