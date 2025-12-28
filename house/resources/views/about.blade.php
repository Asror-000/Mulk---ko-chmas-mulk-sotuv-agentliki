@extends('layout.master')


@section('content')

    <div
      class="hero page-inner overlay"
      style="background-image: url('{{asset('temp/images/hero_bg_3.jpg') }}')"
    >
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center mt-5">
            <h1 class="heading" data-aos="fade-up">Haqida</h1>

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
                  Haqida
                </li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

  

<div class="section">
  <div class="container">
    <div class="row justify-content-between mb-5">
      <div class="col-lg-7 mb-5 mb-lg-0 order-lg-2">
        <div class="img-about dots">
          <img src="{{ asset('temp/images/hero_bg_3.jpg') }}" alt="Rasm" class="img-fluid" />
        </div>
      </div>

      <div class="col-lg-4">
        <div class="d-flex feature-h">
          <span class="wrap-icon me-3">
            <span class="icon-home2"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Sifatli Uy-joylar</h3>
            <p class="text-black-50">
              Qulay joylashuvga ega, zamonaviy va ishonchli uy-joylar bazasi.
            </p>
          </div>
        </div>

        <div class="d-flex feature-h">
          <span class="wrap-icon me-3">
            <span class="icon-person"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Yuqori Baholangan Agentlar</h3>
            <p class="text-black-50">
              Tajribali agentlar bilan tez va oson uy topish imkoniyati.
            </p>
          </div>
        </div>

        <div class="d-flex feature-h">
          <span class="wrap-icon me-3">
            <span class="icon-security"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Oson va Xavfsiz</h3>
            <p class="text-black-50">
              Hujjatlari tekshirilgan uylar va xavfsiz bitimlar kafolati.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="section pt-0">
  <div class="container">
    <div class="row justify-content-between mb-5">
      <div class="col-lg-7 mb-5 mb-lg-0">
        <div class="img-about dots">
          <img src="{{ asset('temp/images/hero_bg_2.jpg') }}" alt="Rasm" class="img-fluid" />
        </div>
      </div>

      <div class="col-lg-4">
        <div class="d-flex feature-h">
          <span class="wrap-icon me-3">
            <span class="icon-home2"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Eng Yaxshi Variantlar</h3>
            <p class="text-black-50">
              Turli hududlar va narxlardagi uy-joylarni solishtirib tanlang.
            </p>
          </div>
        </div>

        <div class="d-flex feature-h">
          <span class="wrap-icon me-3">
            <span class="icon-person"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Professional Mutaxassislar</h3>
            <p class="text-black-50">
              Har bir mijozga individual yondashuv va to‘liq maslahat.
            </p>
          </div>
        </div>

        <div class="d-flex feature-h">
          <span class="wrap-icon me-3">
            <span class="icon-security"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Ishonchli Xizmat</h3>
            <p class="text-black-50">
              Tezkor xizmat, shaffof jarayon va huquqiy xavfsizlik.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

    <div class="section">
      <div class="container">
        <div class="row">
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
            <img src="{{asset('temp/images/img_1.jpg') }}" alt="Image" class="img-fluid" />
          </div>
          <div class="col-md-4 mt-lg-5" data-aos="fade-up" data-aos-delay="100">
            <img src="{{asset('temp/images/img_3.jpg') }}" alt="Image" class="img-fluid" />
          </div>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <img src="{{asset('temp/images/img_2.jpg') }}" alt="Image" class="img-fluid" />
          </div>
        </div>
        <div class="row section-counter mt-5">
          <div
            class="col-6 col-sm-6 col-md-6 col-lg-3"
            data-aos="fade-up"
            data-aos-delay="300"
          >
            <div class="counter-wrap mb-5 mb-lg-0">
              <span class="number"
                ><span class="countup text-primary">{{$propertyCount}}</span></span
              >
              <span class="caption text-black-50"># of Buy Properties</span>
            </div>
          </div>
          <div
            class="col-6 col-sm-6 col-md-6 col-lg-3"
            data-aos="fade-up"
            data-aos-delay="400"
          >
            <div class="counter-wrap mb-5 mb-lg-0">
              <span class="number"
                ><span class="countup text-primary">{{$propertySoldCount}}</span></span
              >
              <span class="caption text-black-50"># of Sell Properties</span>
            </div>
          </div>
          <div
            class="col-6 col-sm-6 col-md-6 col-lg-3"
            data-aos="fade-up"
            data-aos-delay="500"
          >
            <div class="counter-wrap mb-5 mb-lg-0">
              <span class="number"
                ><span class="countup text-primary">{{$propertyAllCount}}</span></span
              >
              <span class="caption text-black-50"># of All Properties</span>
            </div>
          </div>
          <div
            class="col-6 col-sm-6 col-md-6 col-lg-3"
            data-aos="fade-up"
            data-aos-delay="600"
          >
            <div class="counter-wrap mb-5 mb-lg-0">
              <span class="number"
                ><span class="countup text-primary">{{$agentCount}}</span></span
              >
              <span class="caption text-black-50"># of Agents</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="section sec-testimonials bg-light">
      <div class="container">
        <div class="row mb-5 align-items-center">
          <div class="col-md-6">
            <h2 class="font-weight-bold heading text-primary mb-4 mb-md-0">
              Bizning jamoa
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
            @foreach($teams as $team)
              <div class="item">
                <div class="testimonial">
                  <img
                    src="{{asset('storage/'.$team->image) }}"
                    alt="Image"
                    class="img-fluid rounded-circle w-25 mb-4"
                  />
                  <h3 class="h5 text-primary">{{$team->name}}</h3>
                  <p class="text-black-50">{{$team->title}}</p>

                  <p>
                   {{$team->description}}.
                  </p>

               
                </div>
              </div> 
            @endforeach   
          </div>
        </div>
      </div>
    </div>
@endsection