@extends('layout.admin-master')

@section('content')
<div class="container">
    <h1 class="text-2xl font-bold mb-5">Users</h1>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Name</th>
                <th class="border px-4 py-2">Email</th>
                <th class="border px-4 py-2">Role</th>
                <th class="border px-4 py-2">Action</th>
            </tr>
        </thead>
     <tbody>
    @foreach($users as $user)
    <tr class="hover:bg-gray-50">
        <td class="border px-4 py-2">{{ $loop->iteration }}</td>
        <td class="border px-4 py-2">{{ $user->name }}</td>
        <td class="border px-4 py-2">{{ $user->email }}</td>
        <td class="border px-4 py-2">{{ $user->role }}</td>
        <td class="border px-4 py-2">
            <a href="{{ route('admin.users.edit', $user->id) }}" 
               class="inline-block btn btn-primary px-3 py-1 rounded mr-2">
                Edit
            </a>
            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="inline-block" onsubmit="return confirm('Ishonching komilmi?')">
                @csrf
                @method('DELETE')
                <button type="submit" class=" btn btn-danger px-3 py-1 rounded">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</tbody>

    </table>
</div>
@endsection
