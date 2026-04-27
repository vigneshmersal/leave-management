@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('topbar-actions')
    <a href="{{ route('leaves.create') }}" class="btn btn-primary btn-sm">
        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Apply Leave
    </a>
@endsection

@section('content')

<div class="stats-grid">
    <div class="stat-card accent">
        <div class="stat-label">Total Employees</div>
        <div class="stat-value">{{ $stats['total_employees'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pending Requests</div>
        <div class="stat-value">{{ $stats['pending_leaves'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Approved</div>
        <div class="stat-value">{{ $stats['approved_leaves'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Rejected</div>
        <div class="stat-value">{{ $stats['rejected_leaves'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Requests</div>
        <div class="stat-value">{{ $stats['total_leaves'] }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Recent Leave Requests</span>
        <a href="{{ route('admin.leaves') }}" class="btn btn-secondary btn-sm">View All</a>
    </div>

    @if($recentLeaves->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📋</div>
            <h3>No leave requests yet</h3>
            <p>Leave requests will appear here once employees apply.</p>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentLeaves as $leave)
                    <tr>
                        <td class="td-name">{{ $leave->employee->name }}</td>
                        <td>{{ $leave->employee->department }}</td>
                        <td>{{ $leave->from_date->format('d M Y') }}</td>
                        <td>{{ $leave->to_date->format('d M Y') }}</td>
                        <td>{{ $leave->duration }}</td>
                        <td><span class="badge {{ $leave->status_badge }}">{{ ucfirst($leave->status) }}</span></td>
                        <td>
                            @if($leave->status === 'pending')
                                <a href="{{ route('admin.leaves') }}" class="btn btn-sm btn-secondary">Review</a>
                            @else
                                <span style="color:var(--ink-3); font-size:0.8rem;">Processed</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
