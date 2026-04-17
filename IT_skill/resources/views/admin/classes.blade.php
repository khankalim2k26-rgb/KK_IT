@extends('admin.layout')

@section('title', 'Manage Live Classes')

@section('header_title', 'Manage Live Classes')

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
        
        .class-card {
            background: white;
            border-radius: 1rem;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .class-card:hover {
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
        
        .class-title {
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
        
        .instructor-name {
            font-weight: 600;
            color: #1f2937;
        }
        
        .instructor-title {
            font-size: 0.75rem;
            color: #6b7280;
        }
    }
</style>
@endsection

@section('content')
<div class="mb-4 flex justify-end">
    <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 sm:px-4 sm:py-2 rounded-lg transition text-sm sm:text-base">
        <i class="fas fa-plus mr-2"></i> Add New Class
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
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Class Name</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Instructor</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden sm:table-cell">Time</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">Days</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden lg:table-cell">Badge</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden xl:table-cell">Seats</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($classes as $class)
                <tr>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-900">{{ $class->id }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm">
                        @if($class->icon)
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-xl">
                                {!! $class->icon !!}
                            </div>
                        @else
                            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                                <i class="fas fa-chalkboard-user"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-sm font-medium text-gray-900">{{ $class->class_name }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500">
                        {{ $class->instructor }}
                        @if($class->instructor_title)
                            <br><small class="text-xs text-gray-400">{{ $class->instructor_title }}</small>
                        @endif
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500 hidden sm:table-cell">{{ $class->time_schedule }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500 hidden md:table-cell">{{ $class->days ?: '-' }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500 hidden lg:table-cell">
                        @if($class->badge_text)
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">{{ $class->badge_text }}</span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500 hidden xl:table-cell">
                        @if($class->seats_status)
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">{{ $class->seats_status }}</span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 sm:px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $class->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $class->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-sm">
                        <button onclick="editClass({{ json_encode($class) }})" class="text-blue-600 hover:text-blue-800 mr-3">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteClass({{ $class->id }})" class="text-red-600 hover:text-red-800">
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
    @foreach($classes as $class)
    <div class="class-card">
       <div class="card-header">
            <div class="flex items-center gap-3 flex-1">
                @if($class->icon)
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-xl">
                        {!! $class->icon !!}
                    </div>
                @else
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                        <i class="fas fa-chalkboard-user"></i>
                    </div>
                @endif
                <div class="class-title">{{ $class->class_name }}</div>
            </div>
            <span class="status-badge {{ $class->is_active ? 'status-active' : 'status-inactive' }}">
                {{ $class->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>
        
        <div class="card-row">
            <div class="card-label">ID:</div>
            <div class="card-value">#{{ $class->id }}</div>
        </div>
        
        <div class="card-row">
            <div class="card-label">Instructor:</div>
            <div class="card-value">
                <div class="instructor-name">{{ $class->instructor }}</div>
                @if($class->instructor_title)
                    <div class="instructor-title">{{ $class->instructor_title }}</div>
                @endif
            </div>
        </div>
        
        <div class="card-row">
            <div class="card-label">Time:</div>
            <div class="card-value">{{ $class->time_schedule }}</div>
        </div>
        
        @if($class->days)
        <div class="card-row">
            <div class="card-label">Days:</div>
            <div class="card-value">{{ $class->days }}</div>
        </div>
        @endif
        
        @if($class->badge_text)
        <div class="card-row">
            <div class="card-label">Badge:</div>
            <div class="card-value">{{ $class->badge_text }}</div>
        </div>
        @endif
        
        @if($class->seats_status)
        <div class="card-row">
            <div class="card-label">Seats:</div>
            <div class="card-value">{{ $class->seats_status }}</div>
        </div>
        @endif
        
        <div class="card-actions">
            <button onclick="editClass({{ json_encode($class) }})" class="edit-btn">
                <i class="fas fa-edit mr-1"></i> Edit
            </button>
            <button onclick="deleteClass({{ $class->id }})" class="delete-btn">
                <i class="fas fa-trash mr-1"></i> Delete
            </button>
        </div>
    </div>
    @endforeach
    
    @if($classes->isEmpty())
    <div class="text-center py-8 text-gray-500">
        <i class="fas fa-video text-4xl mb-2"></i>
        <p>No live classes available. Click "Add New Class" to create one.</p>
    </div>
    @endif
</div>

<!-- Add/Edit Modal -->
<div id="classModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl w-full max-w-md p-4 sm:p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg sm:text-xl font-bold" id="modalTitle">Add Live Class</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <form id="classForm">
            <input type="hidden" id="classId">
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Icon (Font Awesome HTML)</label>
                <input type="text" id="icon" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder='<i class="fab fa-react"></i>'>
                <p class="text-xs text-gray-500 mt-1">Example: &lt;i class="fab fa-react"&gt;&lt;/i&gt; or &lt;i class="fas fa-code"&gt;&lt;/i&gt;</p>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Class Name</label>
                <input type="text" id="className" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Instructor Name</label>
                <input type="text" id="instructor" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Instructor Title</label>
                <input type="text" id="instructorTitle" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Time Schedule</label>
                <input type="text" id="timeSchedule" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="6:00 PM">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Days</label>
                <input type="text" id="days" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Mon/Wed/Fri">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Badge Text</label>
                <input type="text" id="badgeText" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="🔥 Trending">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Seats Status</label>
                <input type="text" id="seatsStatus" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Limited Seats">
            </div>
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" id="classActive" class="mr-2 w-4 h-4 text-blue-600"> 
                    <span class="text-sm text-gray-700">Active</span>
                </label>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition">Save Class</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    function openAddModal() {
        document.getElementById('modalTitle').innerText = 'Add Live Class';
        document.getElementById('classForm').reset();
        document.getElementById('classId').value = '';
        document.getElementById('classModal').classList.remove('hidden');
        document.getElementById('classModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    
    function editClass(cls) {
        document.getElementById('modalTitle').innerText = 'Edit Live Class';
        document.getElementById('classId').value = cls.id;
        document.getElementById('className').value = cls.class_name;
        document.getElementById('icon').value = cls.icon || '';
        document.getElementById('instructor').value = cls.instructor;
        document.getElementById('instructorTitle').value = cls.instructor_title || '';
        document.getElementById('timeSchedule').value = cls.time_schedule;
        document.getElementById('days').value = cls.days || '';
        document.getElementById('badgeText').value = cls.badge_text || '';
        document.getElementById('seatsStatus').value = cls.seats_status || '';
        document.getElementById('classActive').checked = cls.is_active == 1;
        document.getElementById('classModal').classList.remove('hidden');
        document.getElementById('classModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    
    function closeModal() {
        document.getElementById('classModal').classList.add('hidden');
        document.getElementById('classModal').classList.remove('flex');
        document.body.style.overflow = '';
    }
    
    document.getElementById('classForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('classId').value;
        const url = id ? `/admin/update-class/${id}` : '/admin/add-class';
        const method = id ? 'PUT' : 'POST';
        
       const data = {
            class_name: document.getElementById('className').value,
            icon: document.getElementById('icon').value,
            instructor: document.getElementById('instructor').value,
            instructor_title: document.getElementById('instructorTitle').value,
            time_schedule: document.getElementById('timeSchedule').value,
            days: document.getElementById('days').value,
            badge_text: document.getElementById('badgeText').value,
            seats_status: document.getElementById('seatsStatus').value,
            is_active: document.getElementById('classActive').checked ? 1 : 0,
            _token: csrfToken
        };
        
        const response = await fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        
        if (response.ok) {
            location.reload();
        } else {
            alert('Error saving class');
        }
    });
    
    async function deleteClass(id) {
        if (confirm('Are you sure you want to delete this class?')) {
            const response = await fetch(`/admin/delete-class/${id}`, {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            });
            if (response.ok) location.reload();
        }
    }
    
    // Close modal on outside click
    document.getElementById('classModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
</script>
@endsection