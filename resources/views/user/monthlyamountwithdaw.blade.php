@extends('user.layout.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Withdraw History</h2>

    @if($withdrawals->count() > 0)
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Requested At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($withdrawals as $key => $withdraw)
                    <tr>
                        <td>{{ $withdrawals->firstItem() + $key }}</td>
                        <td>₹{{ number_format($withdraw->amount, 2) }}</td>
                        <td>{{ ucfirst($withdraw->method) }}</td>
                        <td>
                            @if($withdraw->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($withdraw->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($withdraw->status == 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>
                        <td>{{ $withdraw->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $withdrawals->links() }}
    @else
        <div class="alert alert-info">
            No withdrawal history found.
        </div>
    @endif
</div>
@endsection
