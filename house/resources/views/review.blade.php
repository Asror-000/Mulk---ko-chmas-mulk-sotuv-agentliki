@extends('layout.master')


@section('content')

    <div
      class="hero page-inner overlay"
      style="background-image: url('{{asset('temp/images/hero_bg_1.jpg') }}')"
    >
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center mt-5">
            <h1 class="heading" data-aos="fade-up">Murojat</h1>

            <nav
              aria-label="breadcrumb"
              data-aos="fade-up"
              data-aos-delay="200"
            >
              <ol class="breadcrumb text-center justify-content-center">
                <li class="breadcrumb-item"><a href="{{route('home.page')}}">Bosh sahifa</a></li>
                <li
                  class="breadcrumb-item active text-white-50"
                  aria-current="page"
                >
                  Murojat
                </li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <div class="section">
      <div class="container">
        <div class="row">
          <div
            class="col-lg-4 mb-5 mb-lg-0"
            data-aos="fade-up"
            data-aos-delay="100"
          >
            <div class="contact-info">
            @foreach($ourcontacts as $ourcontact)

              <div class="address mt-2">
                <i class="icon-room"></i>
                <h4 class="mb-2">Manzil:</h4>
                <p>{{$ourcontact->address}}</p>
              </div>

              <div class="open-hours mt-4">
                <i class="icon-clock-o"></i>
                <h4 class="mb-2">Ishlash vaqtimiz:</h4>
                <p>
                  Dush-Jum:<br />
                  11:00 - 2300 
                </p>
              </div>


              <div class="phone mt-4">
                <i class="icon-phone"></i>
                <h4 class="mb-2">Tel:</h4>
                <p>+998 {{$ourcontact->phone}}</p>
              </div>

            @endforeach
            </div>
          </div>
         <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
<form action="{{ route('review.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">


        <div class="col-12 mb-3">
            <textarea name="description" cols="30" rows="7" class="form-control" placeholder="Tavsif (ixtiyoriy)">{{ old('description') }}</textarea>
        </div>

        <!-- Rasmlar -->

        <div class="col-12">
            <input type="submit" value="Send Message" class="btn btn-primary" />
        </div>
    </div>
</form>

<script>
    document.getElementById('add-image-btn').addEventListener('click', function() {
        let container = document.getElementById('images-container');
        let input = document.createElement('input');
        input.type = 'file';
        input.name = 'images[]';
        input.className = 'form-control mb-2';
        input.accept = 'image/*';
        container.appendChild(input);
    });
</script>






</div>

        </div>
      </div>
    </div>

@endsection