@extends('layout.admin-master')

@section('content')
<div class="container">
    <h2>Mizning manzilimiz</h2>
    <a href="{{ route('admin.ourcontacts.create') }}" class="btn btn-primary mb-3">+ manzil qo'shish</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Address</th>
                <th>Telefon nomer</th>
                <th>Instagram nomi</th>
                <th>Instagram manzil</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ourcontacts as $ourcontact)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $ourcontact->address }}</td>
                <td>{{ $ourcontact->phone }}</td>
                <td>{{ $ourcontact->insta }}</td>
                <td>{{ $ourcontact->href }}</td>
                <td>
                    <a href="{{ route('admin.ourcontacts.edit', $ourcontact->id) }}" class="btn btn-sm btn-warning">Tahrirlash</a>

                    <form action="{{ route('admin.ourcontacts.destroy', $ourcontact->id) }}" method="POST" style="display:inline-block">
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
