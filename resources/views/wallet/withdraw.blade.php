@extends('user.layout.app')

@section('content')
<div class="container">
    <h2>Withdraw Funds</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('withdraw.submit') }}">
        @csrf

        <div class="form-group">
            <label for="amount">Amount to Withdraw:</label>
            <input type="number" name="amount" class="form-control" min="1" required>
        </div>

        <div class="form-group mt-3">
            <button type="submit" class="btn btn-primary">Withdraw</button>
        </div>
    </form>

    <div class="mt-3">
        <strong>Current Balance:</strong> ₹{{ number_format($wallet->balance, 2) }}
    </div>
</div>
@endsection
