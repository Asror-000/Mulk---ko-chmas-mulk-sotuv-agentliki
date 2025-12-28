@extends('layout.admin-master')

@section('content')
<div class="container p-3">
    <h2>Barcha e'lonlar</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Sarlavha</th>
                <th>Tuman</th>
                <th>Joylashuv</th>
                <th>Narx</th>
                <th>Agent</th>
                <th>Status</th>
                <th>Rasmlar</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($properties as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->title }}</td>
                <td>{{ $item->district?->name ?? '-' }}</td>
                <td>{{ $item->address}}</td>
                <td>{{ number_format($item->price) }} so'm</td>

                {{-- Agent nomi --}}
                <td>
                    @if($item->agent)
                        {{ $item->agent->name }}
                    @else
                        -
                    @endif
                </td>

                {{-- Status --}}
                <td>
                    @switch($item->status)
                        @case('pending')
                            <span class="badge bg-warning text-dark">Kutilmoqda</span>
                            @break
                        @case('approved')
                            <span class="badge bg-success">Tasdiqlangan</span>
                            @break
                        @case('assigned')
                            <span class="badge bg-info text-dark">Biriktirilgan</span>
                            @break
                        @case('sold')
                            <span class="badge bg-secondary">Sotilgan</span>
                            @break
                        @default
                            <span class="badge bg-dark">Noma’lum</span>
                    @endswitch
                </td>
            @foreach($item->images as $img)
                <td>
                    <img src="{{ asset('storage/'.$img->image) }}" alt="rasm" width="80">
                </td>
            @endforeach    

                <td>
                    <a href="{{ route('admin.properties.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <form action="{{ route('admin.properties.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Rostan o‘chirmoqchimisiz?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit">
                            <i class="fa fa-trash"></i> O‘chirish
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
