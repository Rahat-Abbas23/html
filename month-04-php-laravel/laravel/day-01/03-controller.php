<?php
// Laravel Day 1, controller
namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'class' => 'required|string|max:20',
        ]);
        Student::create($validated);
        return redirect()->route('students.index');
    }
}
