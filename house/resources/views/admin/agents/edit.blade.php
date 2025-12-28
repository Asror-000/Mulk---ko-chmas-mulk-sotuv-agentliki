@extends('layout.admin-master')

@section('content')
<div class="container p-3">
    <h2>Agentni tahrirlash</h2>

    <form action="{{ route('admin.agents.update', $agent->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Ismi</label>
            <input type="text" name="name" class="form-control" value="{{ $agent->name }}" required>
        </div>

        <div class="mb-3">
            <label>Tuman</label>
            <input type="text" name="district" class="form-control" value="{{ $agent->district }}" required>
        </div>

        <div class="mb-3">
            <label>Telefon</label>
            <input type="text" name="phone" class="form-control" value="{{ $agent->phone }}">
        </div>

        <button type="submit" class="btn btn-success">Saqlash</button>
    </form>
</div>
@endsection
