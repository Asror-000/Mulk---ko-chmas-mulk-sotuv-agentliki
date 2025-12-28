@extends('layout.admin-master')

@section('content')
<div class="container">
    <h2 class="text-xl font-bold mb-4">Userni tahrirlash</h2>

    <form method="POST" action="{{ route('admin.users.update',$user) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Ism</label>
            <input name="name"
                   value="{{ old('name',$user->name) }}"
                   class="form-control">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Email</label>
            <input name="email"
                   value="{{ old('email',$user->email) }}"
                   class="form-control">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Role</label>
<select name="role" class="form-control">
    <option value="user" @selected($user->role=='user')>User</option>
    <option value="agent" @selected($user->role=='agent')>Agent</option>
    <option value="admin" @selected($user->role=='admin')>Admin</option>
</select>

        </div>

        <div class="flex gap-3">
            <button class="px-4 py-2 bg-blue-600 text-white rounded btn btn-primary">
                Saqlash
            </button>

            <a href="{{ route('admin.users.index') }}"
               class="btn btn-success">
                Orqaga
            </a>
        </div>
    </form>
</div>
@endsection
