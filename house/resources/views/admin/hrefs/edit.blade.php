@extends('layout.admin-master')

@section('content')
<div class="container">
    <h2>Ishchi tahrirlash</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.hrefs.update', $href->id) }}" method="POST"  enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Manzil nomi</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $href->name) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Saqlash</button>
    </form>
</div>
@endsection
