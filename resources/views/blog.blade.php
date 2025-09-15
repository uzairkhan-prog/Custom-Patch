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
                        <h3 class="breadcrumb__title">Our Blog</h3>
                        <div class="breadcrumb__list breadcrumb__list-translate">
                            <span><a href="home">Home</a></span>
                            <span class="dvdr"><i class="fa-sharp fa-regular fa-minus"></i></span>
                            <span>Blogs</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about breadcrumb area end -->

    <!-- blog area start -->
    <section id="blogBubble" class="tp-blog-3-area p-relative pt-120">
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