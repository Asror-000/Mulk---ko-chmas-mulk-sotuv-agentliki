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

    <form action="{{ route('admin.ourcontacts.update', $ourcontact->id) }}" method="POST"  enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control" value="{{ old('address', $ourcontact->address) }}" required>
        </div>

        <div class="mb-3">
            <label>Tel nomer</label>
            <input type="number" name="phone" class="form-control" value="{{ old('phone', $ourcontact->phone) }}" required>
        </div>

        <div class="mb-3">
            <label>Instagram</label>
            <textarea name="insta" class="form-control" id="">{{ old('insta', $ourcontact->insta)}}</textarea>
        </div>

        <div class="mb-3">
            <label>Instagram manzil</label>
            <input type="text" name="href" class="form-control" value="{{ old('href', $ourcontact->href) }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Saqlash</button>
    </form>
</div>
@endsection
