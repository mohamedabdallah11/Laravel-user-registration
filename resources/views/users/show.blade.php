@extends('layouts.app')

@section('content')
    <h2>User Details</h2>

    <div class="card mt-3">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3">
                    @if($user->profile_picture)
                        <img src="{{ asset('storage/' . $user->profile_picture) }}" 
                             alt="Profile Picture" 
                             class="img-fluid rounded-circle border"
                             width="150" height="150">
                    @else
                        <img src="https://via.placeholder.com/150" 
                             alt="No Profile" 
                             class="img-fluid rounded-circle border">
                    @endif
                </div>
                <div class="col-md-9">
                    <h4>{{ $user->first_name }} {{ $user->last_name }}</h4>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>
                    <p><strong>Registered At:</strong> {{ $user->created_at->format('Y-m-d H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                Delete
            </button>
        </form>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
@endsection
