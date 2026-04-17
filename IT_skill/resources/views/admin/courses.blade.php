@extends('admin.layout')

@section('title', 'Manage Courses')

@section('header_title', 'Manage Courses')

@section('styles')
<style>
    .modal { transition: all 0.3s ease; }
    
    /* Desktop table view */
    @media (min-width: 641px) {
        .mobile-cards-view {
            display: none;
        }
        .desktop-table-view {
            display: block;
        }
    }
    
    /* Mobile cards view */
    @media (max-width: 640px) {
        .desktop-table-view {
            display: none;
        }
        .mobile-cards-view {
            display: block;
        }
        
        .course-card {
            background: white;
            border-radius: 1rem;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .course-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.75rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .course-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: #1f2937;
            flex: 1;
        }
        
        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-active {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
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
            word-break: break-word;
        }
        
        .card-actions {
            display: flex;
            gap: 1rem;
            margin-top: 0.75rem;
            padding-top: 0.75rem;
            justify-content: flex-end;
        }
        
        .edit-btn, .delete-btn {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .edit-btn {
            background: #eff6ff;
            color: #2563eb;
        }
        
        .edit-btn:hover {
            background: #dbeafe;
        }
        
        .delete-btn {
            background: #fef2f2;
            color: #dc2626;
        }
        
        .delete-btn:hover {
            background: #fee2e2;
        }
        
        .tech-tag {
            display: inline-block;
            background: #f3f4f6;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            color: #4b5563;
            margin: 0.125rem;
        }
    }
</style>
@endsection

@section('content')
<div class="mb-4 flex justify-end">
    <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 sm:px-4 sm:py-2 rounded-lg transition text-sm sm:text-base">
        <i class="fas fa-plus mr-2"></i> Add New Course
    </button>
</div>

<!-- Desktop Table View -->
<div class="desktop-table-view bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
           <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Icon</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Course Name</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden sm:table-cell">Description</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Technologies</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($courses as $course)
                <tr>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-900">{{ $course->id }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm">
                        @if($course->icon)
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-xl">
                                {!! $course->icon !!}
                            </div>
                        @else
                            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                                <i class="fas fa-book"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-sm font-medium text-gray-900">{{ $course->course_name }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500 hidden sm:table-cell">{{ Str::limit($course->description, 50) }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500 hidden md:table-cell">{{ Str::limit($course->technologies, 40) }}</td>
                    <td class="px-4 sm:px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-sm">
                        <button onclick="editCourse({{ json_encode($course) }})" class="text-blue-600 hover:text-blue-800 mr-3">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteCourse({{ $course->id }})" class="text-red-600 hover:text-red-800">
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
    @foreach($courses as $course)
    <div class="course-card">
       <div class="card-header">
            <div class="flex items-center gap-3 flex-1">
                @if($course->icon)
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-xl">
                        {!! $course->icon !!}
                    </div>
                @else
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                        <i class="fas fa-book"></i>
                    </div>
                @endif
                <div class="course-title">{{ $course->course_name }}</div>
            </div>
            <span class="status-badge {{ $course->is_active ? 'status-active' : 'status-inactive' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>
        
        <div class="card-row">
            <div class="card-label">ID:</div>
            <div class="card-value">#{{ $course->id }}</div>
        </div>
        
        <div class="card-row">
            <div class="card-label">Description:</div>
            <div class="card-value">{{ Str::limit($course->description, 100) ?: 'No description' }}</div>
        </div>
        
        @if($course->technologies)
        <div class="card-row">
            <div class="card-label">Technologies:</div>
            <div class="card-value">
                @foreach(explode(',', $course->technologies) as $tech)
                    <span class="tech-tag">{{ trim($tech) }}</span>
                @endforeach
            </div>
        </div>
        @endif
        
        <div class="card-actions">
            <button onclick="editCourse({{ json_encode($course) }})" class="edit-btn">
                <i class="fas fa-edit mr-1"></i> Edit
            </button>
            <button onclick="deleteCourse({{ $course->id }})" class="delete-btn">
                <i class="fas fa-trash mr-1"></i> Delete
            </button>
        </div>
    </div>
    @endforeach
    
    @if($courses->isEmpty())
    <div class="text-center py-8 text-gray-500">
        <i class="fas fa-book-open text-4xl mb-2"></i>
        <p>No courses available. Click "Add New Course" to create one.</p>
    </div>
    @endif
</div>

<!-- Add/Edit Modal -->
<div id="courseModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl w-full max-w-md p-4 sm:p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg sm:text-xl font-bold" id="modalTitle">Add Course</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <form id="courseForm">
            <input type="hidden" id="courseId">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Icon (Font Awesome HTML)</label>
                <input type="text" id="courseIcon" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder='<i class="fab fa-laravel"></i>'>
                <p class="text-xs text-gray-500 mt-1">Example: &lt;i class="fab fa-react"&gt;&lt;/i&gt; or &lt;i class="fas fa-code"&gt;&lt;/i&gt;</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Course Name</label>
                <input type="text" id="courseName" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="courseDesc" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Technologies (comma separated)</label>
                <input type="text" id="courseTech" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="React, Laravel, Python">
            </div>
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" id="courseActive" class="mr-2 w-4 h-4 text-blue-600"> 
                    <span class="text-sm text-gray-700">Active</span>
                </label>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition">Save Course</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    function openAddModal() {
        document.getElementById('modalTitle').innerText = 'Add Course';
        document.getElementById('courseForm').reset();
        document.getElementById('courseId').value = '';
        document.getElementById('courseModal').classList.remove('hidden');
        document.getElementById('courseModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    
    function editCourse(course) {
        document.getElementById('modalTitle').innerText = 'Edit Course';
        document.getElementById('courseId').value = course.id;
        document.getElementById('courseName').value = course.course_name;
        document.getElementById('courseIcon').value = course.icon || '';
        document.getElementById('courseDesc').value = course.description || '';
        document.getElementById('courseTech').value = course.technologies || '';
        document.getElementById('courseActive').checked = course.is_active == 1;
        document.getElementById('courseModal').classList.remove('hidden');
        document.getElementById('courseModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
        
    function closeModal() {
        document.getElementById('courseModal').classList.add('hidden');
        document.getElementById('courseModal').classList.remove('flex');
        document.body.style.overflow = '';
    }
    
    document.getElementById('courseForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('courseId').value;
        const url = id ? `/admin/update-course/${id}` : '/admin/add-course';
        const method = id ? 'PUT' : 'POST';
        
       const data = {
            course_name: document.getElementById('courseName').value,
            icon: document.getElementById('courseIcon').value,
            description: document.getElementById('courseDesc').value,
            technologies: document.getElementById('courseTech').value,
            is_active: document.getElementById('courseActive').checked ? 1 : 0,
            _token: csrfToken
        };
        
        try {
            const response = await fetch(url, {
                method: method,
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            
            if (response.ok && result.success) {
                location.reload();
            } else {
                alert(result.message || 'Error saving course');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error saving course. Please check console for details.');
        }
    });
    
    async function deleteCourse(id) {
        if (confirm('Are you sure you want to delete this course?')) {
            try {
                const response = await fetch(`/admin/delete-course/${id}`, {
                    method: 'DELETE',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-CSRF-TOKEN': csrfToken 
                    }
                });
                const result = await response.json();
                if (response.ok && result.success) {
                    location.reload();
                } else {
                    alert(result.message || 'Error deleting course');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error deleting course');
            }
        }
    }
    
    // Close modal on outside click
    document.getElementById('courseModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
</script>
@endsection