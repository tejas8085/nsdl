@forelse($endusers as $index => $enduser)
    @php 
        $onboarding = $enduser->endUserOnboarding; 
        $srNo = $endusers->firstItem() + $index;
        $st = $onboarding->status ?? 'pending';
        $bg = $st==='approved' ? '#dcfce7' : ($st==='rejected' ? '#fee2e2' : '#fef9c3');
        $fg = $st==='approved' ? '#166534' : ($st==='rejected' ? '#991b1b' : '#854d0e');
        $allApproved = $onboarding && $onboarding->documents->count() > 0
            && $onboarding->documents->every(fn($doc) => $doc->status === 'approved');
            
    
    // Determine if the row should be highlighted
$highlightUnpaid = $enduser->is_paid == 0;
$highlightNotOnboarded = !$enduser->endUserOnboarding;
$highlightNoRm = !$enduser->rm_id;

// Decide background color based on priority
if ($highlightUnpaid) {
    $rowBgColor = '#fee2e2'; // red for unpaid
} elseif ($highlightNotOnboarded) {
    $rowBgColor = '#dbeafe'; // blue for not onboarded
} elseif ($highlightNoRm) {
    $rowBgColor = '#fef9c3'; // yellow for no RM
} else {
    $rowBgColor = 'transparent';
}

    @endphp
    
    

<tr style="border-bottom:1px solid #eef2f7; background-color:{{ $rowBgColor }};">
        <!-- Sr No -->
        <td style="padding:12px 16px; font-size:14px; color:#0f172a; font-weight:600;">
            {{ $srNo }}
        </td>

        <!-- Assigned RM -->
        <td style="padding:12px 16px; font-size:14px; color:#334155;">
            @if($enduser->rm_id && $enduser->rm)
                {{ $enduser->rm->name }}
            @else
                <span style="color:#94a3b8;">Not Assigned</span>
            @endif
        </td>

                <td style="padding:12px 16px; font-size:14px; color:#334155;">
            @if($enduser->kyc_exec_id  && $enduser->kycExecutive)
                {{ $enduser->kycExecutive->name }}
            @else
                <span style="color:#94a3b8;">Not Assigned</span>
            @endif
        </td>

        <!-- TPIPAY ID -->
        <td style="padding:12px 16px;">TPIPAY{{ str_pad($enduser->id, 5, '0', STR_PAD_LEFT) }}</td>

        @if(in_array(auth()->user()->role, ['superadmin', 'reseller']))
            <!-- Name -->
            <td style="padding:12px 16px; font-size:14px; color:#0f172a; font-weight:600;">
                {{ $enduser->name }}
            </td>
            
            <td style="padding:12px 16px;">
    <form action="{{ route('admin.endusers.updateKycStatus', $enduser->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <select name="kyc_status" onchange="this.form.submit()" 
                style="padding:6px 10px; font-size:12px; border-radius:6px; border:1px solid #cbd5e1;">
            <option value="">-- Select KYC Status --</option>
            @php
                $kycOptions = [
                    'APPROVED BY CHECKER 3',
                    'APPROVED BY CHECKER 4',
                    'APPROVED BY BANK RISK USER',
                    'REFERRED BACK',
                    'REJECTED',
                    'EKYC COMPLETED'
                ];
            @endphp
            @foreach($kycOptions as $option)
                <option value="{{ $option }}" {{ $enduser->kyc_status === $option ? 'selected' : '' }}>
                    {{ $option }}
                </option>
            @endforeach
        </select>
    </form>
</td>
            <!-- Email -->
            <td style="padding:12px 16px; font-size:14px; color:#334155;">
                {{ $enduser->email }}
            </td>
            <!-- Phone -->
            <td style="padding:12px 16px; font-size:14px; color:#334155;">
                {{ $enduser->phone ?? 'N/A' }}
            </td>
            <!-- Parent -->
            @if(auth()->user()->role === 'superadmin')
                <td style="padding:12px 16px; font-size:14px; color:#334155;">
                    {{ $enduser->parent ? $enduser->parent->name : 'N/A' }}
                </td>
            @endif
        @endif

        <!-- Status -->
        <!--<td style="padding:12px 16px;">-->
        <!--    <span style="padding:6px 10px; font-size:12px; font-weight:600; border-radius:999px; background:{{ $bg }}; color:{{ $fg }};">-->
        <!--        {{ $st }}-->
        <!--    </span>-->
        <!--</td>-->
        <!-- KYC Status -->



        <!-- Created At -->
        @if(in_array(auth()->user()->role, ['superadmin', 'reseller']))
            <td style="padding:12px 16px; font-size:14px; color:#64748b;">
                {{ optional($enduser->created_at)->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
            </td>
        @endif

        <!-- Actions (Dropdown) -->
        <td style="padding:12px 16px; font-size:14px; position:relative;">
            <div style="position:relative; display:inline-block;">
                <button type="button" 
                        onclick="toggleActionMenu({{ $enduser->id }})"
                        style="background:#f1f5f9; color:#0f172a; font-size:13px; padding:6px 10px; border:none; border-radius:6px; cursor:pointer;">
                    Actions ▾
                </button>

<div id="actionMenu-{{ $enduser->id }}" 
     style="
        display:none; 
        position:absolute; 
        right:0; 
        top:110%; 
        background:linear-gradient(145deg, #f9fafb, #f1f5f9); 
        border:1px solid #dbeafe; 
        border-radius:10px; 
        box-shadow:0 8px 20px rgba(15, 23, 42, 0.15); 
        min-width:190px; 
        overflow:hidden; 
        z-index:50; 
        transition: all 0.2s ease-in-out;
     ">
@if(auth()->user()->role === 'superadmin')
    <!-- Delete -->
    <form action="{{ route('admin.sendDeleteOtp', $enduser->id) }}" method="POST"
          onsubmit="return confirm('Are you sure you want to delete this user? An OTP will be sent to Superadmin WhatsApp.')">
        @csrf
        <button type="submit"
                style="width:100%; text-align:left; padding:8px 12px; border:none; background:none; color:#dc2626; font-size:13px; cursor:pointer;">
            🗑️ Delete
        </button>
    </form>

    <!-- Mark Payment Status -->
    <form id="paymentStatusForm-{{ $enduser->id }}" action="{{ route('admin.sendPaymentOtp', $enduser->id) }}" method="POST"
          onsubmit="return confirm('Are you sure you want to mark payment status? OTP will be sent to Superadmin WhatsApp.')">
        @csrf
        <button type="submit"
                style="width:100%; text-align:left; padding:8px 12px; border:none; background:none; color:#f59e0b; font-size:13px; cursor:pointer;">
            💰 Mark Payment Status
        </button>
    </form>

    <!-- Edit -->
    <a href="{{ route('admin.endusers.edit', $enduser->id) }}"
       style="display:block; padding:8px 12px; font-size:13px; color:#0ea5e9; text-decoration:none;">
        ✏️ Edit
    </a>

    <!-- Login as User -->
    <a href="{{ route('admin.endusers.loginAs', $enduser->id) }}"
       style="display:block; padding:8px 12px; font-size:13px; color:#f59e0b; text-decoration:none;">
       🔑 Login as User
    </a>

    <!-- Assign RM -->
    <button type="button"
            onclick="openAssignRmModal({{ $enduser->id }}, '{{ addslashes($enduser->name) }}', {{ $enduser->rm_id ?? 'null' }})"
            style="display:block; width:100%; text-align:left; padding:8px 12px; border:none; background:none; color:#16a34a; font-size:13px; cursor:pointer;">
        👤 Assign RM
    </button>
    
<button type="button"
        onclick="openKycModal({{ $enduser->id }}, '{{ $enduser->name }}')"
        style="display:block; width:100%; text-align:left; padding:8px 12px; border:none; background:none; color:#2563eb; font-size:13px; cursor:pointer;">
    🧾 Assign KYC Executive
</button>

    <!-- Shift User -->
    <button type="button"
            onclick="openShiftUserModal({{ $enduser->id }}, '{{ addslashes($enduser->name) }}')"
            style="display:block; width:100%; text-align:left; padding:8px 12px; border:none; background:none; color:#0ea5e9; font-size:13px; cursor:pointer;">
        🔄 Shift User
    </button>

                        <!-- Forward to Legal -->
                        @if(!$enduser->forwarded_to_legal)
                            <form action="{{ route('admin.forwardToLegal', $enduser->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        style="width:100%; text-align:left; padding:8px 12px; border:none; background:none; color:#f59e0b; font-size:13px; cursor:pointer;">
                                    ⚖️ Forward to Legal
                                </button>
                            </form>
                        @else
                            <span style="display:block; padding:8px 12px; font-size:13px; color:#059669;">
                                ✅ Forwarded to Legal
                            </span>
                        @endif
     
@foreach($endusers as $user)
@php
    $permissionIds = $enduser->permissions ? $enduser->permissions->pluck('id')->toArray() : [];
@endphp

<button onclick="openPermissionsModal({{ $enduser->id }}, [{{ implode(',', $permissionIds) }}])"
        style="padding:6px 12px; margin:4px; background:#16a34a; color:white; border:none; border-radius:4px; cursor:pointer;">
    Assign Permissions
</button>

@endforeach
@endif
@php
    $userRole = Auth::user()->role;
@endphp

@if(in_array($userRole, ['superadmin', 'staff']))
    <!-- Add Note -->
    <button type="button"
            onclick="openAddNoteModal({{ $enduser->id }}, '{{ addslashes($enduser->name) }}')"
            style="display:block; width:100%; text-align:left; padding:8px 12px; border:none; background:none; color:#2563eb; font-size:13px; cursor:pointer;">
        📝 Add Note
    </button>

    <!-- View Notes -->
    <button type="button"
            onclick="viewNotes({{ $enduser->id }}, '{{ addslashes($enduser->name) }}')"
            style="display:block; width:100%; text-align:left; padding:8px 12px; border:none; background:none; color:#9333ea; font-size:13px; cursor:pointer;">
        📖 View Notes
    </button>
@endif

                    <!-- View Data -->
                    <a href="{{ route('admin.endusers.show', $enduser->id) }}"
                       style="display:block; padding:8px 12px; font-size:13px; color:#2563eb; text-decoration:none;">
                        📄 View Data
                    </a>

                    <!-- View Docs -->
                    <a href="{{ route('admin.enduser.responses', $enduser->id) }}"
                       style="display:block; padding:8px 12px; font-size:13px; color:#7c3aed; text-decoration:none;">
                        📁 View Docs
                    </a>


       





                </div>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="{{ in_array(auth()->user()->role, ['superadmin', 'reseller']) ? 8 : 4 }}"
            style="padding:16px; text-align:center; color:#64748b;">
            No users found.
        </td>
    </tr>
@endforelse


<!-- Permissions Modal -->
<div id="permissionsModal"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
            background:rgba(0,0,0,0.4); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#fff; width:600px; max-height:80vh; overflow-y:auto; border-radius:10px; padding:20px; box-shadow:0 10px 30px rgba(0,0,0,0.2);">
        <h4 id="permissionsTitle" style="margin-bottom:16px; font-weight:bold;">Assign Permissions</h4>

        <form id="permissionsForm" method="POST" action="{{ route('admin.assignpermissions') }}">
            @csrf
            <input type="hidden" name="user_id" id="permissionsUserId">

            @php
                $permissions = \App\Models\Permission::orderBy('type')->get()->groupBy('type');
            @endphp

            @foreach($permissions as $type => $perms)
                <h5 style="margin-top:20px; margin-bottom:8px; color:#0f172a; border-bottom:1px solid #e5e7eb; padding-bottom:4px; text-transform:capitalize;">
                    {{ ucfirst($type) }} Permissions
                </h5>

                <div style="display:flex; flex-wrap:wrap; gap:10px;">
                    @foreach($perms as $perm)
                        <label style="display:flex; align-items:center; gap:6px; font-size:14px; background:#f9fafb; padding:6px 10px; border-radius:6px; cursor:pointer;">
                            <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" class="perm-checkbox">
                            {{ $perm->name }}
                        </label>
                    @endforeach
                </div>
            @endforeach

            <div style="margin-top:20px; display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="closePermissionsModal()"
                        style="padding:8px 14px; background:#e5e7eb; border:none; border-radius:6px; cursor:pointer;">
                    Cancel
                </button>
                <button type="submit"
                        style="padding:8px 14px; background:#16a34a; color:white; border:none; border-radius:6px; cursor:pointer;">
                    Save Permissions
                </button>
            </div>
        </form>
    </div>
</div>
<script>
    // Open modal and populate user_id + existing permissions
   function openPermissionsModal(userId, assignedPermissions = []) {
    document.getElementById('permissionsUserId').value = userId;

    // Reset all checkboxes
    document.querySelectorAll('#permissionsForm .perm-checkbox').forEach(cb => cb.checked = false);

    // Check assigned permissions
    assignedPermissions.forEach(id => {
        const checkbox = document.querySelector(`#permissionsForm .perm-checkbox[value="${id}"]`);
        if (checkbox) checkbox.checked = true;
    });

    document.getElementById('permissionsModal').style.display = 'flex';
}

function closePermissionsModal() {
    document.getElementById('permissionsModal').style.display = 'none';
}

// AJAX form submission
document.getElementById('permissionsForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = e.target;
    const data = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            'Accept': 'application/json',
        },
        body: data
    })
    .then(res => res.json())
    .then(res => {
        if(res.success){
            alert('Permissions updated successfully.');
            closePermissionsModal();
        } else {
            alert(res.message || 'Something went wrong!');
        }
    })
    .catch(err => {
        console.error(err);
        alert('Error updating permissions.');
    });
});
</script>

<!-- Assign RM Modal -->
<div id="assignRmModal" 
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:white; border-radius:10px; padding:24px; width:400px; position:relative;">
        <h2 style="font-size:18px; font-weight:600; color:#0f172a; margin-bottom:16px;">Assign Regional Manager</h2>

        <form id="assignRmForm" method="POST" action="">
            @csrf
            <div style="margin-bottom:16px;">
                <label for="rmSelect" style="display:block; font-weight:500; color:#334155; margin-bottom:8px;">
                    Select RM for <span id="enduserName" style="color:#0f172a;"></span>
                </label>
                <select id="rmSelect" name="rm_id" required
                        style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:14px;">
                    <option value="">-- Choose RM --</option>
                   @foreach(\App\Models\User::whereIn('role', ['support', 'staff'])->get() as $rm)
    <option value="{{ $rm->id }}">{{ $rm->name }} ({{ $rm->email }})</option>
@endforeach

                </select>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="closeAssignRmModal()"
                        style="padding:8px 14px; background:#e2e8f0; border:none; border-radius:6px; cursor:pointer;">
                    Cancel
                </button>
                <button type="submit"
                        style="padding:8px 14px; background:#16a34a; color:white; border:none; border-radius:6px; cursor:pointer;">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>

@php
    $kycExecutives = \App\Models\User::whereIn('role', ['staff', 'support'])->get();
@endphp
<!-- Assign KYC Executive Modal -->
<div id="assignKycModal" 
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); 
            z-index:9999; justify-content:center; align-items:center;">
    <div style="background:white; border-radius:10px; padding:24px; width:400px; position:relative;">

        <!-- Header -->
        <h2 style="font-size:18px; font-weight:600; color:#0f172a; margin-bottom:16px;">
            Assign KYC Executive
        </h2>

        <!-- Form -->
        <form id="assignKycForm" method="POST" action="">
            @csrf
            <div style="margin-bottom:16px;">
                <label for="kyc_exec_id" style="display:block; font-weight:500; color:#334155; margin-bottom:8px;">
                    Select KYC Executive for <span id="kycUserName" style="color:#0f172a;"></span>
                </label>
                <select id="kyc_exec_id" name="kyc_exec_id" required
                        style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:14px;">
                    <option value="">-- Choose Executive --</option>
                    @foreach($kycExecutives as $exec)
                        <option value="{{ $exec->id }}">{{ $exec->name }} ({{ $exec->email }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Buttons -->
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="closeAssignKycModal()"
                        style="padding:8px 14px; background:#e2e8f0; border:none; border-radius:6px; cursor:pointer;">
                    Cancel
                </button>
                <button type="submit"
                        style="padding:8px 14px; background:#2563eb; color:white; border:none; border-radius:6px; cursor:pointer;">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>


<!-- Shift User Modal -->
<div id="shiftUserModal" 
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:white; border-radius:10px; padding:24px; width:400px; position:relative;">
        <h2 style="font-size:18px; font-weight:600; color:#0f172a; margin-bottom:16px;">Shift User</h2>

        <form id="shiftUserForm" method="POST" action="">
            @csrf
            <div style="margin-bottom:16px;">
                <label for="resellerSelect" style="display:block; font-weight:500; color:#334155; margin-bottom:8px;">
                    Select new Reseller for <span id="shiftUserName" style="color:#0f172a;"></span>
                </label>
                <select id="resellerSelect" name="reseller_id" required
                        style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:14px;">
                    <option value="">-- Choose Reseller --</option>
                    @foreach(\App\Models\User::where('role', 'reseller')->get() as $reseller)
                        <option value="{{ $reseller->id }}">{{ $reseller->name }} ({{ $reseller->domain_name ?? 'No Domain' }})</option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="closeShiftUserModal()"
                        style="padding:8px 14px; background:#e2e8f0; border:none; border-radius:6px; cursor:pointer;">
                    Cancel
                </button>
                <button type="submit"
                        style="padding:8px 14px; background:#2563eb; color:white; border:none; border-radius:6px; cursor:pointer;">
                    Shift
                </button>
            </div>
        </form>
    </div>
</div>

<div id="addNoteModal" 
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
  <div style="background:white; border-radius:10px; padding:24px; width:420px;">
    <h2 style="font-size:18px; font-weight:600; margin-bottom:16px;">Add Note for <span id="noteUserName" style="color:#2563eb;"></span></h2>

    <form id="addNoteForm" method="POST" action="">
      @csrf
      <div style="margin-bottom:12px;">
        <label style="font-weight:500;">Contacted By</label>
<input type="text" name="contacted_by" 
       value="{{ auth()->user()->name }}" readonly
       style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px; background:#f8fafc; color:#334155;">
      </div>
      <div style="margin-bottom:12px;">
        <label style="font-weight:500;">Description</label>
        <textarea name="description" required 
                  style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px; min-height:100px;"></textarea>
      </div>
      <div style="margin-bottom:12px; color:#64748b; font-size:13px;">
        <strong>Time:</strong> <span id="currentTime"></span> (Asia/Kolkata)
      </div>
      <div style="display:flex; justify-content:flex-end; gap:10px;">
        <button type="button" onclick="closeAddNoteModal()" style="padding:8px 14px; background:#e2e8f0; border:none; border-radius:6px; cursor:pointer;">Cancel</button>
        <button type="submit" style="padding:8px 14px; background:#2563eb; color:white; border:none; border-radius:6px; cursor:pointer;">Save</button>
      </div>
    </form>
  </div>
</div>
<div id="viewNotesModal" 
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
  <div style="background:white; border-radius:10px; padding:24px; width:500px; max-height:80vh; overflow-y:auto;">
    <h2 style="font-size:18px; font-weight:600; margin-bottom:16px;">Notes for <span id="viewNoteUserName" style="color:#2563eb;"></span></h2>
    <div id="notesContainer"></div>
    <div style="margin-top:16px; text-align:right;">
      <button type="button" onclick="closeViewNotesModal()" style="padding:8px 14px; background:#e2e8f0; border:none; border-radius:6px; cursor:pointer;">Close</button>
    </div>
  </div>
</div>


<script>
function openAssignRmModal(enduserId, enduserName, currentRmId) {
    const modal = document.getElementById('assignRmModal');
    const nameSpan = document.getElementById('enduserName');
    const form = document.getElementById('assignRmForm');
    const select = document.getElementById('rmSelect');

    nameSpan.textContent = enduserName;
    form.action = `/admin/endusers/${enduserId}/assign-rm`;
    select.value = currentRmId || '';

    modal.style.display = 'flex';
}

function closeAssignRmModal() {
    document.getElementById('assignRmModal').style.display = 'none';
}

function toggleActionMenu(id) {
    document.querySelectorAll('[id^="actionMenu-"]').forEach(menu => {
        if (menu.id !== `actionMenu-${id}`) menu.style.display = 'none';
    });
    const menu = document.getElementById(`actionMenu-${id}`);
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
}

window.addEventListener('click', function(e) {
    if (!e.target.closest('td')) {
        document.querySelectorAll('[id^="actionMenu-"]').forEach(menu => {
            menu.style.display = 'none';
        });
    }
});

function openShiftUserModal(enduserId, enduserName) {
    const modal = document.getElementById('shiftUserModal');
    const nameSpan = document.getElementById('shiftUserName');
    const form = document.getElementById('shiftUserForm');

    nameSpan.textContent = enduserName;
    form.action = `/admin/endusers/${enduserId}/shift-user`;

    modal.style.display = 'flex';
}

function closeShiftUserModal() {
    document.getElementById('shiftUserModal').style.display = 'none';
}


let loggedInUserName = "{{ Auth::user()->name }}"; // dynamically get logged-in user's name

function openAddNoteModal(enduserId, name) {
  // Set the end-user name
  document.getElementById('noteUserName').textContent = name;

  // Set the form action dynamically
  document.getElementById('addNoteForm').action = `/admin/endusers/${enduserId}/add-note`;

  // Auto-fill and disable "Contacted By" field
  const contactedByInput = document.querySelector('input[name="contacted_by"]');
  contactedByInput.value = loggedInUserName;
  contactedByInput.readOnly = true;
  contactedByInput.style.backgroundColor = "#f1f5f9"; // light gray to indicate non-editable

  // Show modal
  document.getElementById('addNoteModal').style.display = 'flex';

  // Set current time in IST
  const now = new Date().toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' });
  document.getElementById('currentTime').textContent = now;
}

function closeAddNoteModal() {
  document.getElementById('addNoteModal').style.display = 'none';
}

function viewNotes(enduserId, name) {
  document.getElementById('viewNoteUserName').textContent = name;
  const container = document.getElementById('notesContainer');
  container.innerHTML = '<p style="text-align:center; color:#64748b;">Loading...</p>';

  fetch(`/admin/endusers/${enduserId}/notes`)
    .then(res => res.json())
    .then(notes => {
      if (notes.length === 0) {
        container.innerHTML = '<p style="color:#94a3b8;">No notes found.</p>';
        return;
      }

      container.innerHTML = notes.map(note => `
        <div style="border:1px solid #e2e8f0; border-radius:8px; padding:12px; margin-bottom:10px;">
          <div style="font-size:13px; color:#475569;">
            <strong>Contacted By:</strong> ${note.contacted_by}<br>
            <strong>Date:</strong> ${new Date(note.created_at).toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' })}
          </div>
          <div style="margin-top:6px; color:#0f172a;">${note.description}</div>
        </div>
      `).join('');
    })
    .catch(() => {
      container.innerHTML = '<p style="color:#ef4444;">Failed to load notes. Try again.</p>';
    });

  document.getElementById('viewNotesModal').style.display = 'flex';
}

function closeViewNotesModal() {
  document.getElementById('viewNotesModal').style.display = 'none';
}


function openKycModal(id, name) {
    const modal = document.getElementById('assignKycModal');
    const nameSpan = document.getElementById('kycUserName');
    const form = document.getElementById('assignKycForm');
    const select = document.getElementById('kyc_exec_id');

    nameSpan.textContent = name;
form.action = `/admin/endusers/${id}/assign-kyc`;
    select.value = ''; // reset dropdown

    modal.style.display = 'flex';
}

function closeAssignKycModal() {
    document.getElementById('assignKycModal').style.display = 'none';
}

</script>
