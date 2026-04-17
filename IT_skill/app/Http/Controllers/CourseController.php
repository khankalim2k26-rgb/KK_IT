<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CourseController extends Controller
{
    public function index()
    {
        return view('home');
    }
    
// Add these methods to your existing CourseController.php

public function registerStudent(Request $request)
{
    // Validate request
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email',
        'phone' => 'nullable|string|max:20',
        'password' => 'required|string|min:8',
        'state' => 'required|string|max:255',
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);
    
    // Generate unique 6-digit roll number
    $rollNumber = $this->generateRollNumber();
    
    // Handle Profile Image Upload
    $profile_image = null;
    if ($request->hasFile('profile_image')) {
        $file = $request->file('profile_image');
        $filename = time() . '_student_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/students'), $filename);
        $profile_image = 'uploads/students/' . $filename;
    }
    
    // Insert student data
    $studentId = DB::table('students')->insertGetId([
        'roll_number' => $rollNumber,
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
        'state' => $request->state,
        'profile_image' => $profile_image,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    return response()->json([
        'success' => true,
        'message' => 'Student registered successfully',
        'roll_number' => $rollNumber,
        'student_id' => $studentId
    ]);
}

public function loginStudent(Request $request)
{
    // Validate request
    $request->validate([
        'roll_number' => 'required|string',
        'password' => 'required|string'
    ]);
    
    // Fetch student by roll number
    $student = DB::table('students')
        ->where('roll_number', $request->roll_number)
        ->first();
    
    // Check if student exists and password matches
    if ($student && Hash::check($request->password, $student->password)) {
        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'name' => $student->name,
            'student_id' => $student->id,
            'roll_number' => $student->roll_number,
            'email' => $student->email
        ]);
    }
    
    return response()->json([
        'success' => false,
        'message' => 'Invalid roll number or password'
    ], 401);
}

private function generateRollNumber()
{
    $maxRoll = DB::table('students')
        ->select(DB::raw('MAX(CAST(roll_number AS UNSIGNED)) as max_roll'))
        ->value('max_roll');
    
    if (!$maxRoll) {
        return '100001';
    }
    
    $nextRoll = $maxRoll + 1;
    return (string) $nextRoll;
}

    public function markAttendance(Request $request)
{
    $request->validate([
        'student_id'   => 'required|integer|exists:students,id',
        'roll_number'  => 'required|string',
        'session_name' => 'required|string|max:255',
        'session_id'   => 'nullable|string',
        'qr_data'      => 'nullable|array'
    ]);

    // Prevent duplicate attendance on the same day for the same session
    $existing = DB::table('attendances')
        ->where('student_id', $request->student_id)
        ->where('session_name', $request->session_name)
        ->where('attendance_date', now()->toDateString())
        ->first();

    if ($existing) {
        return response()->json([
            'success' => true,
            'message' => 'Attendance already marked for today'
        ]);
    }

    $attendanceId = DB::table('attendances')->insertGetId([
        'student_id'      => $request->student_id,
        'roll_number'     => $request->roll_number,
        'session_id'      => $request->session_id,
        'session_name'    => $request->session_name,
        'qr_data'         => json_encode($request->qr_data ?? []),
        'attendance_date' => now()->toDateString(),
        'attendance_time' => now()->toTimeString(),
        'created_at'      => now(),
        'updated_at'      => now()
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Attendance marked successfully',
        'attendance_id' => $attendanceId
    ]);
}

public function getCourses()
{
    $courses = DB::table('courses')
        ->where('is_active', 1)
        ->orderBy('id', 'asc')
        ->get();
    
    return response()->json([
        'success' => true,
        'courses' => $courses
    ]);
}

public function getClasses()
{
    $classes = DB::table('classes')
        ->where('is_active', 1)
        ->orderBy('id', 'asc')
        ->get();
    
    return response()->json([
        'success' => true,
        'classes' => $classes
    ]);
}

public function about()
{
    return view('about');
}

public function privacy()
{
    return view('privacy');
}
}