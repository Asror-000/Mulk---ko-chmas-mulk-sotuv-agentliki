@extends('layout.admin-master')

@section('content')
<div class="container">
    <h2>Tumanlar ro‘yxati</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ism</th>
                <th>Otziv</th>
                <th>Rasmi</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reviews as $review)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $review->user->name }}</td>
                <td>{{ $review->description }}</td>
                <td>
<img src="{{ asset('storage/' . ($review->user->image ?? 'default-avatar.png')) }}" width="60">

                </td>

                <td>
                    <form action="{{route('admin.reviews.destroy',$review->id)}}" method="POST" style="display:inline-block">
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
