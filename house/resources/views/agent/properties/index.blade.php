@extends('layout.admin-master')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Menga biriktirilgan e’lonlar</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($properties->count() == 0)
        <div class="alert alert-info">Hozircha sizga biriktirilgan e’lonlar yo‘q.</div>
    @endif

    <div class="row">
        @foreach($properties as $item)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">

                <!-- Rasm -->
                @if($item->images->first())
                    <img src="{{ asset('storage/' . $item->images->first()->image) }}" 
                         class="card-img-top" 
                         style="height: 200px; object-fit: cover;">
                @else
                    <img src="https://via.placeholder.com/400x200?text=No+Image" 
                         class="card-img-top">
                @endif

                <div class="card-body">
                    <h5 class="card-title">{{ $item->title }}</h5>

                    <p class="card-text mb-1">
                        <strong>Tuman:</strong> {{ $item->district->name ?? 'Noma’lum' }}
                    </p>

                    <p class="card-text mb-1">
                        <strong>Narx:</strong> {{ number_format($item->price) }} so‘m
                    </p>

                    <p class="card-text mb-2">
                        <strong>Status:</strong> 
                        <span class="badge 
                            @if($item->status == 'approved') bg-success 
                            @elseif($item->status == 'pending') bg-warning 
                            @elseif($item->status == 'sold') bg-secondary 
                            @endif
                        ">
                            {{ ucfirst($item->status) }}
                        </span>
                    </p>

                    <!-- Sotildi tugmasi -->
                    @if($item->status !== 'sold')
                        <form action="{{ route('agent.properties.sold', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-dark w-100">
                                Sotildi deb belgilash
                            </button>
                        </form>
                    @else
                        <button class="btn btn-secondary w-100" disabled>
                            Sotilgan
                        </button>
                    @endif

                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
