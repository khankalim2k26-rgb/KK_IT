@extends('admin.layout')

@section('title', 'Attendance Management')

@section('header_title', 'Attendance Management')

@section('styles')
<style>
    .stat-card {
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    @media (max-width: 640px) {
        .desktop-table-view {
            display: none;
        }
        .mobile-cards-view {
            display: block;
        }
        
        .attendance-card {
            background: white;
            border-radius: 1rem;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .student-name {
            font-size: 1rem;
            font-weight: 700;
            color: #1f2937;
        }
        
        .card-row {
            display: flex;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .card-label {
            font-weight: 600;
            color: #4b5563;
            width: 35%;
            font-size: 0.875rem;
        }
        
        .card-value {
            color: #6b7280;
            width: 65%;
            font-size: 0.875rem;
        }
        
        .delete-btn {
            background: #fef2f2;
            color: #dc2626;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            width: 100%;
            margin-top: 0.5rem;
        }
        .delete-btn:hover {
            background: #fee2e2;
        }
    }
    
    @media (min-width: 641px) {
        .mobile-cards-view {
            display: none;
        }
        .desktop-table-view {
            display: block;
        }
    }
    
    .filter-card {
        background: white;
        border-radius: 1rem;
        padding: 1rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
</style>
@endsection

@section('content')
<!-- Statistics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="stat-card bg-white rounded-xl shadow-md p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Attendance</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalAttendance }}</p>
            </div>
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-calendar-check text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card bg-white rounded-xl shadow-md p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Today's Attendance</p>
                <p class="text-2xl font-bold text-green-600">{{ $todayAttendance }}</p>
            </div>
            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-calendar-day text-green-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card bg-white rounded-xl shadow-md p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Unique Students</p>
                <p class="text-2xl font-bold text-purple-600">{{ $uniqueStudents }}</p>
            </div>
            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card bg-white rounded-xl shadow-md p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Active Sessions</p>
                <p class="text-2xl font-bold text-orange-600">{{ $attendanceBySession->count() }}</p>
            </div>
            <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                <i class="fas fa-chalkboard text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="filter-card">
    <h3 class="font-bold text-gray-800 mb-3">Filter Attendance</h3>
    <div class="flex flex-wrap gap-3">
        <input type="date" id="startDate" class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        <span class="text-gray-500 self-center">to</span>
        <input type="date" id="endDate" class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        <button onclick="filterAttendance()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
            <i class="fas fa-search mr-1"></i> Filter
        </button>
        <button onclick="resetFilter()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
            <i class="fas fa-undo mr-1"></i> Reset
        </button>
    </div>
</div>

<!-- Desktop Table View -->
<div class="desktop-table-view bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Roll Number</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Session Name</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($attendances as $attendance)
                <tr>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-900">{{ $attendance->id }}</td>
                    <td class="px-4 sm:px-6 py-4">
                        <div class="flex items-center gap-2">
                            @if($attendance->profile_image)
                                <img src="/{{ $attendance->profile_image }}" class="w-8 h-8 rounded-full object-cover">
                            @else
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-gray-500 text-sm"></i>
                                </div>
                            @endif
                            <span class="text-sm font-medium text-gray-900">{{ $attendance->student_name }}</span>
                        </div>
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-sm font-mono text-gray-500">{{ $attendance->roll_number }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-600">{{ $attendance->session_name }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500">{{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d M Y') }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500">{{ \Carbon\Carbon::parse($attendance->attendance_time)->format('h:i A') }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm">
                        <button onclick="deleteAttendance({{ $attendance->id }})" class="text-red-600 hover:text-red-800">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Mobile Cards View -->
<div class="mobile-cards-view">
    @foreach($attendances as $attendance)
    <div class="attendance-card">
        <div class="card-header">
            <div class="flex items-center gap-2">
                @if($attendance->profile_image)
                    <img src="/{{ $attendance->profile_image }}" class="w-10 h-10 rounded-full object-cover">
                @else
                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-gray-500"></i>
                    </div>
                @endif
                <div class="student-name">{{ $attendance->student_name }}</div>
            </div>
            <button onclick="deleteAttendance({{ $attendance->id }})" class="text-red-600">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        <div class="card-row">
            <div class="card-label">Roll Number:</div>
            <div class="card-value">{{ $attendance->roll_number }}</div>
        </div>
        <div class="card-row">
            <div class="card-label">Session:</div>
            <div class="card-value">{{ $attendance->session_name }}</div>
        </div>
        <div class="card-row">
            <div class="card-label">Date:</div>
            <div class="card-value">{{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d M Y') }}</div>
        </div>
        <div class="card-row">
            <div class="card-label">Time:</div>
            <div class="card-value">{{ \Carbon\Carbon::parse($attendance->attendance_time)->format('h:i A') }}</div>
        </div>
    </div>
    @endforeach
</div>

@if($attendances->isEmpty())
<div class="text-center py-8 text-gray-500">
    <i class="fas fa-calendar-check text-5xl mb-3 text-gray-300"></i>
    <p>No attendance records found</p>
</div>
@endif

<!-- Session-wise Statistics -->
<div class="mt-6 bg-white rounded-xl shadow-md p-4">
    <h3 class="font-bold text-gray-800 mb-3">Attendance by Session</h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
        @foreach($attendanceBySession as $session)
        <div class="bg-gray-50 rounded-lg p-3 text-center">
            <p class="text-sm font-medium text-gray-600">{{ $session->session_name }}</p>
            <p class="text-xl font-bold text-blue-600">{{ $session->total }}</p>
        </div>
        @endforeach
    </div>
</div>
@endsection

@section('scripts')
<script>
    let csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    async function deleteAttendance(id) {
        if (confirm('Are you sure you want to delete this attendance record?')) {
            try {
                const response = await fetch(`/admin/delete-attendance/${id}`, {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });
                const result = await response.json();
                if (response.ok && result.success) {
                    location.reload();
                } else {
                    alert(result.message || 'Error deleting attendance');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error deleting attendance');
            }
        }
    }
    
    async function filterAttendance() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        if (!startDate || !endDate) {
            alert('Please select both start and end dates');
            return;
        }
        
        try {
            const response = await fetch('/admin/filter-attendance', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ start_date: startDate, end_date: endDate })
            });
            const result = await response.json();
            
            if (result.success) {
                // Update table with filtered data
                updateAttendanceTable(result.attendances);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error filtering attendance');
        }
    }
    
    function updateAttendanceTable(attendances) {
        const tbody = document.querySelector('.desktop-table-view tbody');
        const mobileContainer = document.querySelector('.mobile-cards-view');
        
        if (attendances.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center py-8 text-gray-500">No attendance records found</td></tr>';
            mobileContainer.innerHTML = '<div class="text-center py-8 text-gray-500">No attendance records found</div>';
            return;
        }
        
        // Update desktop table
        tbody.innerHTML = '';
        attendances.forEach(att => {
            const row = `
                <tr>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-900">${att.id}</td>
                    <td class="px-4 sm:px-6 py-4">
                        <div class="flex items-center gap-2">
                            ${att.profile_image ? `<img src="/${att.profile_image}" class="w-8 h-8 rounded-full object-cover">` : '<div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center"><i class="fas fa-user text-gray-500 text-sm"></i></div>'}
                            <span class="text-sm font-medium text-gray-900">${att.student_name}</span>
                        </div>
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-sm font-mono text-gray-500">${att.roll_number}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-600">${att.session_name}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500">${new Date(att.attendance_date).toLocaleDateString()}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500">${att.attendance_time}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm">
                        <button onclick="deleteAttendance(${att.id})" class="text-red-600 hover:text-red-800">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.innerHTML += row;
        });
        
        // Update mobile view
        mobileContainer.innerHTML = '';
        attendances.forEach(att => {
            const card = `
                <div class="attendance-card">
                    <div class="card-header">
                        <div class="flex items-center gap-2">
                            ${att.profile_image ? `<img src="/${att.profile_image}" class="w-10 h-10 rounded-full object-cover">` : '<div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center"><i class="fas fa-user text-gray-500"></i></div>'}
                            <div class="student-name">${att.student_name}</div>
                        </div>
                        <button onclick="deleteAttendance(${att.id})" class="text-red-600">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="card-row">
                        <div class="card-label">Roll Number:</div>
                        <div class="card-value">${att.roll_number}</div>
                    </div>
                    <div class="card-row">
                        <div class="card-label">Session:</div>
                        <div class="card-value">${att.session_name}</div>
                    </div>
                    <div class="card-row">
                        <div class="card-label">Date:</div>
                        <div class="card-value">${new Date(att.attendance_date).toLocaleDateString()}</div>
                    </div>
                    <div class="card-row">
                        <div class="card-label">Time:</div>
                        <div class="card-value">${att.attendance_time}</div>
                    </div>
                </div>
            `;
            mobileContainer.innerHTML += card;
        });
    }
    
    function resetFilter() {
        location.reload();
    }
</script>
@endsection