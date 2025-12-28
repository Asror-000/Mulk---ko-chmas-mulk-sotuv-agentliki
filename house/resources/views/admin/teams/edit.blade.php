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

    <form action="{{ route('admin.teams.update', $team->id) }}" method="POST"  enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Tuman nomi</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $team->name) }}" required>
        </div>

        <div class="mb-3">
            <label>Nima ish qilishi</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $team->title) }}" required>
        </div>

        <div class="mb-3">
            <label>Malumotlar</label>
            <textarea name="description" class="form-control" id="">{{ old('description', $team->description)}}</textarea>
        </div>

        <div class="mb-3">
            <label>Rasm</label>
        <input type="file" class="form-control" name="image" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Saqlash</button>
    </form>
</div>
@endsection
