<!doctype html>
<html class="no-js" lang="zxx">

<head>
	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title>Custom Patches, Digitizing & Vector Services</title>
	<meta name="description" content="Get high-quality custom patches, digitizing, and vector services. We specialize in embroidery digitizing, custom embroidered patches, and vector conversions.">
	<meta name="keywords" content="custom patches, embroidery digitizing, vector services, custom embroidered patches, digitizing services">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- Place favicon.ico in the root directory -->
	<link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend-assets/img/logo/favicon.png') }}">

	<!-- CSS here -->
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/bootstrap.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/animate.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/swiper-bundle.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/splide.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/slick.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/nouislider.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/datepicker.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/magnific-popup.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/font-awesome-pro.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/flaticon_kleaso.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/circularProgressBar.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/spacing.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/main.css') }}">
	<link rel="stylesheet" href="{{ asset('frontend-assets/css/custom.css') }}">
</head>

<body>
	<!--[if lte IE 9]>
      <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
      <![endif]-->

	<!-- pre loader area start -->
	<div id="loading">
		<div id="loading-center">
			<div id="loading-center-absolute">
				<!-- loading content here -->
			</div>
		</div>
	</div>
	<!-- pre loader area end -->

	<!-- back to top start -->
	<div class="back-to-top-wrapper">
		<button id="back_to_top" type="button" class="back-to-top-btn">
			<svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
					stroke-linejoin="round" />
			</svg>
		</button>
	</div>
	<!-- back to top end -->

	<!-- header area start -->
	<header class="tp-header-3-area p-relative tp-header-height">
		<div class="tp-header-3-top d-none d-xxl-block">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-5">
						<div class="tp-header-3-top-info-text">
							<p>Custom Patches For Every Need.
								<!-- <span>
									<a href="{{ url('/contact') }}">
										Contact Us
										<i class="fa-regular fa-arrow-right"></i>
									</a>
								</span> -->
							</p>
						</div>
					</div>
					<div class="col-lg-7">
						<div class="tp-header-3-top-info text-end">
							<ul>
								<li>
									<a href="tel:17059901880"><span><i class="flaticon-telephone-call"></i></span>+1 705 990 1880</a>
								</li>
								<li>
									<a href="mailto:ahcustomspatches@gmail.com"><span><i
												class="flaticon-mail"></i></span>ahcustomspatches@gmail.com</a>
								</li>
								<!-- <li>
									<a href="https://www.google.com/maps/place/Maricopa,+AZ,+USA/@33.0435146,-112.0317544,13z/data=!3m1!4b1!4m5!3m4!1s0x872ae52ea99557e3:0x702c0500cea3bb0!8m2!3d33.0581063!4d-112.0476423"
										target="_blank">
										<span>
											<i class="flaticon-location"></i>
										</span>238, Arimantab, Moska - USA.</a>
								</li> -->
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div id="header-sticky" class="tp-header-3-bottom header__sticky p-relative">
			<div class="tp-header-3-color">
				<div class="container">
					<div class="row align-items-center">
						<div class="col-6 col-lg-6 col-xl-2">
							<div class="tp-header-logo tp-header-logo-border">
								<a href="{{ url('/') }}">
									<img src="{{ asset('frontend-assets/img/logo/logo.png') }}" alt="">
								</a>
							</div>
						</div>
						<div class="col-6 col-xl-10">
							<div
								class="tp-main-menu-3-area d-flex align-items-center justify-content-end justify-content-xl-center justify-content-xxl-end">
								<div class="tp-main-menu home-3">
									<nav id="tp-mobile-menu">
										<ul>
											<li> <a href="{{ url('/') }}">Home</a></li>
											<li> <a href="{{ url('/about') }}">About Us</a></li>
											<li class="has-dropdown">
												<a href="{{ url('/service') }}">Services</a>
												<ul class="submenu">
													@foreach(['embroidered', 'woven', 'pvc', 'leather', 'dtf', 'sublimated', 'chenille'] as $type)
													<li><a href="{{ route('patches', ['patchType' => $type]) }}">{{ ucfirst($type) }} Patches</a></li>
													@endforeach
												</ul>
											</li>
											<li> <a href="{{ url('/patches-pricing') }}">Patches Pricing</a></li>
											<li> <a href="{{ url('/portfolio') }}">Portfolio</a></li>
											<li> <a href="{{ url('/blogs') }}">Blogs</a></li>
											<!-- <li> <a href="{{ url('/contact') }}">Contact Us</a></li> -->
										</ul>
									</nav>
								</div>
								<div class="tp-header-3-right d-flex align-items-center">
									<div class="tp-header-btn p-relative d-none d-xxl-block">
										<a class="tp-btn" href="{{ url('/contact') }}"><i class="fa fa-phone"></i>
											Get a Quote
											<i class="fa-regular fa-arrow-right-long ml-10"></i>
										</a>
									</div>
									<div class="mobile-menu d-block d-xxl-none text-end">
										<button class="tp-side-action tp-toogle hamburger-btn">
											<span></span>
											<span></span>
											<span></span>
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
	<!-- header area end -->