{{-- Role-aware sidebar (included from layouts/app when authenticated) --}}
<aside class="scrollbar-thin flex w-64 shrink-0 flex-col border-r border-slate-200/80 bg-white">
    <div class="flex h-14 items-center gap-2 border-b border-slate-100 px-4">
        <a href="{{ url('/') }}" class="truncate text-lg font-bold tracking-tight text-brand-700">{{ config('app.name') }}</a>
    </div>
    <nav class="flex-1 space-y-1 overflow-y-auto px-2 py-4">
        @if(auth()->user()->isStudent())
            <p class="sidebar-section-title">Student</p>
            <a href="{{ route('student.dashboard') }}" class="sidebar-link {{ request()->routeIs('student.dashboard') ? 'sidebar-link-active' : '' }}">
                <svg class="h-5 w-5 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6z"/></svg>
                My registration
            </a>
            <a href="{{ route('student.documents.index') }}" class="sidebar-link {{ request()->routeIs('student.documents.*') ? 'sidebar-link-active' : '' }}">
                <svg class="h-5 w-5 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Documents
            </a>
            <a href="{{ route('student.notifications.index') }}" class="sidebar-link {{ request()->routeIs('student.notifications.*') ? 'sidebar-link-active' : '' }}">
                <svg class="h-5 w-5 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                Notifications
            </a>
        @elseif(auth()->user()->isRegistrar())
            <p class="sidebar-section-title">Overview</p>
            <a href="{{ route('registrar.dashboard') }}" class="sidebar-link {{ request()->routeIs('registrar.dashboard') ? 'sidebar-link-active' : '' }}">
                <svg class="h-5 w-5 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6z"/></svg>
                Dashboard
            </a>
            <p class="sidebar-section-title">Registrations</p>
            @php
                $regIndex = request()->routeIs('registrar.registrations.index');
                $curStatus = request('status');
            @endphp
            <a href="{{ route('registrar.registrations.index', ['status' => 'pending']) }}" class="sidebar-link {{ $regIndex && $curStatus === 'pending' ? 'sidebar-link-active' : '' }}">Pending</a>
            <a href="{{ route('registrar.registrations.index', ['status' => 'for_revision']) }}" class="sidebar-link {{ $regIndex && $curStatus === 'for_revision' ? 'sidebar-link-active' : '' }}">For revision</a>
            <a href="{{ route('registrar.registrations.index', ['status' => 'approved']) }}" class="sidebar-link {{ $regIndex && $curStatus === 'approved' ? 'sidebar-link-active' : '' }}">Approved</a>
            <a href="{{ route('registrar.registrations.index', ['status' => 'rejected']) }}" class="sidebar-link {{ $regIndex && $curStatus === 'rejected' ? 'sidebar-link-active' : '' }}">Rejected</a>
            <a href="{{ route('registrar.registrations.index') }}" class="sidebar-link {{ $regIndex && ! request()->filled('status') ? 'sidebar-link-active' : '' }}">All</a>
            <p class="sidebar-section-title">Insights</p>
            <a href="{{ route('registrar.reports') }}" class="sidebar-link {{ request()->routeIs('registrar.reports') ? 'sidebar-link-active' : '' }}">
                <svg class="h-5 w-5 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/></svg>
                Reports
            </a>
            <p class="sidebar-section-title">Activity</p>
            <a href="{{ route('registrar.notifications.index') }}" class="sidebar-link {{ request()->routeIs('registrar.notifications.*') ? 'sidebar-link-active' : '' }}">
                Notifications
            </a>
        @elseif(auth()->user()->isAdmin())
            <p class="sidebar-section-title">Overview</p>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'sidebar-link-active' : '' }}">
                Dashboard
            </a>
            <p class="sidebar-section-title">People</p>
            <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'sidebar-link-active' : '' }}">Employees</a>
            <a href="{{ route('admin.students.index') }}" class="sidebar-link {{ request()->routeIs('admin.students.*') ? 'sidebar-link-active' : '' }}">Students</a>
            <p class="sidebar-section-title">Configuration</p>
            <a href="{{ route('admin.document-types.index') }}" class="sidebar-link {{ request()->routeIs('admin.document-types.*') ? 'sidebar-link-active' : '' }}">Document types</a>
            <a href="{{ route('admin.school-years.index') }}" class="sidebar-link {{ request()->routeIs('admin.school-years.*') ? 'sidebar-link-active' : '' }}">School years</a>
            <p class="sidebar-section-title">Activity</p>
            <a href="{{ route('admin.notifications.index') }}" class="sidebar-link {{ request()->routeIs('admin.notifications.*') ? 'sidebar-link-active' : '' }}">Notifications</a>
        @endif
    </nav>
</aside>
