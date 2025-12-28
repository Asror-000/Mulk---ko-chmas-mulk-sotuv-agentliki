@extends('layout.admin-master')

@section('content')
<div class="container">
    <h2>Tumanni tahrirlash</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.districts.update', $district->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Tuman nomi</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $district->name) }}" >
        </div>
        <button type="submit" class="btn btn-primary">Yangilash</button>
    </form>
</div>
@endsection
