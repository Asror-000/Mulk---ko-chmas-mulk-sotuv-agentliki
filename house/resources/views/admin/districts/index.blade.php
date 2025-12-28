@extends('layout.admin-master')

@section('content')
<div class="container">
    <h2>Tumanlar ro‘yxati</h2>
    <a href="{{ route('admin.districts.create') }}" class="btn btn-primary mb-3">+ Tuman qo‘shish</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nomi</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($districts as $district)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $district->name }}</td>
                <td>
                    <a href="{{ route('admin.districts.edit', $district->id) }}" class="btn btn-sm btn-warning">Tahrirlash</a>

                    <form action="{{ route('admin.districts.destroy', $district->id) }}" method="POST" style="display:inline-block">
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
