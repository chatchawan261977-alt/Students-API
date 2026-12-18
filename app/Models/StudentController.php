<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentController extends Model
{
    public function index()
    {
        $students = Student::all();

        return $students;

    }
}
