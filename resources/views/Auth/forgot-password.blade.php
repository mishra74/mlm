@extends('user.layout.app')

@section('content')
<div class="container">
    <h2>Forgot Password</h2>

    @if (session('status'))
        <div>{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div>
            <label>Email Address</label>
            <input type="email" name="email" required autofocus>
            @error('email')
                <span>{{ $message }}</span>
            @enderror
        </div>

        <button type="submit">Send Reset Link</button>
    </form>
</div>
@endsection
