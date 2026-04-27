@extends('layouts.app')

@section('title', 'Manage Leave Requests')
@section('page-title', 'Manage Leave Requests')

@section('content')

{{-- Filter Bar --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 24px;">
        <form method="GET" action="{{ route('admin.leaves') }}" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
            <div style="flex:1;min-width:160px;">
                <label class="form-label">Filter by Status</label>
                <select name="status" class="form-control">
                    <option value="">All Statuses</option>
                    <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div style="flex:2;min-width:200px;">
                <label class="form-label">Filter by Employee</label>
                <select name="employee_id" class="form-control">
                    <option value="">All Employees</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>
                            {{ $emp->name }} — {{ $emp->department }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.leaves') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Leave Requests</span>
        <span style="font-size:0.8rem;color:var(--ink-3);">{{ $leaves->total() }} total</span>
    </div>

    @if($leaves->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">✅</div>
            <h3>No requests to review</h3>
            <p>All caught up — no leave requests match your filters.</p>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leaves as $leave)
                    <tr>
                        <td style="color:var(--ink-3);font-size:0.8rem;">{{ $leave->id }}</td>
                        <td class="td-name">{{ $leave->employee->name }}</td>
                        <td style="font-size:0.82rem;color:var(--ink-3);">{{ $leave->employee->department }}</td>
                        <td>{{ $leave->from_date->format('d M Y') }}</td>
                        <td>{{ $leave->to_date->format('d M Y') }}</td>
                        <td>{{ $leave->duration }}</td>
                        <td style="max-width:180px;">
                            <span title="{{ $leave->reason }}" style="display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:0.82rem;color:var(--ink-3);">
                                {{ $leave->reason }}
                            </span>
                        </td>
                        <td><span class="badge {{ $leave->status_badge }}">{{ ucfirst($leave->status) }}</span></td>
                        <td>
                            @if($leave->status === 'pending')
                                <div class="actions">
                                    <button class="btn btn-sm btn-success"
                                        onclick="openApprove({{ $leave->id }}, '{{ $leave->employee->name }}')">
                                        Approve
                                    </button>
                                    <button class="btn btn-sm btn-danger"
                                        onclick="openReject({{ $leave->id }}, '{{ $leave->employee->name }}')">
                                        Reject
                                    </button>
                                </div>
                            @else
                                <div>
                                    <span style="font-size:0.78rem;color:var(--ink-3);">{{ ucfirst($leave->status) }}</span>
                                    @if($leave->admin_remarks)
                                        <span title="{{ $leave->admin_remarks }}" style="cursor:help;color:var(--accent);font-size:0.75rem;display:block;">
                                            Has remarks ↗
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="padding:16px 24px;">
            {{ $leaves->links('layouts.pagination') }}
        </div>
    @endif
</div>

{{-- Approve Modal --}}
<div class="modal-overlay" id="approveModal">
    <div class="modal">
        <div class="modal-title">Approve Leave</div>
        <div class="modal-body">
            Approving leave for <strong id="approveEmpName"></strong>. Add optional remarks below.
        </div>
        <form id="approveForm" method="POST">
            @csrf @method('PATCH')
            <div class="form-group">
                <label class="form-label">Remarks (optional)</label>
                <textarea name="admin_remarks" class="form-control" rows="2" placeholder="Any notes for the employee..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn btn-success">Confirm Approve</button>
            </div>
        </form>
    </div>
</div>

{{-- Reject Modal --}}
<div class="modal-overlay" id="rejectModal">
    <div class="modal">
        <div class="modal-title">Reject Leave</div>
        <div class="modal-body">
            Rejecting leave for <strong id="rejectEmpName"></strong>. Please provide a reason.
        </div>
        <form id="rejectForm" method="POST">
            @csrf @method('PATCH')
            <div class="form-group">
                <label class="form-label">Reason for Rejection <span style="color:var(--red)">*</span></label>
                <textarea name="admin_remarks" class="form-control" rows="2" required placeholder="Explain why this leave is rejected..."></textarea>
                @error('admin_remarks')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn btn-danger">Confirm Reject</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openApprove(id, name) {
    document.getElementById('approveEmpName').textContent = name;
    document.getElementById('approveForm').action = '/admin/leaves/' + id + '/approve';
    document.getElementById('approveModal').classList.add('show');
}

function openReject(id, name) {
    document.getElementById('rejectEmpName').textContent = name;
    document.getElementById('rejectForm').action = '/admin/leaves/' + id + '/reject';
    document.getElementById('rejectModal').classList.add('show');
}

function closeModals() {
    document.getElementById('approveModal').classList.remove('show');
    document.getElementById('rejectModal').classList.remove('show');
}

document.querySelectorAll('.modal-overlay').forEach(el => {
    el.addEventListener('click', function(e) {
        if (e.target === this) closeModals();
    });
});
</script>
@endpush

@endsection
