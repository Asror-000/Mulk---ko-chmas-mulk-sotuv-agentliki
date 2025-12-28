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
            <a href="{{route('home.page')}}" class="logo m-0 float-start">Mulk</a>

            <ul
              class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end"
            >
              <li class="active"><a href="{{route('home.page')}}">Bosh sahifa</a></li>
              <li><a href="{{route('servise.page')}}">Xizmatlar</a></li>
              <li><a href="{{route('about.page')}}">Haqida</a></li>
              <li><a href="{{route('contact.page')}}">Ko'chmas mulk sotish</a></li>
              <li><a href="{{route('review.page')}}">Murojat</a></li>
              <li><a href="{{route('login')}}">Kirish</a></li>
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















    @yield('content')

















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
