@extends('layout.master') {{-- yoki sen ishlatayotgan layout --}}

@section('content')

<div class="section">
  <div class="container">

    <div class="row mb-5 align-items-center">
      <div class="col-lg-6">
        <h2 class="font-weight-bold text-primary heading">
          Search results
          @if($query)
            <small class="text-muted">"{{ $query }}"</small>
          @endif
        </h2>
      </div>
    </div>

    <div class="row">
      <div class="col-12">
        <div class="property-slider-wrap">
          <div class="property-slider">

            @forelse($properties as $property)
              <div class="property-item">

                {{-- RASM --}}
                @if($property->images->count())
                  <a href="{{ route('houseDetail.page', $property->id) }}" class="img">
                    <img 
                      src="{{ asset('storage/'.$property->images->first()->image) }}" 
                      class="img-fluid"
                      alt="{{ $property->title }}"
                    />
                  </a>
                @else
                  <a href="#" class="img">
                    <img src="{{ asset('images/no-image.png') }}" class="img-fluid" />
                  </a>
                @endif

                <div class="property-content">

                  {{-- PRICE --}}
                  <div class="price mb-2">
                    <span>{{ $property->price ?? 'Kelishiladi' }}</span>
                  </div>

                  {{-- ADDRESS --}}
                  <span class="d-block mb-2 text-black-50">
                    {{ $property->address }}
                  </span>

                  {{-- BUTTON --}}
                  <a href="{{ route('houseDetail.page', $property->id) }}"
                     class="btn btn-primary py-2 px-3">
                    See details
                  </a>

                </div>
              </div>
            @empty
              <p class="text-center">Qidiruv bo‘yicha hech narsa topilmadi</p>
            @endforelse

          </div>
        </div>
      </div>
    </div>

    {{-- PAGINATION --}}
    <div class="row mt-4">
      <div class="col-12 d-flex justify-content-center">
        {{ $properties->withQueryString()->links() }}
      </div>
    </div>

  </div>
</div>

@endsection
