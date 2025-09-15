<!-- footer area start -->
<footer class="tp-footer-3-area p-relative">
    <div class="tp-footer-3-wrapper" data-background="assets/img/footer/home-2/footer-img.jpg">
        <div class="tp-footer-3-overlay"></div>
        <div class="tp-footer-inner-content p-relative pt-95 pb-65">
            <div class="tp-footer-3-bg-overlay"></div>
            <div class="tp-footer-3-widget-area">
                <div class="container">
                    <div class="row">
                        <div class="col-xxl-5 col-xl-3 col-12 col-md-6 col-lg-4">
                            <div class="tp-footer-3-widget tp-footer-3-col-1">
                                <span class="mb-30">Contact Us</span>
                                <div class="tp-footer-3-widget-contact d-flex align-items-center mb-30">
                                    <a class="icon" href="#"><i class="flaticon-telephone-call"></i></a>
                                    <div class="contact-inner">
                                        <p>Phone:</p>
                                        <a href="tel:17059901880">+1 705 990 1880</a>
                                    </div>
                                </div>
                                <div class="tp-footer-3-widget-contact d-flex align-items-center">
                                    <a class="icon" href="#"><i class="flaticon-mail"></i></a>
                                    <div class="contact-inner">
                                        <p>E-mail:</p>
                                        <a href="mailto:ahcustomspatches@gmail.com">ahcustomspatches@gmail.com</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-xl-2 col-12 col-sm-6 col-md-4 col-lg-4">
                            <div class="tp-footer-3-widget-2 tp-footer-3-col-3">
                                <span class="mb-30">Quick Links</span>
                                <ul>
                                    <li><a href="{{ url('/') }}">Home</a></li>
                                    <li><a href="{{ url('/about') }}">About</a></li>
                                    <li><a href="{{ url('/service') }}">Services</a></li>
                                    <li> <a href="{{ url('/patches-pricing') }}">Patches Pricing</a></li>
                                    <li> <a href="{{ url('/portfolio') }}">Portfolio</a></li>
                                    <li> <a href="{{ url('/blogs') }}">Blogs</a></li>
                                    <li> <a href="{{ url('/contact') }}">Contact</a></li>
                                </ul>
                            </div>
                        </div>
                        <!-- <div class="col-xxl-5 col-xl-2 col-12 col-sm-6 col-md-4 col-lg-4">
                            <div class="tp-footer-3-widget-2 tp-footer-3-col-3">
                                <span class="mb-30">Our Services</span>
                                <ul>
                                    @foreach(['embroidered', 'woven', 'pvc', 'leather', 'dtf', 'sublimated', 'chenille'] as $type)
                                    <li><a href="{{ route('patches', ['patchType' => $type]) }}">{{ ucfirst($type) }} Patches</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div> -->
                        <div class="col-xxl-5 col-xl-5 col-12 col-md-12 col-lg-8">
                            <div class="tp-footer-3-widget-1 tp-footer-3-col-2">
                                <span class="mb-30 ">Our Services</span>
                                <ul class="tp-footer-list-float">
                                    @foreach(['embroidered', 'woven', 'pvc', 'leather', 'dtf', 'sublimated', 'chenille'] as $type)
                                    <li><a href="{{ route('patches', ['patchType' => $type]) }}">{{ ucfirst($type) }} Patches</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <!-- <div class="col-xxl-2 col-xl-2 col-12 col-sm-6 col-md-6 col-lg-4">
                            <div class="tp-footer-3-widget-3 tp-footer-3-col-4">
                                <span class="mb-30">Other Links</span>
                                <ul>
                                    <li><a href="#">Terms of User</a></li>
                                    <li><a href="#">Terms & Condition</a></li>
                                    <li><a href="#">Privacy & Policy</a></li>
                                    <li><a href="#">Cookie & Policy</a></li>
                                    <li><a href="#">Team Members</a></li>
                                    <li><a href="#">Newsroom</a></li>
                                </ul>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
        <div class="tp-footer-3-copyright">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-12 col-md-6 col-lg-6">
                        <div class="tp-btn-effect">
                            <div class="tp-footer-2-social d-flex align-items-center">
                                <span>Follow Us:</span>
                                <a href="https://www.facebook.com/profile.php?id=61576224030791" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="https://www.instagram.com/custompatches45/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                                <!--<a href="#"><i class="fa-brands fa-skype"></i></a>-->
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-6">
                        <div class="tp-footer-2-copyright-text">
                            <p class="text-md-end">Copyright © 2024 Custom Patch. All Rights Reserved</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- footer area end -->

<!-- JS here -->
<script src="{{ asset('frontend-assets/js/vendor/jquery.js') }}"></script>
<script src="{{ asset('frontend-assets/js/vendor/waypoints.js') }}"></script>
<script src="{{ asset('frontend-assets/js/bootstrap-bundle.js') }}"></script>
<script src="{{ asset('frontend-assets/js/meanmenu.js') }}"></script>
<script src="{{ asset('frontend-assets/js/swiper-bundle.js') }}"></script>
<script src="{{ asset('frontend-assets/js/splide.js') }}"></script>
<script src="{{ asset('frontend-assets/js/slick.min.js') }}"></script>
<script src="{{ asset('frontend-assets/js/nouislider.js') }}"></script>
<script src="{{ asset('frontend-assets/js/magnific-popup.js') }}"></script>
<script src="{{ asset('frontend-assets/js/nice-select.js') }}"></script>
<script src="{{ asset('frontend-assets/js/wow.js') }}"></script>
<script src="{{ asset('frontend-assets/js/datepicker.js') }}"></script>
<script src="{{ asset('frontend-assets/js/isotope-pkgd.js') }}"></script>
<script src="{{ asset('frontend-assets/js/imagesloaded-pkgd.js') }}"></script>
<script src="{{ asset('frontend-assets/js/jquery.appear.js') }}"></script>
<script src="{{ asset('frontend-assets/js/jquery.knob.js') }}"></script>
<script src="{{ asset('frontend-assets/js/circularProgressBar.min.js') }}"></script>
<script src="{{ asset('frontend-assets/js/purecounter.js') }}"></script>
<script src="{{ asset('frontend-assets/js/ajax-form.js') }}"></script>
<script src="{{ asset('frontend-assets/js/main.js') }}"></script>

</body>

</html>