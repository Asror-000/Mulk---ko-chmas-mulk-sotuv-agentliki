@extends('layout.admin-master')

@section('content')
<div class="max-w-6xl mx-auto mt-10">
    <h1 class="text-2xl font-bold mb-5">Listings</h1>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Title</th>
                <th class="border px-4 py-2">Location</th>
                <th class="border px-4 py-2">Status</th>
                <th class="border px-4 py-2">User</th>
                <th class="border px-4 py-2">Agent</th>
                <th class="border px-4 py-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($listings as $listing)
            <tr class="hover:bg-gray-50">
                <td class="border px-4 py-2">{{ $listing->id }}</td>
                <td class="border px-4 py-2">{{ $listing->title }}</td>
                <td class="border px-4 py-2">{{ $listing->location }}</td>
                <td class="border px-4 py-2">{{ $listing->status }}</td>
                <td class="border px-4 py-2">{{ $listing->user->name ?? '-' }}</td>
                <td class="border px-4 py-2">{{ $listing->agent->name ?? '-' }}</td>
                <td class="border px-4 py-2">
                    <a href="{{ route('admin.listings.edit',$listing->id) }}" class="bg-yellow-500 px-2 py-1 text-white rounded mr-2">Edit</a>
                    <form method="POST" action="{{ route('admin.listings.destroy',$listing->id) }}" style="display:inline" onsubmit="return confirm('Ishonching komilmi?')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 px-2 py-1 text-white rounded">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
