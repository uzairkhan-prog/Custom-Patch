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
                  <h3 class="breadcrumb__title">Contact us</h3>
                  <div class="breadcrumb__list breadcrumb__list-translate">
                     <span><a href="home">Home</a></span>
                     <span class="dvdr"><i class="fa-sharp fa-regular fa-minus"></i></span>
                     <span>Contact</span>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- about breadcrumb area end -->

   <!-- team area start -->
   <section id="teamBubble" class="tp-team-3-area tp-team-2-bg pt-50 pb-50 p-relative">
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

   <!-- contact area start -->
   <div class="tp-contact-area pt-120 pb-120 bg-white">
      <div class="container">
         <div class="row">
            <div class="col-lg-4">
               <div class="tp-contact-phone d-sm-flex justify-content-xl-end">
                  <div class="tp-contact-icon">
                     <a href="tel:008757845682"><i class="flaticon-telephone-call"></i></a>
                  </div>
                  <div class="contact-inner">
                     <p>Phone:</p>
                     <a href="tel:17059901880">+1 705 990 1880</a>
                  </div>
               </div>
            </div>
            <div class="col-lg-4">
               <div class="tp-contact-mail d-sm-flex justify-content-xl-center">
                  <div class="tp-contact-icon">
                     <a href="mail:ahcustomspatches@gmail.com"><i class="flaticon-mail"></i></a>
                  </div>
                  <div class="contact-inner">
                     <p>E-mail:</p>
                     <a href="mail:ahcustomspatches@gmail.com">ahcustomspatches@gmail.com</a>
                  </div>
               </div>
            </div>
            <div class="col-lg-4">
               <div class="tp-contact-location d-sm-flex justify-content-xl-start">
                  <div class="tp-contact-icon">
                     <a href="https://www.google.com/maps/@23.8297487,90.3766346,19z"><i class="flaticon-location"></i></a>
                  </div>
                  <div class="contact-inner">
                     <p>Address:</p>
                     <a target="_blank" href="https://www.google.com/maps/@23.8297487,90.3766346,19z">568, Napatanka, USA.</a>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- contact area end -->
    
   @include('sections.contact-form')

   <!-- contact map area start -->
   <div class="tp-contact-map-area">
      <div class="container-fluid g-0">
         <div class="row gx-0">
            <div class="col-lg-12">
               <div class="tp-contact-map">
                  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d56557.40337080792!2d-122.06589254433018!3d37.87941669573798!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80856152cc733413%3A0x4250b3bb90c93019!2sPleasant%20Hill%2C%20CA%2C%20USA!5e0!3m2!1sen!2sbd!4v1675489390593!5m2!1sen!2sbd" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- contact map area end -->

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