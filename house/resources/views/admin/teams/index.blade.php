@extends('layout.admin-master')

@section('content')
<div class="container">
    <h2>ishchilar ro‘yxati</h2>
    <a href="{{ route('admin.teams.create') }}" class="btn btn-primary mb-3">+ ishchi qo‘shish</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nomi</th>
                <th>Nima ish qilishi</th>
                <th>Malumotlar</th>
                <th>Rasmi</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teams as $team)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $team->name }}</td>
                <td>{{ $team->title }}</td>
                <td>{{ $team->description }}</td>
                <td>
                    <img src="{{asset('storage/'.$team->image)}}"width="50" alt="">
                </td>
                <td>
                    <a href="{{ route('admin.teams.edit', $team->id) }}" class="btn btn-sm btn-warning">Tahrirlash</a>

                    <form action="{{ route('admin.teams.destroy', $team->id) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">O‘chirish</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
