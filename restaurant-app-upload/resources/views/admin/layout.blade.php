@extends('layouts.app')

@section('content')
<div class="admin-bar">
    <div class="wrap">
        <strong>لوحة التحكم</strong>
        <a href="{{ route('admin.dishes.index') }}" class="{{ request()->routeIs('admin.dishes.*') ? 'on' : '' }}">الأطباق</a>
        <a href="{{ route('admin.reservations.index') }}" class="{{ request()->routeIs('admin.reservations.*') ? 'on' : '' }}">الحجوزات</a>
        <a href="{{ route('home') }}" target="_blank">عرض الموقع</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button>تسجيل الخروج</button></form>
    </div>
</div>
<main class="admin-main">
    <div class="wrap">
        @if (session('success'))<div class="alert ok" role="status">{{ session('success') }}</div>@endif
        @yield('admin')
    </div>
</main>
@endsection
