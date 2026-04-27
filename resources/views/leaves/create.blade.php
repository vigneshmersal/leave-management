@extends('layouts.app')

@section('title', 'Apply for Leave')
@section('page-title', 'Apply for Leave')

@section('topbar-actions')
    <a href="{{ route('leaves.index') }}" class="btn btn-secondary btn-sm">← Back</a>
@endsection

@section('content')
<div class="card" style="max-width:640px;">
    <div class="card-header">
        <span class="card-title">Leave Application</span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('leaves.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="employee_id">Employee <span style="color:var(--red)">*</span></label>
                <select id="employee_id" name="employee_id"
                    class="form-control {{ $errors->has('employee_id') ? 'is-invalid' : '' }}">
                    <option value="">Select employee…</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}"
                            {{ old('employee_id', request('employee_id')) == $emp->id ? 'selected' : '' }}>
                            {{ $emp->name }} — {{ $emp->department }}
                        </option>
                    @endforeach
                </select>
                @error('employee_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="from_date">From Date <span style="color:var(--red)">*</span></label>
                    <input type="date" id="from_date" name="from_date"
                        class="form-control {{ $errors->has('from_date') ? 'is-invalid' : '' }}"
                        value="{{ old('from_date') }}"
                        min="{{ date('Y-m-d') }}">
                    @error('from_date') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="to_date">To Date <span style="color:var(--red)">*</span></label>
                    <input type="date" id="to_date" name="to_date"
                        class="form-control {{ $errors->has('to_date') ? 'is-invalid' : '' }}"
                        value="{{ old('to_date') }}"
                        min="{{ date('Y-m-d') }}">
                    @error('to_date') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="reason">Reason for Leave <span style="color:var(--red)">*</span></label>
                <textarea id="reason" name="reason" rows="4"
                    class="form-control {{ $errors->has('reason') ? 'is-invalid' : '' }}"
                    placeholder="Describe the reason for your leave request (min. 10 characters)…">{{ old('reason') }}</textarea>
                @error('reason') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div style="background:var(--amber-pale);border:1px solid #f0d080;border-radius:var(--radius-sm);padding:10px 14px;margin-bottom:20px;font-size:0.82rem;color:var(--amber);">
                ⚠️ Leave requests are subject to admin approval. You will be notified once processed.
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary">Submit Application</button>
                <a href="{{ route('leaves.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-set min date for to_date when from_date changes
document.getElementById('from_date').addEventListener('change', function() {
    const toDate = document.getElementById('to_date');
    toDate.min = this.value;
    if (toDate.value && toDate.value < this.value) {
        toDate.value = this.value;
    }
});
</script>
@endpush
