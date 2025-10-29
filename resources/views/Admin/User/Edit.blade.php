@extends('Admin.Layouts.App')

@section('title', 'Edit User')

@section('content')
    <div class="card p-3">
        <h5>Edit User</h5>
        <form id="User-Edit-Form" method="POST">
            @csrf
            <input type="hidden" name="id" id="user_id" value="{{ $user->id }}">

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}">
                <span class="text-danger" id="name_error"></span>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}">
                <span class="text-danger" id="email_error"></span>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password (leave empty to keep current)</label>
                <input type="password" class="form-control" id="password" name="password">
                <span class="text-danger" id="password_error"></span>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select name="role" id="role" class="form-control">
                    <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update User</button>
            <a href="{{ url('/Admin/Users') }}" class="btn btn-secondary">Back</a>
        </form>

    </div>
@endsection

@section('scripts')
    <script src="{{ asset('request/User.js') }}"></script>
@endsection
