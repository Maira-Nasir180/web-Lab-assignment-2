@extends('users.layout')
@section('content')
<h3>All Users</h3>

<form method="GET" action="{{ route('users.index') }}" class="d-flex mb-3">
    <input type="text" name="search" class="form-control me-2" placeholder="Search by email..." value="{{ $search ?? '' }}">
    <button class="btn btn-primary">Search</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary ms-2">Reset</a>
</form>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>#</th><th>Photo</th><th>Name</th><th>Email</th>
            <th>CNIC</th><th>Telephone</th><th>Comments</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($users as $user)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                @if($user->profile_picture)
                    <img src="{{ asset('uploads/'.$user->profile_picture) }}" width="50" height="50" class="rounded-circle">
                @else
                    <span class="text-muted">No photo</span>
                @endif
            </td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->cnic }}</td>
            <td>{{ $user->telephone }}</td>
            <td>{{ $user->comments }}</td>
            <td>
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <button class="btn btn-danger btn-sm" onclick="confirmDelete({{ $user->id }})">Delete</button>
                <form id="delete-{{ $user->id }}" action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:none">
                    @csrf @method('DELETE')
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center">No users found.</td></tr>
    @endforelse
    </tbody>
</table>

<script>
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this user?')) {
        document.getElementById('delete-' + id).submit();
    }
}
</script>
@endsection