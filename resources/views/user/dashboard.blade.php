@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h3>Your Subscription Requests</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Package</th>
            <th>Final Price (€)</th>
            <th>Status</th>
            <th>Verification Code</th>
            <th>Start</th>
            <th>End</th>
        </tr>
    </thead>
    <tbody>
        @foreach($requests as $req)
        <tr>
            <td>{{ $req->id }}</td>
            <td>{{ $req->package->name }}</td>
            <td>{{ $req->final_price ?? '-' }}</td>
            <td>
                @if($req->status == 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @elseif($req->status == 'approved')
                    <span class="badge bg-info text-dark">Approved</span>
                @elseif($req->status == 'paid')
                    <span class="badge bg-success">Active</span>
                @elseif($req->status == 'expired')
                    <span class="badge bg-danger">Expired</span>
                @endif
            </td>
            <td>{{ $req->verification_code ?? '-' }}</td>
            <td>{{ $req->start_date ? \Carbon\Carbon::parse($req->start_date)->format('d M Y') : '-' }}</td>
            <td>{{ $req->end_date ? \Carbon\Carbon::parse($req->end_date)->format('d M Y') : '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="text-center mt-3">
    <a href="{{ route('payment.code') }}" class="btn btn-success">Proceed to Payment</a>
</div>
@endsection
