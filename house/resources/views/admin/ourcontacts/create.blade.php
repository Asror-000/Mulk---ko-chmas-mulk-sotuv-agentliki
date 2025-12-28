@extends('layout.admin-master')

@section('content')
<div class="container">
    <h2>Yangi Ishchi qoshish</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.ourcontacts.store') }}" method="POST"  enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Address nomi</label>
            <input type="text" name="address" class="form-control" value="{{ old('address') }}" required>
        </div>

        <div class="mb-3">
            <label>Tel nomer</label>
            <input type="number" name="phone" class="form-control" value="{{ old('phone') }}" required>
        </div>

        <div class="mb-3">
            <label>Instagram</label>
            <textarea name="insta" class="form-control" id="">{{ old('insta')}}</textarea>
        </div>

        <div class="mb-3">
            <label>Instagram manzil</label>
            <input type="text" class="form-control" name="href">
        </div>
        <button type="submit" class="btn btn-primary">Saqlash</button>
    </form>
</div>
@endsection
