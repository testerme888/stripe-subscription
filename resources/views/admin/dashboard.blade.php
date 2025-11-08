@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <h1>Admin Dashboard - All Subscription Requests</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Package</th>
                <th>Amount (€)</th>
                <th>Status</th>
                <th>Verification Code</th>
                <th>Requested At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $request)
                <tr>
                    <td>{{ $request->id }}</td>
                    <td>{{ $request->user->name }} ({{ $request->user->email }})</td>
                    <td>{{ $request->package->name }}</td>
                    <td>{{ $request->final_price }}</td>
                    <td>{{ ucfirst($request->status) }}</td>
                    <td>{{ $request->verification_code ?? '-' }}</td>
                    <td>{{ $request->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No requests found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
