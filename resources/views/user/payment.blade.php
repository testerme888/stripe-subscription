@extends('layouts.app')
@section('title', 'Make Payment')
@section('content')
<div class="col-md-8 offset-md-2">
    <div class="card shadow-sm">
        <div class="card-body text-center">
            <h3>Confirm Payment</h3>
            <p><strong>Package:</strong> {{ $req->package->name }}</p>
            <p><strong>Amount:</strong> €{{ $req->final_price }}</p>
            <p><strong>Verification Code:</strong> {{ $req->verification_code }}</p>

            <a href="{{ route('payment.pay', $req->id) }}" class="btn btn-success mt-3">
                Pay Now with Stripe
            </a>
        </div>
    </div>
</div>
@endsection
