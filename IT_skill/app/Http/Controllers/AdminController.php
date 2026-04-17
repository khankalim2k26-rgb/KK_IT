<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash; 

class AdminController extends Controller
{
    // Show login page
    public function showLogin()
    {
        if (Session::get('admin_logged_in')) {
            return redirect('/admin/dashboard');
        }
        return view('admin.login');
    }
    
    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        // Check credentials from admins table (create this table first)
        $admin = DB::table('admins')
            ->where('email', $request->email)
            ->first();
        
        // Default admin if table doesn't exist yet
        if (!$admin && $request->email === 'admin@kkpadhoindia.com' && $request->password === 'admin123') {
            Session::put('admin_logged_in', true);
            Session::put('admin_email', $request->email);
            Session::put('admin_name', 'Admin User');
            return redirect('/admin/dashboard');
        }
        
        // If admins table exists, verify password
        if ($admin && $request->password === $admin->password) {
            Session::put('admin_logged_in', true);
            Session::put('admin_email', $admin->email);
            Session::put('admin_name', $admin->name);
            return redirect('/admin/dashboard');
        }
        
        return back()->withErrors(['error' => 'Invalid credentials']);
    }
    
    // Handle logout
    public function logout()
    {
        Session::forget(['admin_logged_in', 'admin_email', 'admin_name']);
        return redirect('/admin/login');
    }
    
    // Dashboard page
    public function dashboard()
    {
        if (!Session::get('admin_logged_in')) {
            return redirect('/admin/login');
        }
        
        $totalCourses = DB::table('courses')->count();
        $activeCourses = DB::table('courses')->where('is_active', 1)->count();
        $totalClasses = DB::table('classes')->count();
        $activeClasses = DB::table('classes')->where('is_active', 1)->count();
        
        return view('admin.dashboard', compact('totalCourses', 'activeCourses', 'totalClasses', 'activeClasses'));
    }
    
    // Courses management page
    public function coursesPage()
    {
        if (!Session::get('admin_logged_in')) {
            return redirect('/admin/login');
        }
        $courses = DB::table('courses')->orderBy('id', 'desc')->get();
        return view('admin.courses', compact('courses'));
    }
    
    // Classes management page
    public function classesPage()
    {
        if (!Session::get('admin_logged_in')) {
            return redirect('/admin/login');
        }
        $classes = DB::table('classes')->orderBy('id', 'desc')->get();
        return view('admin.classes', compact('classes'));
    }
    
// Add Course - Updated with icon
public function addCourse(Request $request)
{
    if (!Session::get('admin_logged_in')) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    
    $request->validate([
        'course_name' => 'required|string|max:255',
        'icon' => 'nullable|string',
        'description' => 'nullable|string',
        'technologies' => 'nullable|string',
        'is_active' => 'boolean'
    ]);
    
    $id = DB::table('courses')->insertGetId([
        'course_name' => $request->course_name,
        'icon' => $request->icon,
        'description' => $request->description,
        'technologies' => $request->technologies,
        'is_active' => $request->is_active ?? 1,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    return response()->json(['success' => true, 'message' => 'Course added successfully', 'id' => $id]);
}

// Update Course - Updated with icon
public function updateCourse(Request $request, $id)
{
    if (!Session::get('admin_logged_in')) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    
    $request->validate([
        'course_name' => 'required|string|max:255',
        'icon' => 'nullable|string',
        'description' => 'nullable|string',
        'technologies' => 'nullable|string',
        'is_active' => 'boolean'
    ]);
    
    DB::table('courses')->where('id', $id)->update([
        'course_name' => $request->course_name,
        'icon' => $request->icon,
        'description' => $request->description,
        'technologies' => $request->technologies,
        'is_active' => $request->is_active ?? 1,
        'updated_at' => now()
    ]);
    
    return response()->json(['success' => true, 'message' => 'Course updated successfully']);
}
    
    // Delete Course
    public function deleteCourse($id)
    {
        if (!Session::get('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        DB::table('courses')->where('id', $id)->delete();
        
        return response()->json(['success' => true, 'message' => 'Course deleted successfully']);
    }
    
    // Add Class
    public function addClass(Request $request)
    {
        if (!Session::get('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $request->validate([
                'class_name' => 'required|string|max:255',
                'icon' => 'nullable|string',
                'instructor' => 'required|string|max:255',
                'instructor_title' => 'nullable|string',
                'time_schedule' => 'required|string',
                'days' => 'nullable|string',
                'badge_text' => 'nullable|string',
                'seats_status' => 'nullable|string',
                'is_active' => 'boolean'
        ]);
        
        $id = DB::table('classes')->insertGetId([
            'class_name' => $request->class_name,
            'icon' => $request->icon,
            'instructor' => $request->instructor,
            'instructor_title' => $request->instructor_title,
            'time_schedule' => $request->time_schedule,
            'days' => $request->days,
            'badge_text' => $request->badge_text,
            'seats_status' => $request->seats_status,
            'is_active' => $request->is_active ?? 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        return response()->json(['success' => true, 'message' => 'Class added successfully', 'id' => $id]);
    }
    
    // Update Class
    public function updateClass(Request $request, $id)
    {
        if (!Session::get('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $request->validate([
            'class_name' => 'required|string|max:255',
             'icon' => 'nullable|string',
            'instructor' => 'required|string|max:255',
            'instructor_title' => 'nullable|string',
            'time_schedule' => 'required|string',
            'days' => 'nullable|string',
            'badge_text' => 'nullable|string',
            'seats_status' => 'nullable|string',
            'is_active' => 'boolean'
        ]);
        
        DB::table('classes')->where('id', $id)->update([
            'class_name' => $request->class_name,
             'icon' => $request->icon,
            'instructor' => $request->instructor,
            'instructor_title' => $request->instructor_title,
            'time_schedule' => $request->time_schedule,
            'days' => $request->days,
            'badge_text' => $request->badge_text,
            'seats_status' => $request->seats_status,
            'is_active' => $request->is_active ?? 1,
            'updated_at' => now()
        ]);
        
        return response()->json(['success' => true, 'message' => 'Class updated successfully']);
    }
    
    // Delete Class
    public function deleteClass($id)
    {
        if (!Session::get('admin_logged_in')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        DB::table('classes')->where('id', $id)->delete();
        
        return response()->json(['success' => true, 'message' => 'Class deleted successfully']);
    }

// Trainers management page
// Trainers management page
public function trainersPage()
{
    if (!Session::get('admin_logged_in')) {
        return redirect('/admin/login');
    }
    $trainers = DB::table('trainers')->orderBy('id', 'desc')->get();
    return view('admin.trainers', compact('trainers'));
}

// Add Trainer with file uploads
// Add Trainer with file uploads
public function addTrainer(Request $request)
{
    if (!Session::get('admin_logged_in')) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:trainers,email',
        'phone' => 'nullable|string|max:20',
        'state' => 'nullable|string|max:255',  // ADD THIS LINE
        'specialization' => 'nullable|string',
        'experience' => 'nullable|string',
        'bio' => 'nullable|string',
        'aadhar_number' => 'nullable|string|max:20',
        'pan_number' => 'nullable|string|max:20',
        'bank_name' => 'nullable|string|max:255',
        'account_holder_name' => 'nullable|string|max:255',
        'account_number' => 'nullable|string|max:50',
        'ifsc_code' => 'nullable|string|max:20',
        'upi_id' => 'nullable|string|max:100',
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'aadhar_image' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',
        'pan_image' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',
        'is_active' => 'boolean'
    ]);
    
    // Handle Profile Image Upload
    $profile_image = null;
    if ($request->hasFile('profile_image')) {
        $file = $request->file('profile_image');
        $filename = time() . '_profile_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/trainers'), $filename);
        $profile_image = 'uploads/trainers/' . $filename;
    }
    
    // Handle Aadhar Image Upload
    $aadhar_image = null;
    if ($request->hasFile('aadhar_image')) {
        $file = $request->file('aadhar_image');
        $filename = time() . '_aadhar_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/trainers'), $filename);
        $aadhar_image = 'uploads/trainers/' . $filename;
    }
    
    // Handle PAN Image Upload
    $pan_image = null;
    if ($request->hasFile('pan_image')) {
        $file = $request->file('pan_image');
        $filename = time() . '_pan_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/trainers'), $filename);
        $pan_image = 'uploads/trainers/' . $filename;
    }
    
    $id = DB::table('trainers')->insertGetId([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'state' => $request->state,  // ADD THIS LINE
        'specialization' => $request->specialization,
        'experience' => $request->experience,
        'bio' => $request->bio,
        'profile_image' => $profile_image,
        'aadhar_number' => $request->aadhar_number,
        'aadhar_image' => $aadhar_image,
        'pan_number' => $request->pan_number,
        'pan_image' => $pan_image,
        'bank_name' => $request->bank_name,
        'account_holder_name' => $request->account_holder_name,
        'account_number' => $request->account_number,
        'confirm_account_number' => $request->account_number,
        'ifsc_code' => $request->ifsc_code,
        'upi_id' => $request->upi_id,
        'kyc_status' => 'pending',
        'is_active' => $request->is_active ?? 1,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    return response()->json(['success' => true, 'message' => 'Trainer added successfully', 'id' => $id]);
}

// Update Trainer with file uploads
// Update Trainer with file uploads
public function updateTrainer(Request $request, $id)
{
    if (!Session::get('admin_logged_in')) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:trainers,email,'.$id,
        'phone' => 'nullable|string|max:20',
        'state' => 'nullable|string|max:255',  // ADD THIS LINE
        'specialization' => 'nullable|string',
        'experience' => 'nullable|string',
        'bio' => 'nullable|string',
        'aadhar_number' => 'nullable|string|max:20',
        'pan_number' => 'nullable|string|max:20',
        'bank_name' => 'nullable|string|max:255',
        'account_holder_name' => 'nullable|string|max:255',
        'account_number' => 'nullable|string|max:50',
        'ifsc_code' => 'nullable|string|max:20',
        'upi_id' => 'nullable|string|max:100',
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'aadhar_image' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',
        'pan_image' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',
        'is_active' => 'boolean'
    ]);
    
    // Get existing trainer data
    $trainer = DB::table('trainers')->where('id', $id)->first();
    
    // Handle Profile Image Upload
    $profile_image = $trainer->profile_image;
    if ($request->hasFile('profile_image')) {
        if ($profile_image && file_exists(public_path($profile_image))) {
            unlink(public_path($profile_image));
        }
        $file = $request->file('profile_image');
        $filename = time() . '_profile_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/trainers'), $filename);
        $profile_image = 'uploads/trainers/' . $filename;
    }
    
    // Handle Aadhar Image Upload
    $aadhar_image = $trainer->aadhar_image;
    if ($request->hasFile('aadhar_image')) {
        if ($aadhar_image && file_exists(public_path($aadhar_image))) {
            unlink(public_path($aadhar_image));
        }
        $file = $request->file('aadhar_image');
        $filename = time() . '_aadhar_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/trainers'), $filename);
        $aadhar_image = 'uploads/trainers/' . $filename;
    }
    
    // Handle PAN Image Upload
    $pan_image = $trainer->pan_image;
    if ($request->hasFile('pan_image')) {
        if ($pan_image && file_exists(public_path($pan_image))) {
            unlink(public_path($pan_image));
        }
        $file = $request->file('pan_image');
        $filename = time() . '_pan_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/trainers'), $filename);
        $pan_image = 'uploads/trainers/' . $filename;
    }
    
    // Handle file removal if requested
    if ($request->remove_profile == '1') {
        if ($profile_image && file_exists(public_path($profile_image))) {
            unlink(public_path($profile_image));
        }
        $profile_image = null;
    }
    if ($request->remove_aadhar == '1') {
        if ($aadhar_image && file_exists(public_path($aadhar_image))) {
            unlink(public_path($aadhar_image));
        }
        $aadhar_image = null;
    }
    if ($request->remove_pan == '1') {
        if ($pan_image && file_exists(public_path($pan_image))) {
            unlink(public_path($pan_image));
        }
        $pan_image = null;
    }
    
    DB::table('trainers')->where('id', $id)->update([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'state' => $request->state,  // ADD THIS LINE
        'specialization' => $request->specialization,
        'experience' => $request->experience,
        'bio' => $request->bio,
        'profile_image' => $profile_image,
        'aadhar_number' => $request->aadhar_number,
        'aadhar_image' => $aadhar_image,
        'pan_number' => $request->pan_number,
        'pan_image' => $pan_image,
        'bank_name' => $request->bank_name,
        'account_holder_name' => $request->account_holder_name,
        'account_number' => $request->account_number,
        'ifsc_code' => $request->ifsc_code,
        'upi_id' => $request->upi_id,
        'kyc_status' => $request->kyc_status ?? 'pending',
        'is_active' => $request->is_active ?? 1,
        'updated_at' => now()
    ]);
    
    return response()->json(['success' => true, 'message' => 'Trainer updated successfully']);
}

// Delete Trainer with file cleanup
public function deleteTrainer($id)
{
    if (!Session::get('admin_logged_in')) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    
    $trainer = DB::table('trainers')->where('id', $id)->first();
    
    // Delete profile image
    if ($trainer->profile_image && file_exists(public_path($trainer->profile_image))) {
        unlink(public_path($trainer->profile_image));
    }
    
    // Delete aadhar image
    if ($trainer->aadhar_image && file_exists(public_path($trainer->aadhar_image))) {
        unlink(public_path($trainer->aadhar_image));
    }
    
    // Delete pan image
    if ($trainer->pan_image && file_exists(public_path($trainer->pan_image))) {
        unlink(public_path($trainer->pan_image));
    }
    
    DB::table('trainers')->where('id', $id)->delete();
    
    return response()->json(['success' => true, 'message' => 'Trainer deleted successfully']);
}


// Students management page
public function studentsPage()
{
    if (!Session::get('admin_logged_in')) {
        return redirect('/admin/login');
    }
    $students = DB::table('students')->orderBy('id', 'desc')->get();
    return view('admin.students', compact('students'));
}

// Add Student - Auto generate roll number
public function addStudent(Request $request)
{
    if (!Session::get('admin_logged_in')) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email',
        'phone' => 'nullable|string|max:20',
        'state' => 'nullable|string|max:255',
        'password' => 'required|string|min:6',
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'is_active' => 'boolean'
    ]);
    
    // Generate unique roll number
    $maxRoll = DB::table('students')
        ->select(DB::raw('MAX(CAST(roll_number AS UNSIGNED)) as max_roll'))
        ->value('max_roll');
    
    $rollNumber = $maxRoll ? (string)($maxRoll + 1) : '100001';
    
    // Handle Profile Image Upload
    $profile_image = null;
    if ($request->hasFile('profile_image')) {
        try {
            // Create directory if not exists
            if (!file_exists(public_path('uploads/students'))) {
                mkdir(public_path('uploads/students'), 0777, true);
            }
            $file = $request->file('profile_image');
            $filename = time() . '_student_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/students'), $filename);
            $profile_image = 'uploads/students/' . $filename;
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to upload image: ' . $e->getMessage()], 500);
        }
    }
    
    try {
        $id = DB::table('students')->insertGetId([
            'roll_number' => $rollNumber,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'state' => $request->state,
            'profile_image' => $profile_image,
            'is_active' => $request->is_active ?? 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        return response()->json(['success' => true, 'message' => 'Student added successfully', 'id' => $id, 'roll_number' => $rollNumber]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
    }
}
// Update Student
public function updateStudent(Request $request, $id)
{
    if (!Session::get('admin_logged_in')) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email,'.$id,
        'phone' => 'nullable|string|max:20',
        'state' => 'nullable|string|max:255',
        'password' => 'nullable|string|min:6',
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'is_active' => 'boolean'
    ]);
    
    // Get existing student data
    $student = DB::table('students')->where('id', $id)->first();
    
    if (!$student) {
        return response()->json(['success' => false, 'message' => 'Student not found'], 404);
    }
    
    // Handle Profile Image Upload
    $profile_image = $student->profile_image;
    if ($request->hasFile('profile_image')) {
        try {
            // Delete old image
            if ($profile_image && file_exists(public_path($profile_image))) {
                unlink(public_path($profile_image));
            }
            $file = $request->file('profile_image');
            $filename = time() . '_student_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/students'), $filename);
            $profile_image = 'uploads/students/' . $filename;
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to upload image'], 500);
        }
    }
    
    // Handle file removal
    if ($request->remove_profile == '1') {
        if ($profile_image && file_exists(public_path($profile_image))) {
            unlink(public_path($profile_image));
        }
        $profile_image = null;
    }
    
    // Prepare update data
    $updateData = [
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'state' => $request->state,
        'profile_image' => $profile_image,
        'is_active' => $request->is_active ?? 1,
        'updated_at' => now()
    ];
    
    // Only update password if provided
    if ($request->filled('password')) {
        $updateData['password'] = Hash::make($request->password);
    }
    
    try {
        DB::table('students')->where('id', $id)->update($updateData);
        return response()->json(['success' => true, 'message' => 'Student updated successfully']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
    }
}

// Delete Student
public function deleteStudent($id)
{
    if (!Session::get('admin_logged_in')) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    
    $student = DB::table('students')->where('id', $id)->first();
    
    // Delete profile image
    if ($student->profile_image && file_exists(public_path($student->profile_image))) {
        unlink(public_path($student->profile_image));
    }
    
    DB::table('students')->where('id', $id)->delete();
    
    return response()->json(['success' => true, 'message' => 'Student deleted successfully']);
}


// Attendance management page
public function attendancePage()
{
    if (!Session::get('admin_logged_in')) {
        return redirect('/admin/login');
    }
    
    // Get all attendance records with student details
    $attendances = DB::table('attendances')
        ->leftJoin('students', 'attendances.student_id', '=', 'students.id')
        ->select('attendances.*', 'students.name as student_name', 'students.email as student_email', 'students.profile_image')
        ->orderBy('attendances.id', 'desc')
        ->get();
    
    // Get statistics
    $totalAttendance = DB::table('attendances')->count();
    $todayAttendance = DB::table('attendances')
        ->whereDate('attendance_date', now()->toDateString())
        ->count();
    
    // Get unique students count
    $uniqueStudents = DB::table('attendances')
        ->distinct('student_id')
        ->count('student_id');
    
    // Get attendance by session
    $attendanceBySession = DB::table('attendances')
        ->select('session_name', DB::raw('count(*) as total'))
        ->groupBy('session_name')
        ->get();
    
    return view('admin.attendance', compact('attendances', 'totalAttendance', 'todayAttendance', 'uniqueStudents', 'attendanceBySession'));
}

// Get attendance details for a specific student
public function getStudentAttendance($studentId)
{
    if (!Session::get('admin_logged_in')) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    
    $attendances = DB::table('attendances')
        ->where('student_id', $studentId)
        ->orderBy('id', 'desc')
        ->get();
    
    return response()->json(['success' => true, 'attendances' => $attendances]);
}

// Delete attendance record
public function deleteAttendance($id)
{
    if (!Session::get('admin_logged_in')) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    
    DB::table('attendances')->where('id', $id)->delete();
    
    return response()->json(['success' => true, 'message' => 'Attendance record deleted successfully']);
}

// Filter attendance by date range
public function filterAttendance(Request $request)
{
    if (!Session::get('admin_logged_in')) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    
    $request->validate([
        'start_date' => 'required|date',
        'end_date' => 'required|date'
    ]);
    
    $attendances = DB::table('attendances')
        ->leftJoin('students', 'attendances.student_id', '=', 'students.id')
        ->select('attendances.*', 'students.name as student_name', 'students.email as student_email')
        ->whereBetween('attendance_date', [$request->start_date, $request->end_date])
        ->orderBy('attendance_date', 'desc')
        ->get();
    
    return response()->json(['success' => true, 'attendances' => $attendances]);
}
}