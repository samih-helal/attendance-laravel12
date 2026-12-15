{{-- Shared navigation links: used by the sidebar (desktop) and the navbar (mobile). --}}
@php $isManager = session('user.role') === 'manager'; @endphp

<a class="nav-link {{ $linkClass ?? '' }} {{ request()->routeIs('lectures.*') ? 'active' : '' }}" href="{{ route('lectures.index') }}">
    <i class="bi bi-calendar-check"></i> الحضور
</a>
<a class="nav-link {{ $linkClass ?? '' }} {{ request()->routeIs('attendance.days.*') ? 'active' : '' }}" href="{{ route('attendance.days.index') }}">
    <i class="bi bi-clock-history"></i> الأيام السابقة
</a>
@if($isManager)
<a class="nav-link {{ $linkClass ?? '' }} {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.absence') }}">
    <i class="bi bi-file-earmark-bar-graph"></i> التقارير
</a>
@endif
<hr class="border-white opacity-25 my-2">
@if($isManager)
<a class="nav-link {{ $linkClass ?? '' }} {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
    <i class="bi bi-people"></i> المستخدمون
</a>
@endif
<a class="nav-link {{ $linkClass ?? '' }} {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">
    <i class="bi bi-book"></i> المقررات
</a>
<a class="nav-link {{ $linkClass ?? '' }} {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">
    <i class="bi bi-person"></i> الطلاب
</a>
<a class="nav-link {{ $linkClass ?? '' }} {{ request()->routeIs('exams.*') ? 'active' : '' }}" href="{{ route('exams.index') }}">
    <i class="bi bi-clipboard-data"></i> الامتحانات
</a>
