@extends('layouts.app')

@section('title', 'Add Employee')
@section('page-title', 'Add Employee')

@section('topbar-actions')
    <a href="{{ route('employees.index') }}" class="btn btn-secondary btn-sm">← Back</a>
@endsection

@section('content')
<div class="card" style="max-width:640px;">
    <div class="card-header">
        <span class="card-title">New Employee</span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('employees.store') }}">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="name">Full Name <span style="color:var(--red)">*</span></label>
                    <input type="text" id="name" name="name"
                        class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                        value="{{ old('name') }}" placeholder="e.g. Jane Doe" autofocus>
                    @error('name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address <span style="color:var(--red)">*</span></label>
                    <input type="email" id="email" name="email"
                        class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        value="{{ old('email') }}" placeholder="jane@company.com">
                    @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number <span style="color:var(--red)">*</span></label>
                    <input type="text" id="phone" name="phone"
                        class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                        value="{{ old('phone') }}" placeholder="+91 9876543210">
                    @error('phone') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="department">Department <span style="color:var(--red)">*</span></label>
                    <select id="department" name="department"
                        class="form-control {{ $errors->has('department') ? 'is-invalid' : '' }}">
                        <option value="">Select department…</option>
                        @foreach(['Engineering', 'Product', 'Design', 'Marketing', 'Sales', 'Finance', 'HR', 'Operations', 'Legal'] as $dept)
                            <option value="{{ $dept }}" {{ old('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                        @endforeach
                    </select>
                    @error('department') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn btn-primary">Save Employee</button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
