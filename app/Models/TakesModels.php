<?php

namespace App\Models;
use CodeIgniter\Model;

class TakesModels extends Model {
    protected $table = 'takes';
    protected $allowedFields = ['student_id', 'course_id', 'enroll_date'];
}