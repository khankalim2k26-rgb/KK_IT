@extends('admin.layout')

@section('title', 'Manage Trainers')

@section('header_title', 'Manage Trainers')

@section('styles')
<style>
    .modal { transition: all 0.3s ease; }
    .tab-btn {
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }
    .tab-btn.active {
        background: #3B82F6;
        color: white;
    }
    .tab-btn:not(.active) {
        background: #f3f4f6;
        color: #4b5563;
    }
    .tab-btn:not(.active):hover {
        background: #e5e7eb;
    }
    
    .image-preview {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e5e7eb;
    }
    
    .file-preview {
        margin-top: 8px;
        padding: 8px;
        background: #f3f4f6;
        border-radius: 8px;
        display: inline-block;
    }
    
    @media (min-width: 641px) {
        .mobile-cards-view { display: none; }
        .desktop-table-view { display: block; }
    }
    
    @media (max-width: 640px) {
        .desktop-table-view { display: none; }
        .mobile-cards-view { display: block; }
        
        .trainer-card {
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
        
        .trainer-name { font-size: 1.125rem; font-weight: 700; color: #1f2937; }
        .status-badge { padding: 0.25rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .status-active { background: #d1fae5; color: #065f46; }
        .status-inactive { background: #fee2e2; color: #991b1b; }
        .kyc-pending { background: #fef3c7; color: #92400e; }
        .kyc-verified { background: #d1fae5; color: #065f46; }
        .kyc-rejected { background: #fee2e2; color: #991b1b; }
        
        .card-row { display: flex; padding: 0.5rem 0; border-bottom: 1px solid #f3f4f6; }
        .card-label { font-weight: 600; color: #4b5563; width: 35%; font-size: 0.875rem; }
        .card-value { color: #6b7280; width: 65%; font-size: 0.875rem; }
        .card-actions { display: flex; gap: 1rem; margin-top: 0.75rem; justify-content: flex-end; }
        .edit-btn, .delete-btn { padding: 0.5rem 1rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 500; }
        .edit-btn { background: #eff6ff; color: #2563eb; }
        .delete-btn { background: #fef2f2; color: #dc2626; }
    }
    
    .kyc-pending { background: #fef3c7; color: #92400e; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; }
    .kyc-verified { background: #d1fae5; color: #065f46; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; }
    .kyc-rejected { background: #fee2e2; color: #991b1b; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; }
</style>
@endsection

@section('content')
<div class="mb-4 flex justify-end">
    <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 sm:px-4 sm:py-2 rounded-lg transition">
        <i class="fas fa-plus mr-2"></i> Add New Trainer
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
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Specialization</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">KYC Status</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($trainers as $trainer)
                <tr>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-900">{{ $trainer->id }}</td>
                    <td class="px-4 sm:px-6 py-4">
                        @if($trainer->profile_image)
                            <img src="/{{ $trainer->profile_image }}" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-gray-500"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-sm font-medium text-gray-900">{{ $trainer->name }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500">{{ $trainer->email }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500">{{ $trainer->phone ?: '-' }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-500">{{ Str::limit($trainer->specialization, 30) ?: '-' }}</td>
                    <td class="px-4 sm:px-6 py-4">
                        <span class="kyc-{{ $trainer->kyc_status ?? 'pending' }}">
                            {{ ucfirst($trainer->kyc_status ?? 'Pending') }}
                        </span>
                    </td>
                    <td class="px-4 sm:px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full {{ $trainer->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $trainer->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-sm">
                        <button onclick="viewTrainer({{ json_encode($trainer) }})" class="text-green-600 hover:text-green-800 mr-2" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button onclick="editTrainer({{ json_encode($trainer) }})" class="text-blue-600 hover:text-blue-800 mr-2">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteTrainer({{ $trainer->id }})" class="text-red-600 hover:text-red-800">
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
    @foreach($trainers as $trainer)
    <div class="trainer-card">
        <div class="card-header">
            <div class="flex items-center gap-3">
                @if($trainer->profile_image)
                    <img src="/{{ $trainer->profile_image }}" class="w-10 h-10 rounded-full object-cover">
                @else
                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-gray-500"></i>
                    </div>
                @endif
                <div class="trainer-name">{{ $trainer->name }}</div>
            </div>
            <span class="status-badge {{ $trainer->is_active ? 'status-active' : 'status-inactive' }}">
                {{ $trainer->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>
        <div class="card-row">
            <div class="card-label">Email:</div>
            <div class="card-value">{{ $trainer->email }}</div>
        </div>
        <div class="card-row">
            <div class="card-label">KYC:</div>
            <div class="card-value">
                <span class="kyc-{{ $trainer->kyc_status ?? 'pending' }}">
                    {{ ucfirst($trainer->kyc_status ?? 'Pending') }}
                </span>
            </div>
        </div>
        <div class="card-actions">
            <button onclick="viewTrainer({{ json_encode($trainer) }})" class="edit-btn"><i class="fas fa-eye mr-1"></i> View</button>
            <button onclick="editTrainer({{ json_encode($trainer) }})" class="edit-btn"><i class="fas fa-edit mr-1"></i> Edit</button>
            <button onclick="deleteTrainer({{ $trainer->id }})" class="delete-btn"><i class="fas fa-trash mr-1"></i> Delete</button>
        </div>
    </div>
    @endforeach
</div>

<!-- Add/Edit Modal -->
<div id="trainerModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl w-full max-w-2xl p-4 sm:p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg sm:text-xl font-bold" id="modalTitle">Add Trainer</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        
        <!-- Tabs -->
        <div class="flex gap-2 mb-4 border-b pb-2 flex-wrap">
            <button type="button" class="tab-btn active" onclick="switchTab('basic')">Basic Info</button>
            <button type="button" class="tab-btn" onclick="switchTab('kyc')">KYC Details</button>
            <button type="button" class="tab-btn" onclick="switchTab('banking')">Banking Details</button>
        </div>
        
        <form id="trainerForm" enctype="multipart/form-data">
            <input type="hidden" id="trainerId">
            <input type="hidden" id="removeProfile" value="0">
            <input type="hidden" id="removeAadhar" value="0">
            <input type="hidden" id="removePan" value="0">
            
            <!-- Basic Info Tab -->
            <div id="basicTab" class="tab-content">
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Profile Image</label>
                    <input type="file" id="profileImage" accept="image/jpeg,image/png,image/jpg,image/gif" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Allowed: JPG, PNG, GIF (Max 2MB)</p>
                    <div id="currentProfileContainer" class="hidden mt-2 flex items-center gap-3">
                        <img id="currentProfileImage" src="" class="w-16 h-16 rounded-full object-cover border">
                        <button type="button" onclick="removeCurrentFile('profile')" class="text-red-500 text-sm hover:text-red-700">Remove</button>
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
                    <input type="text" id="state" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" placeholder="e.g., Maharashtra, Delhi, Karnataka">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Specialization</label>
                    <input type="text" id="specialization" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" placeholder="Web Development, Data Science, etc.">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Experience</label>
                    <input type="text" id="experience" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" placeholder="5+ years">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                    <textarea id="bio" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" placeholder="Trainer background..."></textarea>
                </div>
            </div>
            
            <!-- KYC Details Tab -->
            <div id="kycTab" class="tab-content hidden">
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Aadhar Number</label>
                    <input type="text" id="aadharNumber" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" placeholder="XXXX-XXXX-XXXX">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Aadhar Image (PDF/Image)</label>
                    <input type="file" id="aadharImage" accept="image/jpeg,image/png,image/jpg,application/pdf" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Allowed: JPG, PNG, PDF (Max 5MB)</p>
                    <div id="currentAadharContainer" class="hidden mt-2 flex items-center gap-3">
                        <a id="currentAadharLink" href="#" target="_blank" class="text-blue-600 text-sm">View Current File</a>
                        <button type="button" onclick="removeCurrentFile('aadhar')" class="text-red-500 text-sm hover:text-red-700">Remove</button>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">PAN Number</label>
                    <input type="text" id="panNumber" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" placeholder="ABCDE1234F">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">PAN Image (PDF/Image)</label>
                    <input type="file" id="panImage" accept="image/jpeg,image/png,image/jpg,application/pdf" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Allowed: JPG, PNG, PDF (Max 5MB)</p>
                    <div id="currentPanContainer" class="hidden mt-2 flex items-center gap-3">
                        <a id="currentPanLink" href="#" target="_blank" class="text-blue-600 text-sm">View Current File</a>
                        <button type="button" onclick="removeCurrentFile('pan')" class="text-red-500 text-sm hover:text-red-700">Remove</button>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">KYC Status</label>
                    <select id="kycStatus" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        <option value="pending">Pending</option>
                        <option value="verified">Verified</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
            </div>
            
            <!-- Banking Details Tab -->
            <div id="bankingTab" class="tab-content hidden">
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                    <input type="text" id="bankName" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Account Holder Name</label>
                    <input type="text" id="accountHolderName" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                    <input type="text" id="accountNumber" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">IFSC Code</label>
                    <input type="text" id="ifscCode" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" placeholder="SBIN0001234">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">UPI ID</label>
                    <input type="text" id="upiId" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" placeholder="name@bankname">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" id="isActive" class="mr-2 w-4 h-4 text-blue-600"> 
                    <span class="text-sm text-gray-700">Active</span>
                </label>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition">Save Trainer</button>
        </form>
    </div>
</div>

<!-- View Trainer Modal -->
<div id="viewTrainerModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl w-full max-w-2xl p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-800">Trainer Details</h3>
            <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <div id="viewContent"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    function switchTab(tab) {
        document.querySelectorAll('.tab-content').forEach(t => t.classList.add('hidden'));
        document.getElementById(tab + 'Tab').classList.remove('hidden');
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');
    }
    
    function openAddModal() {
        document.getElementById('modalTitle').innerText = 'Add Trainer';
        document.getElementById('trainerForm').reset();
        document.getElementById('trainerId').value = '';
        document.getElementById('removeProfile').value = '0';
        document.getElementById('removeAadhar').value = '0';
        document.getElementById('removePan').value = '0';
        document.getElementById('currentProfileContainer').classList.add('hidden');
        document.getElementById('currentAadharContainer').classList.add('hidden');
        document.getElementById('currentPanContainer').classList.add('hidden');
        document.getElementById('trainerModal').classList.remove('hidden');
        document.getElementById('trainerModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
        switchTab('basic');
    }
    
    function removeCurrentFile(type) {
        if (confirm('Remove this file?')) {
            if (type === 'profile') {
                document.getElementById('removeProfile').value = '1';
                document.getElementById('currentProfileContainer').classList.add('hidden');
                document.getElementById('profileImage').value = '';
            } else if (type === 'aadhar') {
                document.getElementById('removeAadhar').value = '1';
                document.getElementById('currentAadharContainer').classList.add('hidden');
                document.getElementById('aadharImage').value = '';
            } else if (type === 'pan') {
                document.getElementById('removePan').value = '1';
                document.getElementById('currentPanContainer').classList.add('hidden');
                document.getElementById('panImage').value = '';
            }
        }
    }
    
    function editTrainer(trainer) {
        document.getElementById('modalTitle').innerText = 'Edit Trainer';
        document.getElementById('trainerId').value = trainer.id;
        document.getElementById('removeProfile').value = '0';
        document.getElementById('removeAadhar').value = '0';
        document.getElementById('removePan').value = '0';
        document.getElementById('name').value = trainer.name;
        document.getElementById('email').value = trainer.email;
        document.getElementById('phone').value = trainer.phone || '';
        document.getElementById('state').value = trainer.state || ''; 
        document.getElementById('specialization').value = trainer.specialization || '';
        document.getElementById('experience').value = trainer.experience || '';
        document.getElementById('bio').value = trainer.bio || '';
        document.getElementById('aadharNumber').value = trainer.aadhar_number || '';
        document.getElementById('panNumber').value = trainer.pan_number || '';
        document.getElementById('kycStatus').value = trainer.kyc_status || 'pending';
        document.getElementById('bankName').value = trainer.bank_name || '';
        document.getElementById('accountHolderName').value = trainer.account_holder_name || '';
        document.getElementById('accountNumber').value = trainer.account_number || '';
        document.getElementById('ifscCode').value = trainer.ifsc_code || '';
        document.getElementById('upiId').value = trainer.upi_id || '';
        document.getElementById('isActive').checked = trainer.is_active == 1;
        
        // Profile image preview
        if (trainer.profile_image) {
            document.getElementById('currentProfileImage').src = '/' + trainer.profile_image;
            document.getElementById('currentProfileContainer').classList.remove('hidden');
        } else {
            document.getElementById('currentProfileContainer').classList.add('hidden');
        }
        
        // Aadhar image link
        if (trainer.aadhar_image) {
            document.getElementById('currentAadharLink').href = '/' + trainer.aadhar_image;
            document.getElementById('currentAadharContainer').classList.remove('hidden');
        } else {
            document.getElementById('currentAadharContainer').classList.add('hidden');
        }
        
        // PAN image link
        if (trainer.pan_image) {
            document.getElementById('currentPanLink').href = '/' + trainer.pan_image;
            document.getElementById('currentPanContainer').classList.remove('hidden');
        } else {
            document.getElementById('currentPanContainer').classList.add('hidden');
        }
        
        document.getElementById('trainerModal').classList.remove('hidden');
        document.getElementById('trainerModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
        switchTab('basic');
    }
    
    function viewTrainer(trainer) {
        const content = `
            <div class="space-y-4">
                <div class="border-b pb-2">
                    <h4 class="font-bold text-lg text-blue-600">Basic Information</h4>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="font-semibold text-gray-600">Profile Image:</label>
                        ${trainer.profile_image ? `<img src="/${trainer.profile_image}" class="w-20 h-20 rounded-full object-cover mt-1">` : '<p class="text-gray-800 mt-1">-</p>'}
                    </div>
                    <div><label class="font-semibold text-gray-600">Name:</label><p class="text-gray-800">${trainer.name}</p></div>
                    <div><label class="font-semibold text-gray-600">Email:</label><p class="text-gray-800">${trainer.email}</p></div>
                    <div><label class="font-semibold text-gray-600">Phone:</label><p class="text-gray-800">${trainer.phone || '-'}</p></div>
                    <div><label class="font-semibold text-gray-600">State:</label><p class="text-gray-800">${trainer.state || '-'}</p></div>
                    <div><label class="font-semibold text-gray-600">Specialization:</label><p class="text-gray-800">${trainer.specialization || '-'}</p></div>
                    <div><label class="font-semibold text-gray-600">Experience:</label><p class="text-gray-800">${trainer.experience || '-'}</p></div>
                    <div><label class="font-semibold text-gray-600">Status:</label><p class="text-gray-800">${trainer.is_active ? 'Active' : 'Inactive'}</p></div>
                </div>
                <div><label class="font-semibold text-gray-600">Bio:</label><p class="text-gray-800">${trainer.bio || '-'}</p></div>
                
                <div class="border-b pb-2 mt-4">
                    <h4 class="font-bold text-lg text-blue-600">KYC Details</h4>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="font-semibold text-gray-600">Aadhar Number:</label><p class="text-gray-800">${trainer.aadhar_number || '-'}</p></div>
                    <div><label class="font-semibold text-gray-600">Aadhar Image:</label>
                        ${trainer.aadhar_image ? `<a href="/${trainer.aadhar_image}" target="_blank" class="text-blue-600">View Document</a>` : '<p class="text-gray-800">-</p>'}
                    </div>
                    <div><label class="font-semibold text-gray-600">PAN Number:</label><p class="text-gray-800">${trainer.pan_number || '-'}</p></div>
                    <div><label class="font-semibold text-gray-600">PAN Image:</label>
                        ${trainer.pan_image ? `<a href="/${trainer.pan_image}" target="_blank" class="text-blue-600">View Document</a>` : '<p class="text-gray-800">-</p>'}
                    </div>
                    <div><label class="font-semibold text-gray-600">KYC Status:</label>
                        <p class="text-gray-800"><span class="kyc-${trainer.kyc_status || 'pending'}">${ucfirst(trainer.kyc_status || 'Pending')}</span></p>
                    </div>
                </div>
                
                <div class="border-b pb-2 mt-4">
                    <h4 class="font-bold text-lg text-blue-600">Banking Details</h4>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="font-semibold text-gray-600">Bank Name:</label><p class="text-gray-800">${trainer.bank_name || '-'}</p></div>
                    <div><label class="font-semibold text-gray-600">Account Holder:</label><p class="text-gray-800">${trainer.account_holder_name || '-'}</p></div>
                    <div><label class="font-semibold text-gray-600">Account Number:</label><p class="text-gray-800">${trainer.account_number || '-'}</p></div>
                    <div><label class="font-semibold text-gray-600">IFSC Code:</label><p class="text-gray-800">${trainer.ifsc_code || '-'}</p></div>
                    <div><label class="font-semibold text-gray-600">UPI ID:</label><p class="text-gray-800">${trainer.upi_id || '-'}</p></div>
                </div>
            </div>
        `;
        document.getElementById('viewContent').innerHTML = content;
        document.getElementById('viewTrainerModal').classList.remove('hidden');
        document.getElementById('viewTrainerModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    
    function ucfirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }
    
    function closeViewModal() {
        document.getElementById('viewTrainerModal').classList.add('hidden');
        document.getElementById('viewTrainerModal').classList.remove('flex');
        document.body.style.overflow = '';
    }
    
    function closeModal() {
        document.getElementById('trainerModal').classList.add('hidden');
        document.getElementById('trainerModal').classList.remove('flex');
        document.body.style.overflow = '';
    }
    
    document.getElementById('trainerForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('trainerId').value;
        const url = id ? `/admin/update-trainer/${id}` : '/admin/add-trainer';
        
        const formData = new FormData();
        formData.append('_token', csrfToken);
        if (id) formData.append('_method', 'PUT');
        
        formData.append('name', document.getElementById('name').value);
        formData.append('email', document.getElementById('email').value);
        formData.append('phone', document.getElementById('phone').value);
        formData.append('state', document.getElementById('state').value);
        formData.append('specialization', document.getElementById('specialization').value);
        formData.append('experience', document.getElementById('experience').value);
        formData.append('bio', document.getElementById('bio').value);
        formData.append('aadhar_number', document.getElementById('aadharNumber').value);
        formData.append('pan_number', document.getElementById('panNumber').value);
        formData.append('kyc_status', document.getElementById('kycStatus').value);
        formData.append('bank_name', document.getElementById('bankName').value);
        formData.append('account_holder_name', document.getElementById('accountHolderName').value);
        formData.append('account_number', document.getElementById('accountNumber').value);
        formData.append('ifsc_code', document.getElementById('ifscCode').value);
        formData.append('upi_id', document.getElementById('upiId').value);
        formData.append('is_active', document.getElementById('isActive').checked ? 1 : 0);
        
        // File uploads
        const profileImage = document.getElementById('profileImage').files[0];
        if (profileImage) formData.append('profile_image', profileImage);
        
        const aadharImage = document.getElementById('aadharImage').files[0];
        if (aadharImage) formData.append('aadhar_image', aadharImage);
        
        const panImage = document.getElementById('panImage').files[0];
        if (panImage) formData.append('pan_image', panImage);
        
        // File removal flags
        formData.append('remove_profile', document.getElementById('removeProfile').value);
        formData.append('remove_aadhar', document.getElementById('removeAadhar').value);
        formData.append('remove_pan', document.getElementById('removePan').value);
        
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
                alert(result.message || 'Error saving trainer');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error saving trainer');
        }
    });
    
    async function deleteTrainer(id) {
        if (confirm('Are you sure you want to delete this trainer?')) {
            try {
                const response = await fetch(`/admin/delete-trainer/${id}`, {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });
                const result = await response.json();
                if (response.ok && result.success) {
                    location.reload();
                } else {
                    alert(result.message || 'Error deleting trainer');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error deleting trainer');
            }
        }
    }
    
    document.getElementById('trainerModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
    document.getElementById('viewTrainerModal').addEventListener('click', function(e) {
        if (e.target === this) closeViewModal();
    });
</script>
@endsection