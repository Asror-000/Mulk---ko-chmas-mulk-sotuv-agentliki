@extends('layout.master')


@section('content')

    <div
      class="hero page-inner overlay"
      style="background-image: url('{{asset('temp/images/hero_bg_1.jpg') }}')"
    >
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center mt-5">
            <h1 class="heading" data-aos="fade-up">Ko'chmas mulk sotish</h1>

            <nav
              aria-label="breadcrumb"
              data-aos="fade-up"
              data-aos-delay="200"
            >
              <ol class="breadcrumb text-center justify-content-center">
                <li class="breadcrumb-item"><a href="{{route('home.page')}}">Home</a></li>
                <li
                  class="breadcrumb-item active text-white-50"
                  aria-current="page"
                >
                  Ko'chmas mulk sotish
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
              <div class="address mt-2">
                <i class="icon-room"></i>
                <h4 class="mb-2">Joylashuvimiz:</h4>
                <p>
                  43 Raymouth Rd. Baltemoer,<br />
                  London 3910
                </p>
              </div>

              <div class="open-hours mt-4">
                <i class="icon-clock-o"></i>
                <h4 class="mb-2">Ish vaqtimiz:</h4>
                <p>
                  Sunday-Friday:<br />
                  11:00 AM - 2300 PM
                </p>
              </div>

              <div class="email mt-4">
                <i class="icon-envelope"></i>
                <h4 class="mb-2">Email:</h4>
                <p>info@Untree.co</p>
              </div>

              <div class="phone mt-4">
                <i class="icon-phone"></i>
                <h4 class="mb-2">Murojat uchun:</h4>
                <p>+1 1234 55488 55</p>
              </div>
            </div>
          </div>
         <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
<form action="{{ route('contact.store') }}" method="POST" enctype="multipart/form-data">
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
        <div class="col-6 mb-3">
            <input type="text" name="title" class="form-control" placeholder="E’lon sarlavhasi" value="{{ old('title') }}" required />
        </div>

        <div class="col-6 mb-3">
            <select name="district_id" class="form-control" required>
                <option value="">Rayon tanlang</option>
                @foreach($districts as $district)
                    <option value="{{ $district->id }}" {{ old('district_id') == $district->id ? 'selected' : '' }}>
                        {{ $district->name }}
                    </option>
                @endforeach
            </select>
        </div>


        <div class="col-12 mb-3">
            <input type="text" name="address" class="form-control" placeholder="Joylashuvni kiriting" value="{{ old('address') }}" required />
        </div>


        <div class="col-12 mb-3">
            <input type="number" name="price" class="form-control" placeholder="Narx: so‘m valutasida kiriting" value="{{ old('price') }}" required />
        </div>

        <div class="col-12 mb-3">
            <input type="text" name="phone" class="form-control" placeholder="Telefon raqam" value="{{ old('phone') }}" required />
        </div>

        <div class="col-12 mb-3">
            <textarea name="description" cols="30" rows="7" class="form-control" placeholder="Tavsif (ixtiyoriy)">{{ old('description') }}</textarea>
        </div>

        <!-- Rasmlar -->
        <div class="col-12 mb-3">
            <label>Rasmlar</label>
            <div id="images-container">
                <input type="file" name="images[]" class="form-control mb-2" accept="image/*" />
            </div>

            <button type="button" id="add-image-btn" class="btn btn-secondary btn-sm mt-2">+ Rasm qo‘shish</button>
        </div>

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