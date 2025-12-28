@extends('layout.admin-master')

@section('content')
<div class="container p-3">
    <h2>Yangi agent qo‘shish</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.agents.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Agent ismi" required>
        </div>
       <div class="mb-3">
            <select name="district_id" class="form-control" required>
                <option value="">Rayon tanlang</option>
                @foreach($districts as $district)
                    <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>
                        {{ $district->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <input type="text" name="phone" class="form-control" placeholder="Telefon (ixtiyoriy)">
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Saqlash</button>
        </div>
    </form>
</div>
@endsection
