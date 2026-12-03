@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
<div class="login-box wrap">
    <h1>تسجيل الدخول</h1>
    <form class="form" method="POST" action="{{ route('login') }}" style="grid-template-columns:1fr">
        @csrf
        <label>البريد الإلكتروني
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<span class="err">{{ $message }}</span>@enderror
        </label>
        <label>كلمة المرور
            <input type="password" name="password" required>
        </label>
        <label class="check"><input type="checkbox" name="remember" value="1"> تذكرني</label>
        <button class="btn" type="submit">دخول</button>
    </form>
</div>
@endsection
