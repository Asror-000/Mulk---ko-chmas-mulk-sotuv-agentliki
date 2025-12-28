<!-- /*
* Template Name: Property
* Template Author: Untree.co
* Template URI: https://untree.co/
* License: https://creativecommons.org/licenses/by/3.0/
*/ -->
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="author" content="Untree.co" />
    <link rel="shortcut icon" href="{{asset('temp/favicon.png') }}" />

    <meta name="description" content="" />
    <meta name="keywords" content="bootstrap, bootstrap5" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="{{asset('temp/fonts/icomoon/style.css') }}" />
    <link rel="stylesheet" href="{{asset('temp/fonts/flaticon/font/flaticon.css') }}" />

    <link rel="stylesheet" href="{{asset('temp/css/tiny-slider.css') }}" />
    <link rel="stylesheet" href="{{asset('temp/css/aos.css') }}" />
    <link rel="stylesheet" href="{{asset('temp/css/style.css') }}" />

    <title>
      Mulk &mdash; kochmas mulk sotuv agentliki
    </title>
  </head>
  <body>
    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close">
          <span class="icofont-close js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>

  <nav class="site-nav">
      <div class="container">
        <div class="menu-bg-wrap">
          <div class="site-navigation">
            <a href="{{ route('home.page') }}" class="logo m-0 float-start">Mulk</a>

            <ul
              class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end"
            >
              <li class="{{ request()->routeIs('home.page') ? 'active' : '' }}">
                <a href="{{ route('home.page') }}">Bosh sahifa</a>
              </li>
              <li class="{{ request()->routeIs('servise.page') ? 'active' : '' }}">
                <a href="{{ route('servise.page') }}">Xizmatlar</a>
              </li>
              <li class="{{ request()->routeIs('about.page') ? 'active' : '' }}">
                <a href="{{ route('about.page') }}">Haqida</a>
              </li>
              <li class="{{ request()->routeIs('contact.page') ? 'active' : '' }}">
                <a href="{{ route('contact.page') }}">Ko'chmas mulk sotish</a>
              </li>
              <li class="{{ request()->routeIs('review.page') ? 'active' : '' }}">
                <a href="{{ route('review.page') }}">Murojat</a>
              </li>

              {{-- 🔐 AUTH LOGIC --}}
              @guest
                <li>
                  <a href="{{ route('login') }}">Kirish</a>
                </li>
              @endguest

              @auth
                @if(in_array(auth()->user()->role, ['admin','agent']))
                  <li>
                    <a href="{{ route('admin.dashboard') }}">Admin panel</a>
                  </li>
                @endif

                <li>
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                     <button
                        type="submit"
                        class="btn site-menu-link logout-btn"
                    >
                        Chiqish
                    </button>
                  </form>
                  
                </li>
              @endauth
            </ul>

            <a
              href="#"
              class="burger light me-auto float-end mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none"
              data-toggle="collapse"
              data-target="#main-navbar"
            >
              <span></span>
            </a>
          </div>
        </div>
      </div>


  </nav>


    <div class="hero">
      <div class="hero-slide">
        <div
          class="img overlay"
          style="background-image: url('{{asset('temp/images/hero_bg_3.jpg') }}')"
        ></div>
        <div
          class="img overlay"
          style="background-image: url('{{asset('temp/images/hero_bg_2.jpg') }}')"
        ></div>
        <div
          class="img overlay"
          style="background-image: url('{{asset('temp/images/hero_bg_1.jpg') }}')"
        ></div>
      </div>

      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center">
            <h1 class="heading" data-aos="fade-up">Sizning orzuingizdagi uyni topishning eng oson yo'li</h1>
            <form
              action="{{ route('search') }}" method="GET"
              class="narrow-w form-search d-flex align-items-stretch mb-3"
              data-aos="fade-up"
              data-aos-delay="200"
            >
              <input
                type="text"
                name="query"
                class="form-control px-4"
                placeholder="Siz qidiryotgan manzilni yoki shart-sharoyitlarni yozing"
                value="{{ request('query') }}"
              />
              <button type="submit" class="btn btn-primary">Qidirish</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="section">
      <div class="container">
        <div class="row mb-5 align-items-center">
          <div class="col-lg-6">
            <h2 class="font-weight-bold text-primary heading">
              Elonlar
            </h2>
          </div>
      
        </div>
        <div class="row">
          <div class="col-12">
            <div class="property-slider-wrap">
           <div class="property-slider">
           @forelse($properties as $property)
            <div class="property-item">
          @foreach($property->images as $image)
            <a href="{{ route('houseDetail.page', $property->id) }}" class="img">
                <img src="{{ asset('storage/'.$image->image) }}" class="img-fluid" />
            </a>
          @endforeach  

            <div class="property-content">
                <div class="price mb-2">
                    <span>{{ $property->price ?? 'Kelishiladi' }}</span>
                </div>

                <span class="d-block mb-2 text-black-50">
                    {{ $property->address }}
                </span>

              

              

                <a href="{{ route('houseDetail.page', $property->id) }}"
                   class="btn btn-primary py-2 px-3">
                    See details
                </a>
            </div>
        </div>
    @empty
        <p class="text-center">Hozircha e’lonlar yo‘q</p>
    @endforelse
</div>



              <div
                id="property-nav"
                class="controls"
                tabindex="0"
                aria-label="Carousel Navigation"
              >
                <span
                  class="prev"
                  data-controls="prev"
                  aria-controls="property"
                  tabindex="-1"
                  >Prev</span
                >
                <span
                  class="next"
                  data-controls="next"
                  aria-controls="property"
                  tabindex="-1"
                  >Next</span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <section class="features-1">
  <div class="container">
    <div class="row">
      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="box-feature">
          <span class="flaticon-house"></span>
          <h3 class="mb-3">Bizning Uylar</h3>
          <p>
            Siz uchun eng qulay va zamonaviy uy-joylar to‘plami. Har xil narx va hududlarda variantlar mavjud.
          </p>
        </div>
      </div>

      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="500">
        <div class="box-feature">
          <span class="flaticon-building"></span>
          <h3 class="mb-3">Sotuvdagi Ko‘chmas Mulk</h3>
          <p>
            Sotuvga qo‘yilgan kvartira, hovli va tijorat obyektlarini tez va oson toping.
          </p>
        </div>
      </div>

      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="box-feature">
          <span class="flaticon-house-3"></span>
          <h3 class="mb-3">Ko‘chmas Mulk Agentlari</h3>
          <p>
            Tajribali va ishonchli agentlarimiz sizga eng yaxshi variantni tanlashda yordam beradi.
          </p>
        </div>
      </div>

      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="600">
        <div class="box-feature">
          <span class="flaticon-house-1"></span>
          <h3 class="mb-3">Uy Sotib Olish</h3>
          <p>
            Orzuingizdagi uyni toping va xavfsiz bitim orqali sotib oling.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>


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
              <span class="prev" data-controls="prev">Orqaga</span>

              <span class="next" data-controls="next">Oldinga</span>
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

<div class="section section-4 bg-light">
  <div class="container">
    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-5">
        <h2 class="font-weight-bold heading text-primary mb-4">
          Siz uchun eng mos uyni topamiz
        </h2>
        <p class="text-black-50">
          Turli hududlardagi ishonchli va qulay uy-joylarni tez va oson topishga yordam beramiz.
        </p>
      </div>
    </div>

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
            <h3 class="heading">Minglab Uy-joylar</h3>
            <p class="text-black-50">
              Har xil turdagi kvartira va hovlilar bazasi sizning ixtiyoringizda.
            </p>
          </div>
        </div>

        <div class="d-flex feature-h">
          <span class="wrap-icon me-3">
            <span class="icon-person"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Eng Yaxshi Agentlar</h3>
            <p class="text-black-50">
              Tajribali va ishonchli agentlar sizga to‘g‘ri tanlov qilishda yordam beradi.
            </p>
          </div>
        </div>

        <div class="d-flex feature-h">
          <span class="wrap-icon me-3">
            <span class="icon-security"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Ishonchli Mulklar</h3>
            <p class="text-black-50">
              Barcha uy-joylar hujjatlari tekshirilgan va xavfsiz bitim kafolatlanadi.
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="row section-counter mt-5">
      <div class="col-6 col-sm-6 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="counter-wrap mb-5 mb-lg-0">
          <span class="number">
            <span class="countup text-primary">{{ $propertyCount }}</span>
          </span>
          <span class="caption text-black-50">Sotib olish uchun uylar</span>
        </div>
      </div>

      <div class="col-6 col-sm-6 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="counter-wrap mb-5 mb-lg-0">
          <span class="number">
            <span class="countup text-primary">{{ $propertySoldCount }}</span>
          </span>
          <span class="caption text-black-50">Sotilgan uylar</span>
        </div>
      </div>

      <div class="col-6 col-sm-6 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="500">
        <div class="counter-wrap mb-5 mb-lg-0">
          <span class="number">
            <span class="countup text-primary">{{ $propertyAllCount }}</span>
          </span>
          <span class="caption text-black-50">Jami uy-joylar</span>
        </div>
      </div>

      <div class="col-6 col-sm-6 col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="600">
        <div class="counter-wrap mb-5 mb-lg-0">
          <span class="number">
            <span class="countup text-primary">{{ $agentCount }}</span>
          </span>
          <span class="caption text-black-50">Agentlar soni</span>
        </div>
      </div>
    </div>
  </div>
</div>


   

   

   <div class="site-footer">
      <div class="container">
        <div class="row">
          <div class="col-lg-4">
              <div class="widget">
                @foreach($ourcontacts as $ourcontact)

                      <h3>Biz bog'lanish</h3>
                      <address>{{$ourcontact->address}}</address>
                      <ul class="list-unstyled links">
                        <li><a href="tel://11234567890">+998 {{$ourcontact->phone}}</a></li>
                        <li>
                          <a href="{{$ourcontact->href}}">{{$ourcontact->insta}}</a>
                        </li>
                      </ul>
                @endforeach
            </div>
            <!-- /.widget -->
          </div>
          <!-- /.col-lg-4 -->
          <div class="col-lg-4">
            <div class="widget">
              <h3>Manbalar</h3>
              <ul class="list-unstyled float-start links">
                <li><a href="{{route('home.page')}}">Bosh sahifa</a></li>
                <li><a href="{{route('about.page')}}">Haqida</a></li>
                <li><a href="{{route('servise.page')}}">Xizmatlar</a></li>
                <li><a href="{{route('review.page')}}">Murojatlar</a></li>
                <li><a href="{{route('contact.page')}}">Ko'chmas mulk sotish</a></li>
              </ul>
            </div>
            <!-- /.widget -->
          </div>

          
          <!-- /.col-lg-4 -->
          <div class="col-lg-4">
            <div class="widget">
              <h3>Havolalar</h3>
              <ul class="list-unstyled links">
               <li><a href="{{route('about.page')}}">Haqida</a></li>
                <li><a href="{{route('servise.page')}}">Xizmatlar</a></li>
                <li><a href="{{route('review.page')}}">Murojatlar</a></li>

                <p style="width: 250px">Hammasi siz uchun tayyorlangan. Kamchilig yoki g'oyangiz bo'lsa iltimoz biz bilan bo'glaning</p>
              </ul>

              
            </div>
            <!-- /.widget -->
          </div>
          <!-- /.col-lg-4 -->
           
        </div>
        <!-- /.row -->

        <div class="row mt-5">
          <div class="col-12 text-center">
            <!-- 
              **==========
              NOTE: 
              Please don't remove this copyright link unless you buy the license here https://untree.co/license/  
              **==========
            -->

            <p>
              Mulk &copy;
              <script>
                document.write(new Date().getFullYear());
              </script>
              . Bu uy agentligi . &mdash; Hammasi qonuniy ravishda
              <!-- License information: https://untree.co/license/ -->
            </p>
            <div>
              Sayt
              <a  target="_blank">himoyalangan</a>
            </div>
          </div>
        </div>
      </div>
      <!-- /.container -->
    </div>
    <!-- /.site-footer -->

    <!-- Preloader -->
    <div id="overlayer"></div>
    <div class="loader">
      <div class="spinner-border" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
  </div>

    <script src="{{asset('temp/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{asset('temp/js/tiny-slider.js') }}"></script>
    <script src="{{asset('temp/js/aos.js') }}"></script>
    <script src="{{asset('temp/js/navbar.js') }}"></script>
    <script src="{{asset('temp/js/counter.js') }}"></script>
    <script src="{{asset('temp/js/custom.js') }}"></script>
  </body>
</html>
