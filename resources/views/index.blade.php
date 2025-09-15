@extends('layouts.master')
@section('content')

<main>

    <!-- hero area start -->
    <section class="custom-section">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="tp-hero-3-wrapper d-flex align-items-center">
                        <div class="tp-hero-3-content">
                            <div class="tp-hero-title-wrapper">
                                <div class="tp-hero-3-pre">
                                    <span><i class="fa-solid fa-vest-patches"></i></span>
                                </div>
                                <h3 class="tp-hero-3-title">Custom <span>Patches</span> <br> for Every Need</h3>
                            </div>
                            <p>High-quality embroidered patches tailored to your style.</p>
                            <div class="tp-hero-2-btn d-flex flex-wrap align-items-center">
                                <a class="tp-btn" href="{{ url('/portfolio') }}">Explore Patches <i class="fa-regular fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-xl-5 col-lg-6">
                    <div class="tp-hero-3-thumb">
                        <img src="{{ asset('frontend-assets/img/hero/home-3/img-1.png') }}" alt="Custom Patch">
                    </div>
                </div> -->
            </div>
        </div>
        <video class="video-background"
            poster="https://images.unsplash.com/photo-1587587448844-c1036562fec1?crop=entropy&cs=srgb&fm=jpg&ixid=MnwxNDU4OXwwfDF8cmFuZG9tfHx8fHx8fHx8MTYyNzg5Mjk2MA&ixlib=rb-1.2.1&q=85"
            autoplay muted loop>
            <source src="{{ asset('frontend-assets/banner-video/1.mp4') }}" type="video/mp4">
        </video>
    </section>
    <!-- hero area end -->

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
                    <div class="tp-about-3-wrapper mb-30 wow fadeInRight" data-wow-duration="1s" data-wow-delay=".3s">
                        <div class="tp-inner-pre">
                            <span><i class="fa-solid fa-vest-patches"></i></span>
                        </div>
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
                            <a class="tp-btn" href="{{ url('/service') }}">Explore Our Services <i class="fa-regular fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about area end -->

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

    @include('sections.gallery')

    <!-- our service area start -->
    <section id="serviceBubble" class="tp-service-3-area tp-service-3-overlay pt-120 pb-225 p-relative">
        <div class="tp-service-3-shape">
            <div class="shape-1 d-none d-md-block">
                <img src="{{ asset('frontend-assets/img/services/home-3/shape-1.png') }}" alt="">
            </div>
            <div class="shape-2">
                <img src="assets/img/services/home-3/shape-2.png" alt="">
            </div>
            <div class="shape-3 d-none d-lg-block">
                <img class="mousemove__image" src="{{ asset('frontend-assets/img/services/home-3/bubble-1.png') }}" alt="">
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="tp-service-2-wrapper text-center mb-70">
                        <div class="tp-inner-pre">
                            <span><i class="fa-solid fa-vest-patches"></i></span>
                        </div>
                        <h3 class="tp-section__title">Our Custom Patch Services</h3>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="tp-service-3-item text-center p-relative mb-30 wow fadeInUp" data-wow-duration="1s"
                        data-wow-delay=".3s">
                        <div class="tp-service-3-thumb">
                            <img src="{{ asset('frontend-assets/img/services/home-3/img-1.png') }}" class="rounded shadow">
                        </div>
                        <div class="tp-service-3-inner">
                            <h4 class="tp-service-title"><a href="{{ url('/embroidered-patches') }}">Embroidered Patches</a></h4>
                            <p>Custom embroidered patches with high-quality stitching and rich color details.</p>
                            <div class="tp-service-2-btn">
                                <a href="{{ url('/embroidered-patches') }}">Details <i
                                        class="fa-regular fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="tp-service-3-item text-center p-relative mb-30 wow fadeInUp" data-wow-duration="1s"
                        data-wow-delay=".4s">
                        <div class="tp-service-3-thumb">
                            <img src="{{ asset('frontend-assets/img/services/home-3/img-2.png') }}" class="rounded shadow">
                        </div>
                        <div class="tp-service-3-inner">
                            <h4 class="tp-service-title"><a href="{{ url('/woven-patches') }}">Woven Patches</a></h4>
                            <p>High-resolution woven patches with fine detail, soft texture and soft texture.</p>
                            <div class="tp-service-2-btn">
                                <a href="{{ url('/woven-patches') }}">Details <i
                                        class="fa-regular fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="tp-service-3-item text-center p-relative mb-30 wow fadeInUp" data-wow-duration="1s"
                        data-wow-delay=".4s">
                        <div class="tp-service-3-thumb">
                            <img src="{{ asset('frontend-assets/img/services/home-3/img-3.png') }}" class="rounded shadow">
                        </div>
                        <div class="tp-service-3-inner">
                            <h4 class="tp-service-title"><a href="{{ url('/pvc-patches') }}">PVC Patches</a></h4>
                            <p>Durable PVC patches that are waterproof and perfect for outdoor gear.</p>
                            <div class="tp-service-2-btn">
                                <a href="{{ url('/pvc-patches') }}">Details <i
                                        class="fa-regular fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="tp-service-3-item text-center p-relative mb-30 wow fadeInUp" data-wow-duration="1s"
                        data-wow-delay=".3s">
                        <div class="tp-service-3-thumb">
                            <img src="{{ asset('frontend-assets/img/services/home-3/img-4.png') }}" class="rounded shadow">
                        </div>
                        <div class="tp-service-3-inner">
                            <h4 class="tp-service-title"><a href="{{ url('/leather-patches') }}">Leather Patches</a></h4>
                            <p>Leather patches provide a premium, rustic, and stylish look for custom apparel and accessories.</p>
                            <div class="tp-service-2-btn">
                                <a href="{{ url('/leather-patches') }}">Details <i
                                        class="fa-regular fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="tp-service-3-item text-center p-relative mb-30 wow fadeInUp" data-wow-duration="1s"
                        data-wow-delay=".4s">
                        <div class="tp-service-3-thumb">
                            <img src="{{ asset('frontend-assets/img/services/home-3/img-5.png') }}" class="rounded shadow">
                        </div>
                        <div class="tp-service-3-inner">
                            <h4 class="tp-service-title"><a href="{{ url('/dtf-patches') }}">DTF Patches</a></h4>
                            <p>Direct-to-Film (DTF) patches are a cutting-edge solution for creating vibrant, full-color designs on fabric.</p>
                            <div class="tp-service-2-btn">
                                <a href="{{ url('/dtf-patches') }}">Details <i
                                        class="fa-regular fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="tp-service-3-item text-center p-relative mb-30 wow fadeInUp" data-wow-duration="1s"
                        data-wow-delay=".4s">
                        <div class="tp-service-3-thumb">
                            <img src="{{ asset('frontend-assets/img/services/home-3/img-6.png') }}" class="rounded shadow">
                        </div>
                        <div class="tp-service-3-inner">
                            <h4 class="tp-service-title"><a href="{{ url('/sublimated-patches') }}">Sublimated Patches</a></h4>
                            <p>Sublimation printing on patches is a process that allows for full-color, all-over designs to be printed directly onto fabric.</p>
                            <div class="tp-service-2-btn">
                                <a href="{{ url('/sublimated-patches') }}">Details <i
                                        class="fa-regular fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-4 col-xl-4 d-none">
                    <div class="tp-service-3-item text-center p-relative mb-30 wow fadeInUp" data-wow-duration="1s"
                        data-wow-delay=".4s">
                        <div class="tp-service-3-thumb">
                            <img src="{{ asset('frontend-assets/img/services/home-3/img-6.png') }}" class="rounded shadow">
                        </div>
                        <div class="tp-service-3-inner">
                            <h4 class="tp-service-title"><a href="{{ url('/service') }}">Chenille Patches</a></h4>
                            <p>Chenille patches are known for their plush, textured appearance that adds a luxurious and tactile feel to any garment.</p>
                            <div class="tp-service-2-btn">
                                <a href="{{ url('/chenille-patches') }}">Details <i
                                        class="fa-regular fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-12">
                    <div class="tp-service-all-btn text-center mt-30">
                        <a class="tp-btn" href="{{ url('/service') }}">All Services <i
                                class="fa-regular fa-arrow-right-long"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- our service area end -->

    <!-- fun fact area start -->
    <section class="tp-counter-3-area p-relative">
        <div class="container">
            <div class="tp-counter-2-wrapper p-relative">
                <div class="tp-counter-2-shape d-none d-lg-block">
                    <div class="shape-1">
                        <img src="{{ asset('frontend-assets/img/counter/bubble-1.png') }}" alt="">
                    </div>
                    <div class="shape-2">
                        <img src="{{ asset('frontend-assets/img/counter/bubble-2.png') }}" alt="">
                    </div>
                    <div class="shape-3">
                        <img src="{{ asset('frontend-assets/img/counter/bubble-3.png') }}" alt="">
                    </div>
                </div>
                <div class="row wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
                    <div class="col-12 col-sm-6 col-md-6 col-lg-3">
                        <div class="tp-counter-2-inner p-relative mb-40">
                            <div class="tp-counter-thumb">
                                <i class="flaticon-clean"></i>
                            </div>
                            <div class="tp-counter-content">
                                <h4 data-purecounter-duration="1" data-purecounter-end="876"
                                    class="purecounter tp-counter-title">0</h4>
                                <p>Happy Customer</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-lg-3">
                        <div class="tp-counter-2-inner-1 p-relative mb-40">
                            <div class="tp-counter-thumb">
                                <i class="flaticon-cleaning-lady"></i>
                            </div>
                            <div class="tp-counter-content">
                                <h4 data-purecounter-duration="1" data-purecounter-end="223"
                                    class="purecounter tp-counter-title">0</h4>
                                <p>Team Mamber</p>
                            </div>
                            <div class="tp-counter-2-shape-2">
                                <img src="{{ asset('frontend-assets/img/counter/shape-3.png') }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-lg-3">
                        <div class="tp-counter-2-inner-2 p-relative mb-40">
                            <div class="tp-counter-thumb">
                                <i class="fa-solid fa-vest-patches"></i>
                            </div>
                            <div class="tp-counter-content">
                                <h4 data-purecounter-duration="1" data-purecounter-end="96"
                                    class="purecounter tp-counter-title">0</h4>
                                <p>Award Winning</p>
                            </div>
                            <div class="tp-counter-2-shape-3 d-none d-lg-block">
                                <img src="{{ asset('frontend-assets/img/counter/shape-3.png') }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-lg-3">
                        <div class="tp-counter-2-inner-3 p-relative mb-40">
                            <div class="tp-counter-thumb">
                                <i class="flaticon-thumbs-up"></i>
                            </div>
                            <div class="tp-counter-content">
                                <h4 data-purecounter-duration="1.5" data-purecounter-end="7862"
                                    class="purecounter tp-counter-title">0</h4>
                                <p>Project Complete</p>
                            </div>
                            <div class="tp-counter-2-shape-4">
                                <img src="{{ asset('frontend-assets/img/counter/shape-3.png') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- fun fact area end -->

    <!-- portfolio area start -->
    <section class="tp-portfolio-3-area pt-120 pb-90">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="tp-portfolio-3-wrapper text-center">
                        <div class="tp-inner-pre">
                            <span><i class="fa-solid fa-vest-patches"></i></span>
                        </div>
                        <h3 class="tp-section__title">Recent Work Showcase</h3>

                        <div class="tp-portfolio-tab-button d-flex align-items-center justify-content-center">
                            <ul class="nav" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class=" active" id="OFFICE-tab" data-bs-toggle="pill"
                                        data-bs-target="#OFFICE" type="button" role="tab" aria-controls="OFFICE"
                                        aria-selected="false">PATCHES</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="" id="kitchen-tab" data-bs-toggle="pill"
                                        data-bs-target="#kitchen" type="button" role="tab" aria-controls="kitchen"
                                        aria-selected="true">CAPS</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="" id="HOME-tab" data-bs-toggle="pill" data-bs-target="#HOME"
                                        type="button" role="tab" aria-controls="HOME"
                                        aria-selected="false">HOODIES</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="" id="WINDOW-tab" data-bs-toggle="pill" data-bs-target="#WINDOW"
                                        type="button" role="tab" aria-controls="WINDOW"
                                        aria-selected="false">BAGS</button>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="tab-content p-relative wow fadeInDown" data-wow-duration="1s" data-wow-delay=".3s"
                        id="pills-tabContent">
                        <!-- PATCHES -->
                        <div class="tab-pane fade show active" id="OFFICE" role="tabpanel"
                            aria-labelledby="OFFICE-tab" tabindex="0">
                            <div class="tp-portfolio-active-3">
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-1 item-3">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/patch/img-1.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">PATCH</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-2 item-1">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/patch/img-2.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">PATCH</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-3 item-2">
                                        <div class="tp-portfolio-3-thumb ">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/patch/img-3.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">PATCH</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-1 item-3">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/patch/img-4.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">PATCH</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-1 item-3">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/patch/img-5.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">PATCH</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-1 item-3">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/patch/img-6.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">PATCH</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- CAP -->
                        <div class="tab-pane fade show" id="kitchen" role="tabpanel" aria-labelledby="kitchen-tab"
                            tabindex="0">
                            <div class="tp-portfolio-active-3">
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-2 item-1">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/cap/img-3.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">CAP</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-3 item-2">
                                        <div class="tp-portfolio-3-thumb ">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/cap/img-1.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">CAP</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-1 item-3">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/cap/img-2.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">CAP</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-1 item-3">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/cap/img-3.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">CAP</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- HOODIES -->
                        <div class="tab-pane fade show" id="HOME" role="tabpanel" aria-labelledby="HOME-tab"
                            tabindex="0">
                            <div class="tp-portfolio-active-3">
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-3 item-2">
                                        <div class="tp-portfolio-3-thumb ">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/hoodies/img-1.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">HOODIE</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-2 item-1">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/hoodies/img-3.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">HOODIE</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-1 item-3">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/hoodies/img-2.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">HOODIE</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-1 item-3">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/hoodies/img-3.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">HOODIE</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- BAGS -->
                        <div class="tab-pane fade show" id="WINDOW" role="tabpanel" aria-labelledby="WINDOW-tab"
                            tabindex="0">
                            <div class="tp-portfolio-active-3">
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-2 item-1">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/bag/img-3.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">BAG</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-3 item-2">
                                        <div class="tp-portfolio-3-thumb ">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/bag/img-1.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">BAG</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-1 item-3">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/bag/img-2.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">BAG</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tp-portfolio-slider-3">
                                    <div class="tp-portfolio-3-inner grid-item item-1 item-3">
                                        <div class="tp-portfolio-3-thumb">
                                            <img src="{{ asset('frontend-assets/img/portfolio/home-3/bag/img-1.png') }}" alt="">
                                        </div>
                                        <div class="tp-portfolio-3-content d-flex align-items-center">
                                            <div class="tp-portfolio-3-text">
                                                <h4 class="tp-portfolio-title"><a href="{{ url('/portfolio') }}">BAG</a></h4>
                                                <p>CUSTOM PATCHES</p>
                                            </div>
                                            <div class="tp-portfolio-3-content-btn">
                                                <a href="{{ url('/portfolio') }}"><i
                                                        class="fa-light fa-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- portfolio area end -->

    @include('sections.pricing')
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
                    <div class="tp-blog-2-section-titl e-wrapper text-center mb-70">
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