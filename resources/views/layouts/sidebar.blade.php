{{-- Sidebar dinamis sesuai role --}}
@php $role = auth()->user()->role; @endphp

@if ($role === 'admin')
    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-2">Admin</p>
    <a href="{{ route('admin.dashboard') }}"         @class(['sidebar-link', 'active' => request()->routeIs('admin.dashboard')])>🏠 Dashboard</a>
    <a href="{{ route('admin.users.index') }}"       @class(['sidebar-link', 'active' => request()->routeIs('admin.users.*')])>👥 Manajemen User</a>
    <a href="{{ route('admin.assignments.index') }}" @class(['sidebar-link', 'active' => request()->routeIs('admin.assignments.*')])>🔗 Penugasan</a>
    <a href="{{ route('admin.logbooks.index') }}"    @class(['sidebar-link', 'active' => request()->routeIs('admin.logbooks.*')])>📋 Rekap Logbook</a>
    <a href="{{ route('admin.activity-logs') }}"     @class(['sidebar-link', 'active' => request()->routeIs('admin.activity-logs')])>📝 Audit Log</a>

@elseif ($role === 'staff')
    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-2">Staff</p>
    <a href="{{ route('staff.dashboard') }}"         @class(['sidebar-link', 'active' => request()->routeIs('staff.dashboard')])>🏠 Dashboard</a>
    <a href="{{ route('staff.logbooks.index') }}"    @class(['sidebar-link', 'active' => request()->routeIs('staff.logbooks.*')])>📋 Logbook Saya</a>
    <a href="{{ route('staff.logbooks.create') }}"   @class(['sidebar-link', 'active' => request()->routeIs('staff.logbooks.create')])>➕ Isi Logbook</a>

@elseif ($role === 'verifier')
    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-2">Verifier</p>
    <a href="{{ route('verifier.dashboard') }}"      @class(['sidebar-link', 'active' => request()->routeIs('verifier.dashboard')])>🏠 Dashboard</a>
    <a href="{{ route('verifier.logbooks.index') }}" @class(['sidebar-link', 'active' => request()->routeIs('verifier.logbooks.*')])>📋 Verifikasi Logbook</a>
@endif

<style>
    .sidebar-link {
        display: block;
        padding: 0.45rem 0.75rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #374151;
        text-decoration: none;
        transition: background 0.15s;
    }
    .sidebar-link:hover { background: #f3f4f6; }
    .sidebar-link.active { background: #eff6ff; color: #1d4ed8; font-weight: 500; }
</style>
