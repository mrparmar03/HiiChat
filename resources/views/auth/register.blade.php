@extends('auth.layout')

@section('title', 'Register')

@section('content')
    <div class='auth-card'>
        <h2 class='auth-title'>Create Account 🚀</h2>
        <p class='auth-subtitle'>Start chatting in seconds</p>

        <form method='POST' action='{{ route('register') }}'>
            @csrf

            <div class='input-group'>
                <input type='text' name='name' value='{{ old('name') }}' required>
                <label>Full Name</label>
                @error('name')
                    <span class='error'>{{ $message }}</span>
                @enderror
            </div>

            <div class='input-group'>
                <input type='text' name='username' value='{{ old('username') }}' required>
                <label>Username</label>
                @error('username')
                    <span class='error'>{{ $message }}</span>
                @enderror
            </div>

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

            <button class='btn-primary'>Create Account</button>

            <p class='switch-auth'>
                Already have an account?
                <a href='{{ route('login') }}'>Login</a>
            </p>
        </form>
    </div>
@endsection
