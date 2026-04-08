@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">👤 Update Profile</h2>

    @if (session('success'))
    <div class="alert alert-success text-center">
        {{ session('success') }}
    </div>
@endif


    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input id="name" type="text" class="form-control" name="name" value="{{ old('name', auth()->user()->name) }}" required autofocus>
            @error('name') <div class="text-danger mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" class="form-control" name="email" value="{{ old('email', auth()->user()->email) }}" required>
            @error('email') <div class="text-danger mt-1">{{ $message }}</div> @enderror
        </div>


        <hr>

<h5 class="mt-4">Change Password</h5>
<p class="text-muted">Leave blank if you don’t want to change password.</p>

<div class="mb-3">
    <label class="form-label">Current Password</label>
    <input type="password" name="current_password" class="form-control">
    @error('current_password')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">New Password</label>
    <input type="password" name="new_password" class="form-control">
    @error('new_password')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Confirm New Password</label>
    <input type="password" name="new_password_confirmation" class="form-control">
</div>


        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>

    <hr class="my-5">

    <!-- Optional: Delete account -->
    <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure you want to delete your account?');">
        @csrf
        @method('delete')
        <button type="submit" class="btn btn-danger">Delete Account</button>
    </form>
</div>
@endsection
