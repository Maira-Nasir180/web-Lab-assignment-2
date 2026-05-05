@extends('users.layout')
@section('content')
<h3>Edit User</h3>
<form method="POST" action="{{ route('users.update', $user->id) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
    </div>
    <div class="mb-3">
        <label>CNIC</label>
        <input type="text" name="cnic" class="form-control" value="{{ $user->cnic }}" required>
    </div>
    <div class="mb-3">
        <label>Telephone</label>
        <input type="text" name="telephone" class="form-control" value="{{ $user->telephone }}" required>
    </div>
    <div class="mb-3">
        <label>Comments</label>
        <textarea name="comments" class="form-control">{{ $user->comments }}</textarea>
    </div>
    <div class="mb-3">
        <label>Profile Picture</label><br>
        @if($user->profile_picture)
            <img src="{{ asset('uploads/'.$user->profile_picture) }}" width="60" class="mb-2 rounded">
        @endif
        <input type="file" name="profile_picture" class="form-control" accept="image/*">
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection