@extends('Admin.Layouts.App')

@section('title', 'User Management')

@section('content')
<style>
   
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 25px;
}


.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}


.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  transition: 0.4s;
  border-radius: 25px;
}


.slider:before {
  position: absolute;
  content: "";
  height: 19px;
  width: 19px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: 0.4s;
  border-radius: 50%;
}


input:checked + .slider {
  background-color: #2196F3;
}

input:checked + .slider:before {
  transform: translateX(25px);
}
</style>
    <div class="card p-3">
        <div class="d-flex justify-content-between mb-3">
            <h5>Users</h5>
            <a href="{{ url('/Admin/Users/Create') }}" class="btn btn-primary">Add User</a>
        </div>
        <table id="users-table" class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr id="user-row-{{ $user->id }}">
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role }}</td>
                        <td>
                            <label class="switch">
                                <input type="checkbox" class="toggle-status-switch" data-id="{{ $user->id }}"
                                    {{ $user->is_active ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                        </td>


                        <td>
                            <a href="{{ url('/Admin/Users/Edit/' . $user->id) }}" class="btn btn-sm btn-warning"><i
                                    class="fas fa-edit"></i></a>
                            <button class="btn btn-sm btn-danger delete-user" data-id="{{ $user->id }}"><i
                                    class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('request/User.js') }}"></script>
@endsection
