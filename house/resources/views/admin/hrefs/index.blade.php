@extends('layout.admin-master')

@section('content')
<div class="container">
    <h2>Ishtimoiy tarmoqlar manzilini ro'yxati</h2>
    <a href="{{ route('admin.hrefs.create') }}" class="btn btn-primary mb-3">+ Ishtimoiy tarmoqlar manzilini qo'shish</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Mnzili</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hrefs as $href)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $href->name }}</td>
                <td>
                    <a href="{{ route('admin.hrefs.edit', $href->id) }}" class="btn btn-sm btn-warning">Tahrirlash</a>

                    <form action="{{ route('admin.hrefs.destroy', $href->id) }}" method="POST" style="display:inline-block">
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
