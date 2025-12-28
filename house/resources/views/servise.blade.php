@extends('layout.master')


@section('content') 
  <div
      class="hero page-inner overlay"
      style="background-image: url('{{asset('temp/images/hero_bg_1.jpg') }}')"
    >
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center mt-5">
            <h1 class="heading" data-aos="fade-up">Xizmatlar</h1>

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
                  Xizmatlar
                </li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

   <div class="section bg-light">
  <div class="container">
    <div class="row">
      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="box-feature mb-4">
          <span class="flaticon-house mb-4 d-block"></span>
          <h3 class="text-black mb-3 font-weight-bold">
            Sifatli Uy-joylar
          </h3>
          <p class="text-black-50">
            Qulay joylashuvga ega, zamonaviy va ishonchli uy-joylar siz uchun saralab olingan.
          </p>
         
        </div>
      </div>

      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="box-feature mb-4">
          <span class="flaticon-house-2 mb-4 d-block-3"></span>
          <h3 class="text-black mb-3 font-weight-bold">
            Eng Yaxshi Agentlar
          </h3>
          <p class="text-black-50">
            Tajribali va yuqori baholangan agentlar bilan tez va ishonchli xizmat.
          </p>
         
        </div>
      </div>

      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="500">
        <div class="box-feature mb-4">
          <span class="flaticon-building mb-4 d-block"></span>
          <h3 class="text-black mb-3 font-weight-bold">
            Sotuvdagi Mulklar
          </h3>
          <p class="text-black-50">
            Kvartira, hovli va tijorat obyektlarini qulay narxlarda toping.
          </p>
         
        </div>
      </div>

      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="600">
        <div class="box-feature mb-4">
          <span class="flaticon-house-3 mb-4 d-block-1"></span>
          <h3 class="text-black mb-3 font-weight-bold">
            Uy Sotib Olish
          </h3>
          <p class="text-black-50">
            Orzuingizdagi uyni toping va xavfsiz bitim orqali xarid qiling.
          </p>
         
        </div>
      </div>

      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="box-feature mb-4">
          <span class="flaticon-house-4 mb-4 d-block"></span>
          <h3 class="text-black mb-3 font-weight-bold">
            Ishonchli Uylar
          </h3>
          <p class="text-black-50">
            Hujjatlari to‘liq va tekshirilgan uy-joylar sizning xizmatingizda.
          </p>
         
        </div>
      </div>

      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="box-feature mb-4">
          <span class="flaticon-building mb-4 d-block-3"></span>
          <h3 class="text-black mb-3 font-weight-bold">
            Professional Agentlar
          </h3>
          <p class="text-black-50">
            Har bir mijozga individual yondashuv va maslahatlar.
          </p>
         
        </div>
      </div>

      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="500">
        <div class="box-feature mb-4">
          <span class="flaticon-house mb-4 d-block"></span>
          <h3 class="text-black mb-3 font-weight-bold">
            Sotuv Uchun Uylar
          </h3>
          <p class="text-black-50">
            Turli hududlardagi uylarni solishtirib, eng yaxshisini tanlang.
          </p>
         
        </div>
      </div>

      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="600">
        <div class="box-feature mb-4">
          <span class="flaticon-house-1 mb-4 d-block-1"></span>
          <h3 class="text-black mb-3 font-weight-bold">
            Tayyor Uylar
          </h3>
          <p class="text-black-50">
            Ko‘chib kirishga tayyor, qulay va zamonaviy uy-joylar.
          </p>
         
        </div>
      </div>
    </div>
  </div>
</div>


     <div class="section sec-testimonials">
      <div class="container">
        <div class="row mb-5 align-items-center">
          <div class="col-md-6">
            <h2 class="font-weight-bold heading text-primary mb-4 mb-md-0">
              Xaridor deydi
            </h2>
          </div>
          <div class="col-md-6 text-md-end">
            <div id="testimonial-nav">
              <span class="prev" data-controls="prev">Prev</span>

              <span class="next" data-controls="next">Next</span>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-4"></div>
        </div>
        <div class="testimonial-slider-wrap">
          <div class="testimonial-slider">
            @foreach($reviews as $review)
              <div class="item">
                <div class="testimonial">
                  <img
                    src="{{ asset('storage/' . ($review->user->image ?? 'default-avatar.png')) }}"
                    alt="Image"
                    class="img-fluid rounded-circle w-25 mb-4"
                  />
                  <h3 class="h5 text-primary mb-4">{{$review->user->name}}</h3>
                  <blockquote>
                    <p>
                      &ldquo;{{$review->description}}.&rdquo;
                    </p>
                  </blockquote>
                </div>
              </div>
            @endforeach
           
          </div>
        </div>
      </div>
    </div>
@endsection