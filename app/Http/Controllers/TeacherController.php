<?php

namespace App\Http\Controllers;

use App\Models\Teachers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    // Get all teachers (Admin)
    public function index()
    {
        $teachers = Teachers::with('user')->get();

        return response()->json([
            'data' => $teachers
        ]);
    }

    // Admin creates teacher account
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'subject' => 'required|string',
            'phone' => 'nullable|string'
        ]);

        // Create user and teacher together
        $teacher = DB::transaction(function () use ($validated) {

            // Create user account
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'teacher'
            ]);

            // Create teacher profile
            return Teachers::create([
                'user_id' => $user->id,
                'subject' => $validated['subject'],
                'phone' => $validated['phone'] ?? null
            ]);
        });

        return response()->json([
            'message' => 'Teacher created successfully',
            'data' => $teacher->load('user')
        ], 201);
    }

    // Show one teacher (Admin)
    public function show($id)
    {
        $teacher = Teachers::with('user')->findOrFail($id);

        return response()->json([
            'data' => $teacher
        ]);
    }

    // Update teacher (Admin)
    public function update(Request $request, $id)
    {
        $teacher = Teachers::findOrFail($id);

        $validated = $request->validate([
            'subject' => 'sometimes|string',
            'phone' => 'nullable|string'
        ]);

        $teacher->update($validated);

        return response()->json([
            'message' => 'Teacher updated successfully',
            'data' => $teacher->load('user')
        ]);
    }

    // Delete teacher (Admin)
    public function destroy($id)
    {
        $teacher = Teachers::findOrFail($id);

        // Delete teacher's user account too (foreign key cascade)
        $teacher->user->delete();

        return response()->json([
            'message' => 'Teacher deleted successfully'
        ]);
    }

    // Teacher views own profile
    public function profile(Request $request)
    {
        $user = $request->user();

        $teacher = Teachers::where('user_id', $user->id)
            ->with('user')
            ->first();

        if (!$teacher) {
            return response()->json([
                'message' => 'Teacher profile not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Your profile',
            'data' => $teacher
        ]);
    }
}
