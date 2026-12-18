<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $student = Student::all();

        return response()->json([
            'success' => true,
            'message' => 'ดึงข้อมูลสำเร็จ',
            'data' => $student,
        ]);

    }

    public function show($id)
    {

        $student = Student::find($id);

        if (! $student) {
            return response()->json([
                'success' => false,
                'message' => 'ไม่พบข้อมูล',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'ดึงข้อมูลสำเร็จ',
            'data' => $student,
        ]);

    }

    public function store(Request $request)
    {
        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'gender' => $request->gender,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'เพิ่มข้อมูลสำเร็จ',
        ], 201);

    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'แก้ไขข้อมูลสำเร็จ',
        ], 200);
    }

    public function delete(Student $student)
    {
        $student->delete();

        return response()->json([
            'success' => true,
            'message' => 'ลบขอมูลสำเร็จ',

        ], 200);

    }
}
