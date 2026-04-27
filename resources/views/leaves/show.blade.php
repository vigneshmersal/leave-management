@extends('layouts.app')

@section('title', 'Leave Request #' . $leave->id)
@section('page-title', 'Leave Request Details')

@section('topbar-actions')
    <a href="{{ route('leaves.index') }}" class="btn btn-secondary btn-sm">← Back</a>
@endsection

@section('content')

<div class="card" style="max-width:700px;">
    <div class="card-header">
        <span class="card-title">Request #{{ $leave->id }}</span>
        <span class="badge {{ $leave->status_badge }}" style="font-size:0.8rem;padding:5px 14px;">
            {{ ucfirst($leave->status) }}
        </span>
    </div>
    <div class="card-body">

        <div style="margin-bottom:20px;">
            <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.8px;color:var(--ink-3);margin-bottom:8px;">Employee</div>
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:40px;height:40px;background:var(--accent-pale);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:600;color:var(--accent);font-family:'DM Serif Display',serif;font-size:1rem;">
                    {{ substr($leave->employee->name, 0, 1) }}
                </div>
                <div>
                    <div style="font-weight:500;color:var(--ink);">{{ $leave->employee->name }}</div>
                    <div style="font-size:0.8rem;color:var(--ink-3);">{{ $leave->employee->department }} · {{ $leave->employee->email }}</div>
                </div>
            </div>
        </div>

        <hr class="divider">

        <div class="detail-grid">
            <div class="detail-item">
                <label>From Date</label>
                <p>{{ $leave->from_date->format('d M Y, l') }}</p>
            </div>
            <div class="detail-item">
                <label>To Date</label>
                <p>{{ $leave->to_date->format('d M Y, l') }}</p>
            </div>
            <div class="detail-item">
                <label>Duration</label>
                <p>{{ $leave->duration }} {{ Str::plural('day', $leave->duration) }}</p>
            </div>
            <div class="detail-item">
                <label>Applied On</label>
                <p>{{ $leave->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <hr class="divider">

        <div class="form-group">
            <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.8px;color:var(--ink-3);margin-bottom:8px;">Reason</div>
            <div class="remarks-box">{{ $leave->reason }}</div>
        </div>

        @if($leave->admin_remarks)
            <div class="form-group">
                <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.8px;color:var(--ink-3);margin-bottom:8px;">Admin Remarks</div>
                <div class="remarks-box" style="border-color: {{ $leave->status === 'approved' ? '#b3d9c7' : '#f0b8b8' }}; background: {{ $leave->status === 'approved' ? 'var(--green-pale)' : 'var(--red-pale)' }};">
                    {{ $leave->admin_remarks }}
                </div>
            </div>
        @endif

        @if($leave->status === 'pending')
            <hr class="divider">
            <div style="display:flex;gap:10px;">
                <a href="{{ route('admin.leaves') }}" class="btn btn-success btn-sm">Review in Admin Panel</a>
                <button
                    class="btn btn-danger btn-sm"
                    onclick="confirmDelete('{{ route('leaves.destroy', $leave) }}', 'Delete this pending leave request?')">
                    Delete Request
                </button>
            </div>
        @endif

    </div>
</div>

@endsection
