<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaveRequestRequest;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function index(): View
    {
        $leaves = LeaveRequest::with('employee')->latest()->paginate(10);

        return view('leaves.index', compact('leaves'));
    }

    public function create(): View
    {
        $employees = Employee::orderBy('name')->get();

        return view('leaves.create', compact('employees'));
    }

    public function store(LeaveRequestRequest $request): RedirectResponse
    {
        LeaveRequest::create($request->validated());

        return redirect()->route('leaves.index')
            ->with('success', 'Leave request submitted successfully.');
    }

    public function show($id): View
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->load('employee');

        return view('leaves.show', compact('leave'));
    }

    public function destroy(LeaveRequest $leave): RedirectResponse
    {
        if ($leave->status !== 'pending') {
            return back()->with('error', 'Only pending leave requests can be deleted.');
        }

        $leave->delete();

        return redirect()->route('leaves.index')
            ->with('success', 'Leave request deleted successfully.');
    }
}
