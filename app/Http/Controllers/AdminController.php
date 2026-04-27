<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'total_employees'  => Employee::count(),
            'total_leaves'     => LeaveRequest::count(),
            'pending_leaves'   => LeaveRequest::where('status', 'pending')->count(),
            'approved_leaves'  => LeaveRequest::where('status', 'approved')->count(),
            'rejected_leaves'  => LeaveRequest::where('status', 'rejected')->count(),
        ];

        $recentLeaves = LeaveRequest::with('employee')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentLeaves'));
    }

    public function leaves(Request $request): View
    {
        $query = LeaveRequest::with('employee')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        $leaves    = $query->paginate(10)->withQueryString();
        $employees = Employee::orderBy('name')->get();

        return view('admin.leaves', compact('leaves', 'employees'));
    }

    public function approve(Request $request, LeaveRequest $leave): RedirectResponse
    {
        if ($leave->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        $leave->update([
            'status'        => 'approved',
            'admin_remarks' => $request->input('admin_remarks'),
        ]);

        return back()->with('success', "Leave approved for {$leave->employee->name}.");
    }

    public function reject(Request $request, LeaveRequest $leave): RedirectResponse
    {
        if ($leave->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        $request->validate([
            'admin_remarks' => ['required', 'string', 'min:5'],
        ], [
            'admin_remarks.required' => 'Please provide a reason for rejection.',
        ]);

        $leave->update([
            'status'        => 'rejected',
            'admin_remarks' => $request->admin_remarks,
        ]);

        return back()->with('success', "Leave rejected for {$leave->employee->name}.");
    }
}
