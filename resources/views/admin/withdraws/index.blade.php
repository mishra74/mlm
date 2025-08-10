@extends('admin.layout.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Withdraw Requests</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
                <th>Requested At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($withdraws as $key => $withdraw)
                <tr>
                    <td>{{ $withdraws->firstItem() + $key }}</td>
                    <td>{{ $withdraw->user->name ?? 'N/A' }}<br><small>{{ $withdraw->user->email ?? '' }}</small></td>
                    <td>₹{{ number_format($withdraw->amount, 2) }}</td>
                    <td>{{ ucfirst($withdraw->method) }}</td>
                    <td>
                        @if($withdraw->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($withdraw->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-danger">Rejected</span>
                        @endif
                    </td>
                    <td>{{ $withdraw->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        @if($withdraw->status == 'pending')
                            <form action="{{ route('admin.withdraw.approve', $withdraw->id) }}" method="POST" style="display:inline-block">
                                @csrf
                                <button class="btn btn-success btn-sm" onclick="return confirm('Approve this withdraw?')">Approve</button>
                            </form>
                            <form action="{{ route('admin.withdraw.reject', $withdraw->id) }}" method="POST" style="display:inline-block">
                                @csrf
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Reject this withdraw?')">Reject</button>
                            </form>
                        @else
                            <span class="text-muted">No actions</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No withdraw requests found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $withdraws->links() }}
</div>
@endsection
