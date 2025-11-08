@extends('admin.layouts.app')

@section('title', 'All request')

@section('content')
<div class="container">
    <h1>Pending Subscription Requests</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Package</th>
                <th>Requested Amount (€)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $request)
            

                <tr>
                    <td>{{ $request->id }}</td>
                    <td>{{ $request->user->name }} ({{ $request->user->email }})</td>
                    <td>{{ $request->package->name }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.approve', $request->id) }}">
                            @csrf
                            <input type="number" name="amount" value="{{ $request->amount }}" step="0.01" class="form-control" required>
                    </td>
                    <td>
                            <button type="submit" class="btn btn-success">Approve</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No pending requests.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
