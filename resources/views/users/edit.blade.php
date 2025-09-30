@extends('layouts.app')

@section('content')
    <h2>Edit User</h2>
    <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data" class="mt-3">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="first_name" class="form-label">First Name *</label>
                <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $user->first_name) }}">
                @error('first_name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="last_name" class="form-label">Last Name *</label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $user->last_name) }}">
                @error('last_name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email *</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="password" class="form-label">New Password (Leave it to keep the current password)</label>
                <input type="password" name="password" class="form-control">
                @error('password') <div class="text-danger">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="password_confirmation" class="form-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Phone (Optional)</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
        </div>

        <div class="mb-3">
            <label for="profile_picture" class="form-label">Profile Picture (Optional)</label><br>
            @if($user->profile_picture)
                <img src="{{ asset('storage/' . $user->profile_picture) }}" width="70" height="70" class="rounded mb-2">
            @endif
            <input type="file" name="profile_picture" class="form-control">
            @error('profile_picture') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
