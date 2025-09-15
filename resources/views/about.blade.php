@extends('layouts.master')
@section('content')

<main>
   <!-- about breadcrumb area start -->
   <section class="breadcrumb__area breadcrumb-style pt-130 pb-115 p-relative z-index-1" data-background="{{ asset('frontend-assets/img/breadcrumb/breadcrumb-bg-1.jpg') }}">
      <div class="breadcrumb__bg-overlay m-img"></div>
      <div class="breadcrumb-shape  d-none d-lg-block">
         <div class="shape-1">
            <img src="{{ asset('frontend-assets/img/breadcrumb/breadcrumb-shape.png') }}" alt="">
         </div>
         <div class="shape-2">
            <img src="{{ asset('frontend-assets/img/breadcrumb/breadcrumb-shape-2.png') }}" alt="">
         </div>
      </div>
      <div class="container">
         <div class="row justify-content-center">
            <div class="col-xl-10">
               <div class="breadcrumb__content text-center">
                  <h3 class="breadcrumb__title">ABOUT US</h3>
                  <div class="breadcrumb__list breadcrumb__list-translate">
                     <span><a href="home">Home</a></span>
                     <span class="dvdr"><i class="fa-sharp fa-regular fa-minus"></i></span>
                     <span>ABOUT US</span>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- about breadcrumb area end -->

   <!-- about area start -->
   <section id="mousemove" class="tp-about-3-area p-relative pt-120 pb-85">
      <div class="tp-about-3-shape d-none d-lg-block">
         <div class="shape-1">
            <img class="mousemove__image" src="{{ asset('frontend-assets/img/about/home-3/bubble-1.png') }}" alt="">
         </div>
         <div class="shape-2">
            <img class="mousemove__image" src="{{ asset('frontend-assets/img/about/home-3/bubble-2.png') }}" alt="">
         </div>
      </div>
      <div class="container">
         <div class="row">
            <div class="col-lg-12 col-xl-7">
               <div class="tp-about-3-thumb p-relative mb-30">
                  <div class="row tp-gx-30 wow fadeInLeft" data-wow-duration="1s" data-wow-delay=".3s">
                     <div class="col-sm-12 col-md-5">
                        <div class="tp-about-3-thumb-1 mb-30">
                           <img src="{{ asset('frontend-assets/img/about/home-3/img-1.jpg') }}" alt="">
                        </div>
                        <div class="tp-about-3-thumb-2 p-relative">
                           <img src="{{ asset('frontend-assets/img/about/home-3/img-3.png') }}" alt="">
                           <div class="skill__progress-circle">
                              <div class="progress-circular">
                                 <input type="text" class="knob" value="0" data-rel="85"
                                    data-linecap="round" data-width="140" data-height="140"
                                    data-bgcolor="#fff" data-fgcolor="#ffc700" data-thickness=".15"
                                    data-readonly="true" disabled>
                              </div>
                              <h4>PATCHES PROGRESS</h4>
                           </div>
                        </div>
                     </div>
                     <div class="col-sm-12 col-md-7">
                        <div class="tp-about-3-thumb-3">
                           <img src="{{ asset('frontend-assets/img/about/home-3/img-2.jpg') }}" alt="">
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-12 col-xl-5">
               <div class="tp-about-3-wrapper mb-30 wow fadeInRight" data-wow-duration="1s"
                  data-wow-delay=".3s">
                  <span class="tp-section__title-pre">
                     about our company
                  </span>
                  <h3 class="tp-section__title">Custom Patches</h3>
                  <p>We specialize in creating high-quality custom patches tailored for businesses, organizations, and individuals. Each patch is meticulously designed with precision and durability in mind.</p>
                  <div class="tp-about-3-inner d-flex">
                     <div class="tp-about-inner-thumb">
                        <i class="fa-solid fa-vest-patches"></i>
                     </div>
                     <div class="tp-about-inner-text">
                        <h4>Award-Winning Craftsmanship</h4>
                        <p>Our custom patches are designed to the highest standards, ensuring superior quality, intricate detailing, and long-lasting durability for every application.</p>
                     </div>
                  </div>
                  <div class="tp-about-2-btn">
                     <a class="tp-btn" href="{{ url('/service') }}">Our Services <i
                           class="fa-regular fa-arrow-right-long"></i></a>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- about area end -->

   <!-- brands area start -->
   <section class="tp-brands-area pb-120 p-relative">
      <div class="container">
         <div class="row">
            <div class="col-lg-12">
               <div class="tp-section-title-wrapper text-center">
                  <span class="tp-section__title-pre">
                     trusted partner’s
                  </span>
                  <h3 class="tp-section__title">Tursted By These Brands</h3>
               </div>
               <div class="slider-active splide mt-75">
                  <div class="splide__track">
                     <div class="splide__list">
                        <div class="splide__slide tp-brands-hover">
                           <a href="#"><img src="frontend-assets/img/brand/home-2/img-1.png" alt=""></a>
                        </div>
                        <div class="splide__slide tp-brands-hover">
                           <a href="#"><img src="frontend-assets/img/brand/home-2/img-2.png" alt=""></a>
                        </div>
                        <div class="splide__slide tp-brands-hover">
                           <a href="#"><img src="frontend-assets/img/brand/home-2/img-3.png" alt=""></a>
                        </div>
                        <div class="splide__slide tp-brands-hover">
                           <a href="#"><img src="frontend-assets/img/brand/home-2/img-4.png" alt=""></a>
                        </div>
                        <div class="splide__slide tp-brands-hover">
                           <a href="#"><img src="frontend-assets/img/brand/home-2/img-5.png" alt=""></a>
                        </div>
                        <div class="splide__slide tp-brands-hover">
                           <a href="#"><img src="frontend-assets/img/brand/home-2/img-6.png" alt=""></a>
                        </div>
                        <div class="splide__slide tp-brands-hover">
                           <a href="#"><img src="frontend-assets/img/brand/home-2/img-7.png" alt=""></a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- brands area end -->

   <!-- team area start -->
   <section id="teamBubble" class="tp-team-3-area tp-team-2-bg pt-120 pb-90 p-relative">
      <div class="tp-team-2-shape">
         <img class="shape-1 d-none d-lg-block" src="{{ asset('frontend-assets/img/team/home-2/shape-1.png') }}" alt="">
         <img class="shape-2" src="{{ asset('frontend-assets/img/team/home-2/shape-2.png') }}" alt="">
         <img class="shape-3" src="{{ asset('frontend-assets/img/team/home-2/shape-3.png') }}" alt="">
         <img class="mousemove__image shape-4 d-none d-lg-block" src="{{ asset('frontend-assets/img/team/home-2/bubble-1.png') }}"
            alt="">
         <img class="mousemove__image shape-5 d-none d-lg-block" src="{{ asset('frontend-assets/img/team/home-2/bubble-2.png') }}"
            alt="">
         <img class="mousemove__image shape-6 d-none d-lg-block" src="{{ asset('frontend-assets/img/team/home-2/bubble-3.png') }}"
            alt="">
      </div>
      <div class="container">
         <div class="row align-items-center">
            <div class="col-lg-7">
               <div class="tp-team-3-wrapper p-relative pb-60 wow fadeInLeft" data-wow-duration="1s"
                  data-wow-delay=".3s">
                  <div class="tp-inner-pre">
                     <span><i class="fa-solid fa-vest-patches"></i></span>
                  </div>
                  <h3 class="tp-section__title">Our Portfolio</h3>
                  <h5>Experience top-tier quality with our expert digitizing and vector services!</h5>
               </div>
            </div>
            <div class="col-lg-5">
               <div class="tp-team-2-btn team-3 text-lg-end wow fadeInRight" data-wow-duration="1s"
                  data-wow-delay=".3s">
                  <a class="tp-btn" href="{{ url('/portfolio') }}">View Full Portfolio <i
                        class="fa-regular fa-arrow-right-long"></i></a>
               </div>
            </div>
         </div>
            @php
                $titles = [
                    'EMBROIDERY',
                    'PATCHES',
                    'EMBROIDERY',
                    'EMBROIDERY',
                    'PATCHES',
                    'VECTOR',
                    'PATCHES',
                    'VECTOR',
                    'PATCHES',
                    'PATCHES',
                    'EMBROIDERY',
                    'PATCHES',
                ];
            @endphp
            <div class="row wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
                @foreach ($titles as $index => $title)
                    <div class="col-sm-12 col-md-6 col-lg-4 col-xl-3">
                        <div class="tp-team-2-thumb mb-30 shadow">
                            <a href="{{ url('/portfolio') }}">
                                <img src="{{ asset('frontend-assets/img/portfolio/home-3/patches-address/' . ($index + 1) . '.jpg') }}" alt="">
                            </a>
                            <div class="tp-team-2-social d-flex justify-content-center tp-btn-effect">
                            </div>
                            <div class="tp-team-2-inner text-center">
                                <h4 class="tp-team-title"><a href="{{ url('/portfolio') }}">{{ $title }}</a></h4>
                                <span>CUSTOM PATCHES</span>
                            </div>
                            <img class="pricing-logo" src="{{ asset('frontend-assets/img/logo/favicon.png') }}">
                        </div>
                    </div>
                @endforeach
            </div>
      </div>
   </section>
   <!-- team area end -->

   <!-- fun fact area start -->
   <section class="tp-counter-2-area p-relative">
      <div class="container">
         <div class="tp-counter-2-wrapper p-relative">
            <div class="tp-counter-2-shape">
               <div class="shape-1 d-none d-lg-block">
                  <img src="assets/img/counter/bubble-1.png" alt="">
               </div>
               <div class="shape-2 d-none d-lg-block">
                  <img src="assets/img/counter/bubble-2.png" alt="">
               </div>
               <div class="shape-3 d-none d-lg-block">
                  <img src="assets/img/counter/bubble-3.png" alt="">
               </div>
            </div>
            <div class="row wow fadeInDown" data-wow-duration="1s"
               data-wow-delay=".3s">
               <div class="col-12 col-sm-6 col-md-6 col-lg-3">
                  <div class="tp-counter-2-inner p-relative mb-30">
                     <div class="tp-counter-thumb">
                        <i class="flaticon-clean"></i>
                     </div>
                     <div class="tp-counter-content">
                        <h4 data-purecounter-duration="1" data-purecounter-end="876" class="purecounter tp-counter-title">0</h4>
                        <p>Happy Customer</p>
                     </div>
                  </div>
               </div>
               <div class="col-12 col-sm-6 col-md-6 col-lg-3">
                  <div class="tp-counter-2-inner-1 p-relative mb-30">
                     <div class="tp-counter-thumb">
                        <i class="flaticon-cleaning-lady"></i>
                     </div>
                     <div class="tp-counter-content">
                        <h4 data-purecounter-duration="1" data-purecounter-end="223" class="purecounter tp-counter-title">0</h4>
                        <p>Team Mamber</p>
                     </div>
                     <div class="tp-counter-2-shape-2">
                        <img src="assets/img/counter/shape-3.png" alt="">
                     </div>
                  </div>
               </div>
               <div class="col-12 col-sm-6 col-md-6 col-lg-3">
                  <div class="tp-counter-2-inner-2 p-relative mb-30">
                     <div class="tp-counter-thumb">
                        <i class="flaticon-medal"></i>
                     </div>
                     <div class="tp-counter-content">
                        <h4 data-purecounter-duration="1" data-purecounter-end="96" class="purecounter tp-counter-title">0</h4>
                        <p>Award Winning</p>
                     </div>
                     <div class="tp-counter-2-shape-3 d-none d-lg-block">
                        <img src="assets/img/counter/shape-3.png" alt="">
                     </div>
                  </div>
               </div>
               <div class="col-12 col-sm-6 col-md-6 col-lg-3">
                  <div class="tp-counter-2-inner-3 p-relative mb-30">
                     <div class="tp-counter-thumb">
                        <i class="flaticon-thumbs-up"></i>
                     </div>
                     <div class="tp-counter-content">
                        <h4 data-purecounter-duration="1.5" data-purecounter-end="7862" class="purecounter tp-counter-title">0</h4>
                        <p>Project Complete</p>
                     </div>
                     <div class="tp-counter-2-shape-4">
                        <img src="assets/img/counter/shape-3.png" alt="">
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- fun fact area end -->

   @include('sections.contact-form')

   <!-- blog area start -->
   <section id="blogBubble" class="tp-blog-3-area p-relative pt-120">
      <div class="tp-blog-3-shape d-none d-md-block">
         <img class="mousemove__image shape-1" src="{{ asset('frontend-assets/img/blog/bubble-1.png') }}" alt="">
         <img class="shape-2" src="{{ asset('frontend-assets/img/blog/bubble-2.png') }}" alt="">
      </div>
      <div class="container">
         <div class="row">
            <div class="col-lg-12">
               <div class="tp-blog-2-section-title-wrapper text-center mb-70">
                  <div class="tp-inner-pre">
                     <span><i class="fa-solid fa-vest-patches"></i></span>
                  </div>
                  <h3 class="tp-section__title">latest blog and article</h3>
               </div>
            </div>
         </div>
         <div class="row">
            @if($blogs)
            @foreach($blogs as $blog)
            <div class="col-lg-4 col-md-6">
               <div class="tp-blog-3-wrapper mb-70 wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
                  <div class="tp-blog-2-thumb home-3 p-relative">
                     <a href="{{ url('/blogs') }}">
                        @if($blog->image)
                        <img src="{{ asset('assets/blogs/' . $blog->image) }}" alt="{{ $blog->title }}" data-aos="zoom-in" data-aos-delay="100">
                        @else
                        <img src="{{ asset('images/services/default.jpg') }}" alt="Default image">
                        @endif
                     </a>
                  </div>
                  <div class="tp-blog-2-content home-3 p-relative">
                     <span class="date">28 <br> <i>AUGUST</i></span>
                     <h3 class="tp-blog-title">
                        <a href="{{ url('/blogs') }}">
                           {{ $blog->title }}
                        </a>
                     </h3>
                     <div class="tp-blog-btn">
                        <a class="tp-btn" href="{{ url('/blog-' . $blog->id) }}">Read More <i class="fa-regular fa-arrow-right-long"></i></a>
                     </div>
                  </div>
               </div>
            </div>
            @endforeach
            @endif
         </div>
      </div>
      <div class="container">
         <div class="tp-footer-3-logo-content p-relative">
            <div class="tp-footer-logo-content-shape d-none d-xl-block">
               <img class="shape-3" src="{{ asset('frontend-assets/img/footer/shape-3.png') }}" alt="">
               <img class="shape-4" src="{{ asset('frontend-assets/img/footer/shape-4.png') }}" alt="">
            </div>
            <div class="row align-items-center">
               <div class="col-md-4 col-lg-6">
                  <div class="tp-footer-logo">
                     <a href="{{ url('/') }}">
                        <img src="{{ asset('frontend-assets/img/footer/footer-logo.png') }}" alt=""
                           style="background: #eef1fd;border-radius: 10px;padding: 0 10px;">
                     </a>
                  </div>
               </div>
               <div class="col-md-8 col-lg-6">
                  <div class="tp-btn-effect">
                     <div
                        class="tp-footer-social d-flex justify-content-start justify-content-md-end align-items-center">
                        <span>Follow Us:</span>
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#"><i class="fa-brands fa-skype"></i></a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- blog area end -->
</main>

@endsection