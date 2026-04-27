@extends('layouts.app')

@section('title', $employee->name)
@section('page-title', $employee->name)

@section('topbar-actions')
    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-secondary btn-sm">Edit</a>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">← Back</a>
@endsection

@section('content')

<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <span class="card-title">Employee Details</span>
        <span style="background:var(--paper-2);padding:3px 10px;border-radius:100px;font-size:0.75rem;font-weight:500;color:var(--ink-2);">
            {{ $employee->department }}
        </span>
    </div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item">
                <label>Full Name</label>
                <p>{{ $employee->name }}</p>
            </div>
            <div class="detail-item">
                <label>Email Address</label>
                <p>{{ $employee->email }}</p>
            </div>
            <div class="detail-item">
                <label>Phone Number</label>
                <p>{{ $employee->phone }}</p>
            </div>
            <div class="detail-item">
                <label>Department</label>
                <p>{{ $employee->department }}</p>
            </div>
            <div class="detail-item">
                <label>Member Since</label>
                <p>{{ $employee->created_at->format('d M Y') }}</p>
            </div>
            <div class="detail-item">
                <label>Total Leave Requests</label>
                <p>{{ $employee->leaveRequests->count() }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Leave History</span>
        <a href="{{ route('leaves.create') }}?employee_id={{ $employee->id }}" class="btn btn-primary btn-sm">Apply Leave</a>
    </div>

    @if($employee->leaveRequests->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📅</div>
            <h3>No leave history</h3>
            <p>This employee has not applied for any leave yet.</p>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employee->leaveRequests as $leave)
                    <tr>
                        <td>{{ $leave->from_date->format('d M Y') }}</td>
                        <td>{{ $leave->to_date->format('d M Y') }}</td>
                        <td>{{ $leave->duration }}</td>
                        <td style="max-width:200px;font-size:0.82rem;color:var(--ink-3);">{{ $leave->reason }}</td>
                        <td><span class="badge {{ $leave->status_badge }}">{{ ucfirst($leave->status) }}</span></td>
                        <td style="font-size:0.82rem;color:var(--ink-3);">{{ $leave->admin_remarks ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
