@extends('layouts.app')

@section('title', 'Employees')
@section('page-title', 'Employees')

@section('topbar-actions')
    <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">
        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Employee
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">All Employees</span>
        <span style="font-size:0.8rem;color:var(--ink-3);">{{ $employees->total() }} records</span>
    </div>

    @if($employees->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">👥</div>
            <h3>No employees yet</h3>
            <p>Add your first employee to get started.</p>
            <a href="{{ route('employees.create') }}" class="btn btn-primary" style="margin-top:16px;">Add Employee</a>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>Leaves</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $emp)
                    <tr>
                        <td style="color:var(--ink-3);font-size:0.8rem;">{{ $emp->id }}</td>
                        <td class="td-name">
                            <a href="{{ route('employees.show', $emp) }}" style="color:var(--ink);text-decoration:none;font-weight:500;">
                                {{ $emp->name }}
                            </a>
                        </td>
                        <td style="font-size:0.85rem;">{{ $emp->email }}</td>
                        <td style="font-size:0.85rem;">{{ $emp->phone }}</td>
                        <td>
                            <span style="background:var(--paper-2);padding:3px 9px;border-radius:100px;font-size:0.75rem;font-weight:500;color:var(--ink-2);">
                                {{ $emp->department }}
                            </span>
                        </td>
                        <td>
                            <span style="font-size:0.85rem;color:var(--ink-3);">{{ $emp->leave_requests_count }}</span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('employees.show', $emp) }}" class="btn-ghost" title="View">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('employees.edit', $emp) }}" class="btn-ghost" title="Edit">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <button
                                    class="btn-ghost danger"
                                    onclick="confirmDelete('{{ route('employees.destroy', $emp) }}', 'Delete {{ addslashes($emp->name) }}? All their leave requests will also be removed.')"
                                    title="Delete">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="padding:16px 24px;">
            {{ $employees->links('layouts.pagination') }}
        </div>
    @endif
</div>
@endsection
