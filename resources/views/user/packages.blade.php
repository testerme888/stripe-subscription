@extends('layouts.app')
@section('title', 'Select Package')
@section('content')
<h3 class="mb-4">Choose Your Subscription Package</h3>

<div class="row">
@foreach($packages as $package)
    <div class="col-md-4">
        <div class="card shadow-sm mb-3">
            <div class="card-body text-center">
                <h4>{{ $package->name }}</h4>
                <h3>€{{ $package->price }}</h3>
                <a href="{{ route('user.package.request', $package->id) }}" class="btn btn-primary mt-2">Request Subscription</a>
            </div>
        </div>
    </div>
@endforeach
</div>
@endsection
