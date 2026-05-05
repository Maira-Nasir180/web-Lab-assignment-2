@extends('users.layout')
@section('content')
<h3>Register New User</h3>

<form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
               value="{{ old('name') }}" placeholder="Enter full name" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
               value="{{ old('email') }}" placeholder="example@email.com" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>CNIC</label>
        <input type="text" name="cnic" id="cnic" class="form-control @error('cnic') is-invalid @enderror" 
               value="{{ old('cnic') }}" placeholder="xxxxx-xxxxxxx-x" maxlength="15" required>
        <small class="text-muted">Format: 12345-1234567-1</small>
        @error('cnic')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Telephone</label>
        <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror" 
               value="{{ old('telephone') }}" placeholder="03xx-xxxxxxx" maxlength="12" required>
        @error('telephone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Comments</label>
        <textarea name="comments" class="form-control @error('comments') is-invalid @enderror" 
                  placeholder="Enter comments here...">{{ old('comments') }}</textarea>
        @error('comments')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Profile Picture</label>
        <input type="file" name="profile_picture" class="form-control @error('profile_picture') is-invalid @enderror" accept="image/*">
        @error('profile_picture')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-primary">Register</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
</form>

<script>
// CNIC Auto Format: xxxxx-xxxxxxx-x
document.getElementById('cnic').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length > 5) value = value.slice(0,5) + '-' + value.slice(5);
    if (value.length > 13) value = value.slice(0,13) + '-' + value.slice(13);
    e.target.value = value;
});
</script>
@endsection