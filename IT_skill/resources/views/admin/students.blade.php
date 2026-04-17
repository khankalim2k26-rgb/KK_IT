@extends('admin.layout')

@section('title', 'Manage Students')

@section('header_title', 'Manage Students')

@section('styles')
<style>
    .modal { transition: all 0.3s ease; }
    
    @media (min-width: 641px) {
        .mobile-cards-view { display: none; }
        .desktop-table-view { display: block; }
    }
    
    @media (max-width: 640px) {
        .desktop-table-view { display: none; }
        .mobile-cards-view { display: block; }
        
        .student-card {
            background: white;
            border-radius: 1rem;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.75rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .student-name { font-size: 1.125rem; font-weight: 700; color: #1f2937; }
        .status-badge { padding: 0.25rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .status-active { background: #d1fae5; color: #065f46; }
        .status-inactive { background: #fee2e2; color: #991b1b; }
        
        .card-row { display: flex; padding: 0.5rem 0; border-bottom: 1px solid #f3f4f6; }
        .card-label { font-weight: 600; color: #4b5563; width: 35%; font-size: 0.875rem; }
        .card-value { color: #6b7280; width: 65%; font-size: 0.875rem; }
        .card-actions { display: flex; gap: 1rem; margin-top: 0.75rem; justify-content: flex-end; }
        .edit-btn, .delete-btn { padding: 0.5rem 1rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 500; }
        .edit-btn { background: #eff6ff; color: #2563eb; }
        .delete-btn { background: #fef2f2; color: #dc2626; }
    }
</style>
@endsection

@section('content')
<div class="mb-4 flex justify-end">
    <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 sm:px-4 sm:py-2 rounded-lg transition">
        <i class="fas fa-plus mr-2"></i> Add New Student
    </button>
</div>

<!-- Desktop Table View -->
<div class="desktop-table-view bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Roll Number</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">State</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($students as $student)
                <tr>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-900">{{ $student->id }}</td>
                    <td class="px-4 sm:px-6 py-4">
                        @if($student->profile_image)
                            <img src="/{{ $student->profile_image }}" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-gray-500"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-sm font-mono text-gray-900">{{ $student->roll_number }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm font-medium text-gray-900">{{ $student->name }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500">{{ $student->email }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500">{{ $student->phone ?: '-' }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500">{{ $student->state ?: '-' }}</td>
                    <td class="px-4 sm:px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $student->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $student->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-sm">
                        <button onclick="viewStudent({{ json_encode($student) }})" class="text-green-600 hover:text-green-800 mr-2" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button onclick="editStudent({{ json_encode($student) }})" class="text-blue-600 hover:text-blue-800 mr-2">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteStudent({{ $student->id }})" class="text-red-600 hover:text-red-800">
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
    @foreach($students as $student)
    <div class="student-card">
        <div class="card-header">
            <div class="flex items-center gap-3">
                @if($student->profile_image)
                    <img src="/{{ $student->profile_image }}" class="w-10 h-10 rounded-full object-cover">
                @else
                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-gray-500"></i>
                    </div>
                @endif
                <div class="student-name">{{ $student->name }}</div>
            </div>
            <span class="status-badge {{ $student->is_active ? 'status-active' : 'status-inactive' }}">
                {{ $student->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>
        <div class="card-row">
            <div class="card-label">Roll Number:</div>
            <div class="card-value">{{ $student->roll_number }}</div>
        </div>
        <div class="card-row">
            <div class="card-label">Email:</div>
            <div class="card-value">{{ $student->email }}</div>
        </div>
        <div class="card-row">
            <div class="card-label">Phone:</div>
            <div class="card-value">{{ $student->phone ?: '-' }}</div>
        </div>
        <div class="card-row">
            <div class="card-label">State:</div>
            <div class="card-value">{{ $student->state ?: '-' }}</div>
        </div>
        <div class="card-actions">
            <button onclick="viewStudent({{ json_encode($student) }})" class="edit-btn"><i class="fas fa-eye mr-1"></i> View</button>
            <button onclick="editStudent({{ json_encode($student) }})" class="edit-btn"><i class="fas fa-edit mr-1"></i> Edit</button>
            <button onclick="deleteStudent({{ $student->id }})" class="delete-btn"><i class="fas fa-trash mr-1"></i> Delete</button>
        </div>
    </div>
    @endforeach
</div>

<!-- Add/Edit Modal -->
<div id="studentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl w-full max-w-md p-4 sm:p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg sm:text-xl font-bold" id="modalTitle">Add Student</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        
        <form id="studentForm" enctype="multipart/form-data">
            <input type="hidden" id="studentId">
            <input type="hidden" id="removeProfile" value="0">
            
            <!-- Auto-generated Roll Number Display -->
            <div class="mb-3 bg-blue-50 rounded-lg p-3">
                <label class="block text-sm font-medium text-blue-700 mb-1">Roll Number (Auto-generated)</label>
                <div class="text-lg font-mono font-bold text-blue-800" id="autoRollNumber">Will be generated automatically</div>
                <p class="text-xs text-blue-600 mt-1">Roll number will be auto-generated when you save</p>
            </div>
            
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Profile Image</label>
                <input type="file" id="profileImage" accept="image/jpeg,image/png,image/jpg,image/gif" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-500 mt-1">Allowed: JPG, PNG, GIF (Max 2MB)</p>
                <div id="currentProfileContainer" class="hidden mt-2 flex items-center gap-3">
                    <img id="currentProfileImage" src="" class="w-16 h-16 rounded-full object-cover border">
                    <button type="button" onclick="removeCurrentFile()" class="text-red-500 text-sm hover:text-red-700">Remove</button>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                <input type="text" id="name" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                <input type="email" id="email" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="text" id="phone" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                <input type="text" id="state" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="password" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" placeholder="Enter password for new student">
                <p class="text-xs text-gray-500 mt-1">Minimum 6 characters</p>
            </div>
            
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" id="isActive" class="mr-2 w-4 h-4 text-blue-600" checked> 
                    <span class="text-sm text-gray-700">Active</span>
                </label>
            </div>
            
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition">Save Student</button>
        </form>
    </div>
</div>

<!-- View Student Modal -->
<div id="viewStudentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl w-full max-w-md p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-800">Student Details</h3>
            <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <div id="viewContent"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    function openAddModal() {
        document.getElementById('modalTitle').innerText = 'Add Student';
        document.getElementById('studentForm').reset();
        document.getElementById('studentId').value = '';
        document.getElementById('removeProfile').value = '0';
        document.getElementById('currentProfileContainer').classList.add('hidden');
        document.getElementById('password').required = true;
        document.getElementById('autoRollNumber').innerHTML = 'Will be generated automatically';
        document.getElementById('autoRollNumber').className = 'text-sm text-gray-500';
        document.getElementById('studentModal').classList.remove('hidden');
        document.getElementById('studentModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    
    function removeCurrentFile() {
        if (confirm('Remove this image?')) {
            document.getElementById('removeProfile').value = '1';
            document.getElementById('currentProfileContainer').classList.add('hidden');
            document.getElementById('profileImage').value = '';
        }
    }
    
    function editStudent(student) {
        document.getElementById('modalTitle').innerText = 'Edit Student';
        document.getElementById('studentId').value = student.id;
        document.getElementById('removeProfile').value = '0';
        document.getElementById('name').value = student.name;
        document.getElementById('email').value = student.email;
        document.getElementById('phone').value = student.phone || '';
        document.getElementById('state').value = student.state || '';
        document.getElementById('password').required = false;
        document.getElementById('password').placeholder = 'Leave blank to keep current password';
        document.getElementById('isActive').checked = student.is_active == 1;
        
        // Show roll number for edit
        document.getElementById('autoRollNumber').innerHTML = student.roll_number;
        document.getElementById('autoRollNumber').className = 'text-lg font-mono font-bold text-blue-800';
        
        // Profile image preview
        if (student.profile_image) {
            document.getElementById('currentProfileImage').src = '/' + student.profile_image;
            document.getElementById('currentProfileContainer').classList.remove('hidden');
        } else {
            document.getElementById('currentProfileContainer').classList.add('hidden');
        }
        
        document.getElementById('studentModal').classList.remove('hidden');
        document.getElementById('studentModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    
    function viewStudent(student) {
        const content = `
            <div class="space-y-4">
                <div class="text-center">
                    ${student.profile_image ? 
                        `<img src="/${student.profile_image}" class="w-24 h-24 rounded-full object-cover mx-auto border-4 border-blue-200">` : 
                        `<div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center mx-auto">
                            <i class="fas fa-user text-4xl text-gray-500"></i>
                         </div>`
                    }
                </div>
                <div class="border-b pb-2">
                    <h4 class="font-bold text-lg text-blue-600">Personal Information</h4>
                </div>
                <div class="space-y-2">
                    <div><label class="font-semibold text-gray-600 w-32 inline-block">Roll Number:</label> <span class="text-gray-800">${student.roll_number}</span></div>
                    <div><label class="font-semibold text-gray-600 w-32 inline-block">Name:</label> <span class="text-gray-800">${student.name}</span></div>
                    <div><label class="font-semibold text-gray-600 w-32 inline-block">Email:</label> <span class="text-gray-800">${student.email}</span></div>
                    <div><label class="font-semibold text-gray-600 w-32 inline-block">Phone:</label> <span class="text-gray-800">${student.phone || '-'}</span></div>
                    <div><label class="font-semibold text-gray-600 w-32 inline-block">State:</label> <span class="text-gray-800">${student.state || '-'}</span></div>
                    <div><label class="font-semibold text-gray-600 w-32 inline-block">Status:</label> 
                        <span class="px-2 py-1 text-xs rounded-full ${student.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                            ${student.is_active ? 'Active' : 'Inactive'}
                        </span>
                    </div>
                    <div><label class="font-semibold text-gray-600 w-32 inline-block">Joined:</label> <span class="text-gray-800">${new Date(student.created_at).toLocaleDateString()}</span></div>
                </div>
            </div>
        `;
        document.getElementById('viewContent').innerHTML = content;
        document.getElementById('viewStudentModal').classList.remove('hidden');
        document.getElementById('viewStudentModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    
    function closeViewModal() {
        document.getElementById('viewStudentModal').classList.add('hidden');
        document.getElementById('viewStudentModal').classList.remove('flex');
        document.body.style.overflow = '';
    }
    
    function closeModal() {
        document.getElementById('studentModal').classList.add('hidden');
        document.getElementById('studentModal').classList.remove('flex');
        document.body.style.overflow = '';
    }
    
    document.getElementById('studentForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('studentId').value;
        const url = id ? `/admin/update-student/${id}` : '/admin/add-student';
        
        const formData = new FormData();
        formData.append('_token', csrfToken);
        if (id) formData.append('_method', 'PUT');
        
        formData.append('name', document.getElementById('name').value);
        formData.append('email', document.getElementById('email').value);
        formData.append('phone', document.getElementById('phone').value);
        formData.append('state', document.getElementById('state').value);
        formData.append('is_active', document.getElementById('isActive').checked ? 1 : 0);
        
        const password = document.getElementById('password').value;
        if (password) formData.append('password', password);
        
        const profileImage = document.getElementById('profileImage').files[0];
        if (profileImage) formData.append('profile_image', profileImage);
        
        formData.append('remove_profile', document.getElementById('removeProfile').value);
        
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                body: formData
            });
            const result = await response.json();
            if (response.ok && result.success) {
                location.reload();
            } else {
                alert(result.message || 'Error saving student');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error saving student');
        }
    });
    
    async function deleteStudent(id) {
        if (confirm('Are you sure you want to delete this student?')) {
            try {
                const response = await fetch(`/admin/delete-student/${id}`, {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });
                const result = await response.json();
                if (response.ok && result.success) {
                    location.reload();
                } else {
                    alert(result.message || 'Error deleting student');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error deleting student');
            }
        }
    }
    
    document.getElementById('studentModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
    document.getElementById('viewStudentModal').addEventListener('click', function(e) {
        if (e.target === this) closeViewModal();
    });
</script>
@endsection