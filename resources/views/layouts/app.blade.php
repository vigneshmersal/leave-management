<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Leave Management') — LeaveFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink: #0f0e0c;
            --ink-2: #3d3b36;
            --ink-3: #7a776e;
            --paper: #f7f5f0;
            --paper-2: #eeece6;
            --paper-3: #e2dfd7;
            --accent: #c8522a;
            --accent-2: #e8845e;
            --accent-pale: #fdf0ea;
            --green: #2e7d5a;
            --green-pale: #e8f5ee;
            --red: #b83232;
            --red-pale: #fdeaea;
            --amber: #b06000;
            --amber-pale: #fff7e0;
            --border: #d8d5cd;
            --shadow: 0 1px 3px rgba(15,14,12,0.08), 0 4px 12px rgba(15,14,12,0.04);
            --shadow-md: 0 2px 8px rgba(15,14,12,0.10), 0 8px 24px rgba(15,14,12,0.06);
            --radius: 10px;
            --radius-sm: 6px;
        }

        html { font-size: 16px; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--paper);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: var(--ink);
            color: var(--paper);
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0; top: 0;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .brand-name {
            font-family: 'DM Serif Display', serif;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
            color: #fff;
        }

        .brand-sub {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.4);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .sidebar-nav {
            padding: 20px 12px;
            flex: 1;
        }

        .nav-section {
            font-size: 0.65rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
            padding: 12px 12px 6px;
            margin-top: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--radius-sm);
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 400;
            transition: all 0.15s;
            margin-bottom: 2px;
        }

        .nav-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .nav-link.active { background: var(--accent); color: #fff; font-weight: 500; }

        .nav-link .icon {
            width: 18px;
            height: 18px;
            opacity: 0.8;
            flex-shrink: 0;
        }

        .sidebar-footer {
            padding: 16px 24px;
            border-top: 1px solid rgba(255,255,255,0.08);
            font-size: 0.72rem;
            color: rgba(255,255,255,0.25);
        }

        /* Main */
        .main-wrap {
            margin-left: 240px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: var(--paper);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .page-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.25rem;
            color: var(--ink);
        }

        .topbar-actions { display: flex; gap: 10px; align-items: center; }

        .main-content { padding: 32px; flex: 1; }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            font-size: 0.875rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid;
        }

        .alert-success { background: var(--green-pale); color: var(--green); border-color: #b3d9c7; }
        .alert-error { background: var(--red-pale); color: var(--red); border-color: #f0b8b8; }

        /* Cards */
        .card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.1rem;
            color: var(--ink);
        }

        .card-body { padding: 24px; }

        /* Stats grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
        }

        .stat-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--ink-3);
            margin-bottom: 8px;
        }

        .stat-value {
            font-family: 'DM Serif Display', serif;
            font-size: 2rem;
            color: var(--ink);
            line-height: 1;
        }

        .stat-card.accent { background: var(--accent); border-color: var(--accent); }
        .stat-card.accent .stat-label,
        .stat-card.accent .stat-value { color: #fff; }

        /* Table */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }

        thead th {
            text-align: left;
            padding: 12px 16px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--ink-3);
            font-weight: 600;
            background: var(--paper);
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid var(--paper-2);
            transition: background 0.1s;
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--paper); }

        tbody td {
            padding: 14px 16px;
            color: var(--ink-2);
            vertical-align: middle;
        }

        .td-name { font-weight: 500; color: var(--ink); }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 100px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .badge-pending  { background: var(--amber-pale); color: var(--amber); }
        .badge-approved { background: var(--green-pale); color: var(--green); }
        .badge-rejected { background: var(--red-pale); color: var(--red); }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: var(--radius-sm);
            font-size: 0.875rem;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            transition: all 0.15s;
            white-space: nowrap;
        }

        .btn-primary { background: var(--accent); color: #fff; border-color: var(--accent); }
        .btn-primary:hover { background: #b04520; border-color: #b04520; }

        .btn-secondary { background: #fff; color: var(--ink-2); border-color: var(--border); }
        .btn-secondary:hover { background: var(--paper-2); border-color: var(--ink-3); }

        .btn-success { background: var(--green); color: #fff; border-color: var(--green); }
        .btn-success:hover { background: #246648; }

        .btn-danger { background: var(--red); color: #fff; border-color: var(--red); }
        .btn-danger:hover { background: #9a2929; }

        .btn-sm { padding: 5px 12px; font-size: 0.8rem; }

        .btn-ghost {
            background: none;
            border: none;
            color: var(--ink-3);
            padding: 5px 8px;
            font-size: 0.8rem;
            cursor: pointer;
            border-radius: var(--radius-sm);
            font-family: 'DM Sans', sans-serif;
            transition: all 0.15s;
        }
        .btn-ghost:hover { background: var(--paper-2); color: var(--ink); }
        .btn-ghost.danger:hover { background: var(--red-pale); color: var(--red); }

        /* Forms */
        .form-group { margin-bottom: 20px; }

        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--ink-2);
            margin-bottom: 6px;
            letter-spacing: 0.2px;
        }

        .form-control {
            width: 100%;
            padding: 10px 13px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 0.875rem;
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            background: #fff;
            transition: border-color 0.15s, box-shadow 0.15s;
            appearance: none;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(200, 82, 42, 0.12);
        }

        .form-control.is-invalid {
            border-color: var(--red);
        }

        .invalid-feedback {
            font-size: 0.78rem;
            color: var(--red);
            margin-top: 5px;
            display: block;
        }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 640px) { .form-grid { grid-template-columns: 1fr; } }

        textarea.form-control { resize: vertical; min-height: 90px; }

        /* Pagination */
        .pagination { display: flex; gap: 4px; justify-content: flex-end; margin-top: 16px; }
        .pagination a, .pagination span {
            padding: 6px 12px;
            border-radius: var(--radius-sm);
            font-size: 0.8rem;
            text-decoration: none;
            color: var(--ink-2);
            border: 1px solid var(--border);
            background: #fff;
            transition: all 0.12s;
        }
        .pagination a:hover { background: var(--paper-2); }
        .pagination span.active-page { background: var(--accent); color: #fff; border-color: var(--accent); }

        /* Action row */
        .actions { display: flex; gap: 6px; align-items: center; }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 56px 24px;
            color: var(--ink-3);
        }

        .empty-state-icon { font-size: 2.5rem; margin-bottom: 12px; }
        .empty-state h3 { font-family: 'DM Serif Display', serif; font-size: 1.2rem; color: var(--ink-2); margin-bottom: 6px; }
        .empty-state p { font-size: 0.875rem; }

        /* Confirm delete modal */
        .modal-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(15,14,12,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.show { display: flex; }

        .modal {
            background: #fff;
            border-radius: var(--radius);
            padding: 28px;
            max-width: 400px;
            width: 90%;
            box-shadow: var(--shadow-md);
        }

        .modal-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.2rem;
            margin-bottom: 8px;
        }

        .modal-body { font-size: 0.875rem; color: var(--ink-2); margin-bottom: 20px; }

        .modal-footer { display: flex; gap: 10px; justify-content: flex-end; }

        /* Detail view */
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 640px) { .detail-grid { grid-template-columns: 1fr; } }

        .detail-item label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--ink-3);
            display: block;
            margin-bottom: 4px;
        }

        .detail-item p {
            font-size: 0.9rem;
            color: var(--ink);
            font-weight: 400;
        }

        .divider { border: none; border-top: 1px solid var(--border); margin: 20px 0; }

        /* Remarks box */
        .remarks-box {
            background: var(--paper);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 12px 14px;
            font-size: 0.875rem;
            color: var(--ink-2);
        }

        /* Inline form */
        .inline-form { display: inline; }
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-name">LeaveFlow</div>
        <div class="brand-sub">Management System</div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Overview</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>

        <div class="nav-section">Employees</div>
        <a href="{{ route('employees.index') }}" class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/></svg>
            All Employees
        </a>
        <a href="{{ route('employees.create') }}" class="nav-link">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            Add Employee
        </a>

        <div class="nav-section">Leaves</div>
        <a href="{{ route('leaves.index') }}" class="nav-link {{ request()->routeIs('leaves.*') ? 'active' : '' }}">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            All Requests
        </a>
        <a href="{{ route('leaves.create') }}" class="nav-link">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Apply Leave
        </a>

        <div class="nav-section">Admin</div>
        <a href="{{ route('admin.leaves') }}" class="nav-link {{ request()->routeIs('admin.leaves') ? 'active' : '' }}">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Approve / Reject
        </a>
    </nav>
    <div class="sidebar-footer">© {{ date('Y') }} LeaveFlow</div>
</aside>

<div class="main-wrap">
    <div class="topbar">
        <div class="page-title">@yield('page-title', 'Dashboard')</div>
        <div class="topbar-actions">@yield('topbar-actions')</div>
    </div>

    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>

<!-- Delete Modal -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="modal-title">Confirm Delete</div>
        <div class="modal-body" id="deleteModalBody">Are you sure you want to delete this record? This action cannot be undone.</div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
            <form id="deleteForm" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
function confirmDelete(action, msg) {
    document.getElementById('deleteModalBody').textContent = msg || 'Are you sure you want to delete this record?';
    document.getElementById('deleteForm').action = action;
    document.getElementById('deleteModal').classList.add('show');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('show');
}

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});
</script>

@stack('scripts')
</body>
</html>
