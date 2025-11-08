@extends('layouts.app')
@section('title', 'User Register')
@section('content')
<div class="col-md-6 offset-md-3">
    <h3 class="mb-4">Register as User</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <input type="hidden" name="role" value="user">
        <button type="submit" class="btn btn-primary">Register</button>
    </form>
</div>
@endsection
