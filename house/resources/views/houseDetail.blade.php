@extends('layout.master')


@section('content')
    <div
      class="hero page-inner overlay"
      style="background-image: url('{{asset('temp/images/hero_bg_3.jpg') }}')"
    >
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center mt-5">
            <h1 class="heading" data-aos="fade-up">
              {{$property->title}}
            </h1>

            <nav
              aria-label="breadcrumb"
              data-aos="fade-up"
              data-aos-delay="200"
            >
              <ol class="breadcrumb text-center justify-content-center">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item">
                  <a href="properties.html">Properties</a>
                </li>
                <li
                  class="breadcrumb-item active text-white-50"
                  aria-current="page"
                >
                  5232 California AVE. 21BC
                </li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <div class="section">
      <div class="container">
        <div class="row justify-content-between">
          <div class="col-lg-7">
            <div class="img-property-slide-wrap">
              <div class="img-property-slide">
                @foreach($property->images as $image)
                <img src="{{asset('storage/'.$image->image) }}" alt="Image" class="img-fluid" /> 
                @endforeach             
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <h2 class="heading text-primary"></h2>
            <p class="meta">{{$property->price}}</p>
            <p class="text-black-50">
              {{$property->description}}.
            </p>

            <div class="d-block agent-box p-5">
              <div class="img mb-4">
                <img
                  src="{{asset('temp/images/person_2-min.jpg') }}"
                  alt="Image"
                  class="img-fluid"
                />
              </div>
          
            </div>
          </div>
        </div>
      </div>
    </div>

@endsection