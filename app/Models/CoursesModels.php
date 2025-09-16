<?php

namespace App\Models;
use CodeIgniter\Model;

class CoursesModels extends Model 
{
    protected $table = 'courses';
    protected $primaryKey = 'course_id';
    protected $allowedFields = ['course_name', 'credits'];
}