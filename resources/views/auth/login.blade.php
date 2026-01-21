@extends('auth.layout')

@section('title', 'Login')

@section('content')
    <div class='auth-card'>
        <h2 class='auth-title'>Welcome Back 👋</h2>
        <p class='auth-subtitle'>Login to continue chatting</p>

        @if (session('success'))
            <p class='success'>{{ session('success') }}</p>
        @endif

        <form method='POST' action='{{ route('login') }}'>
            @csrf

            <div class='input-group'>
                <input type='email' name='email' value='{{ old('email') }}' required>
                <label>Email</label>
                @error('email')
                    <span class='error'>{{ $message }}</span>
                @enderror
            </div>

            <div class='input-group'>
                <input type='password' name='password' required>
                <label>Password</label>
                @error('password')
                    <span class='error'>{{ $message }}</span>
                @enderror
            </div>

            <button class='btn-primary'>Login</button>

            <p class='switch-auth'>
                Don’t have an account?
                <a href='{{ route('register') }}'>Create account</a>
            </p>
        </form>
    </div>
@endsection
