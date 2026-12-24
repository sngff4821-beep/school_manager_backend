<?php

namespace App\Http\Controllers;

use App\Models\Students;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Get all students
    public function index()
    {
        $students = Students::with('user')->get();

        return response()->json([
            'message' => 'All students',
            'data' => $students
        ]);
    }

    // Create student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:student,user_id',
            'major' => 'required|string|max:255',
            'year' => 'required|integer|min:1',
        ]);

        // Check user role
        $user = User::findOrFail($validated['user_id']);

        if ($user->role !== 'student') {
            return response()->json([
                'message' => 'This user is not a student.'
            ], 422);
        }

        $student = Students::create($validated);

        return response()->json([
            'message' => 'Student created successfully',
            'data' => $student->load('user')
        ], 201);
    }

    // Show one student
    public function show($id)
    {
        $student = Students::with('user')->findOrFail($id);

        return response()->json([
            'data' => $student
        ]);
    }

    // Update student
    public function update(Request $request, $id)
    {
        $student = Students::findOrFail($id);

        $validated = $request->validate([
            'major' => 'sometimes|required|string|max:255',
            'year' => 'sometimes|required|integer|min:1',
        ]);

        $student->update($validated);

        return response()->json([
            'message' => 'Student updated successfully',
            'data' => $student->load('user')
        ]);
    }

    // Delete student
    public function destroy($id)
    {
        $student = Students::findOrFail($id);

        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully'
        ]);
    }

    // Student views own profile
    public function profile(Request $request)
    {
        $student = Students::where('user_id', $request->user()->id)
            ->with('user')
            ->first();

        if (!$student) {
            return response()->json([
                'message' => 'Student profile not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Your profile',
            'data' => $student
        ]);
    }
}
