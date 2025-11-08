@extends('layouts.app')
@section('title', 'Enter Payment Code')
@section('content')
<div class="col-md-6 offset-md-3">
    <h4 class="mb-3">Enter Verification Code</h4>
    <form action="{{ route('payment.verify') }}" method="POST">
        @csrf
        <div class="mb-3">
            <input type="text" name="code" class="form-control" placeholder="Enter verification code" required>
        </div>
        <button type="submit" class="btn btn-primary">Verify Code</button>
    </form>
</div>
@endsection
