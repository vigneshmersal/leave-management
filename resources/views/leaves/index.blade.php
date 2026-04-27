@extends('layouts.app')

@section('title', 'Leave Requests')
@section('page-title', 'Leave Requests')

@section('topbar-actions')
    <a href="{{ route('leaves.create') }}" class="btn btn-primary btn-sm">
        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Apply Leave
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">All Leave Requests</span>
        <span style="font-size:0.8rem;color:var(--ink-3);">{{ $leaves->total() }} total</span>
    </div>

    @if($leaves->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📋</div>
            <h3>No leave requests</h3>
            <p>No leave requests have been submitted yet.</p>
            <a href="{{ route('leaves.create') }}" class="btn btn-primary" style="margin-top:16px;">Apply for Leave</a>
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
                        <th>Applied On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leaves as $leave)
                    <tr>
                        <td style="color:var(--ink-3);font-size:0.8rem;">{{ $leave->id }}</td>
                        <td class="td-name">
                            <a href="{{ route('employees.show', $leave->employee) }}" style="color:var(--ink);text-decoration:none;">
                                {{ $leave->employee->name }}
                            </a>
                        </td>
                        <td style="font-size:0.82rem;color:var(--ink-3);">{{ $leave->employee->department }}</td>
                        <td>{{ $leave->from_date->format('d M Y') }}</td>
                        <td>{{ $leave->to_date->format('d M Y') }}</td>
                        <td>{{ $leave->duration }}</td>
                        <td style="max-width:160px;">
                            <span title="{{ $leave->reason }}" style="display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:0.82rem;color:var(--ink-3);">
                                {{ $leave->reason }}
                            </span>
                        </td>
                        <td><span class="badge {{ $leave->status_badge }}">{{ ucfirst($leave->status) }}</span></td>
                        <td style="font-size:0.8rem;color:var(--ink-3);">{{ $leave->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('leaves.show', $leave) }}" class="btn-ghost" title="View">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                @if($leave->status === 'pending')
                                    <button
                                        class="btn-ghost danger"
                                        onclick="confirmDelete('{{ route('leaves.destroy', $leave) }}', 'Delete this pending leave request?')"
                                        title="Delete">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                @endif
                            </div>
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
@endsection
