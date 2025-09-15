<style>
    #preloader {
        display: none;
        /* Hidden by default */
        text-align: center;
        margin-bottom: 15px;
    }

    #preloader::after {
        content: "";
        width: 30px;
        height: 30px;
        border: 3px solid #f3f3f3;
        border-top: 3px solid #3498db;
        border-radius: 50%;
        display: inline-block;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>
<!-- testimonial area start -->
<section id="testimonialBubble" class="tp-testimonial-3-area p-relative pt-120"
    data-background="{{ asset('frontend-assets/img/testimonial/home-3/img-1.jpg') }}">
    <div class="tp-testimonial-3-overlay"></div>
    <div class="tp-testimonial-3-shape d-none d-md-block">
        <img class="shape-1" src="{{ asset('frontend-assets/img/testimonial/home-3/bubble-1.png') }}" alt="">
        <img class="mousemove__image shape-2" src="{{ asset('frontend-assets/img/testimonial/home-3/bubble-2.png') }}" alt="">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="tp-testimonial-2-section-title-wrapper text-center">
                    <div class="tp-inner-pre">
                        <span><i class="fa-solid fa-vest-patches"></i></span>
                    </div>
                    <h3 class="tp-section__title mb-50">OUR LOVELY CUSTOMER</h3>
                </div>
                <div class="testimonial-active-3 splide wow fadeInLeft" data-wow-duration="1s"
                    data-wow-delay=".3s">
                    <div class="splide__arrows splide__arrows--ltr tp-btn-effect">
                        <button class="splide__arrow splide__arrow--prev">
                            <i class="fa-light fa-arrow-left"></i>
                        </button>
                        <button class="splide__arrow splide__arrow--next">
                            <i class="fa-light fa-arrow-right"></i>
                        </button>
                    </div>
                    <div class="splide__track">
                        <div class="splide__list">
                            <div class="splide__slide">
                                <div class="tp-testimonial-2-wrapper">
                                    <div class="tp-testimonial-2-shape">
                                        <img src="{{ asset('frontend-assets/img/testimonial/home-2/shape.png') }}" alt="">
                                    </div>
                                    <p>“I ordered custom patches for my motorcycle club, and I was blown away by the quality. The stitching is flawless, the colors are vibrant, and the durability is impressive. Highly recommended!.</p>
                                    <h3 class="tp-testimonial-title">— Mark T.</h3>
                                    <span>President, Thunder Riders Motorcycle Club</span>
                                </div>
                            </div>
                            <div class="splide__slide">
                                <div class="tp-testimonial-2-wrapper">
                                    <div class="tp-testimonial-2-shape">
                                        <img src="{{ asset('frontend-assets/img/testimonial/home-2/shape.png') }}" alt="">
                                    </div>
                                    <p>“I needed patches for my brand, and CustomPatch.org delivered exactly what I envisioned. The pricing was reasonable, and the customization options were endless. Fantastic experience!.</p>
                                    <h3 class="tp-testimonial-title">— David R.</h3>
                                    <span>Founder & CEO, Trendy Apparel Co.</span>
                                </div>
                            </div>
                            <div class="splide__slide">
                                <div class="tp-testimonial-2-wrapper">
                                    <div class="tp-testimonial-2-shape">
                                        <img src="{{ asset('frontend-assets/img/testimonial/home-2/shape.png') }}" alt="">
                                    </div>
                                    <p>“From start to finish, the process was smooth and professional. The team was responsive, helped me refine my design, and delivered the patches earlier than expected. I’ll definitely be ordering again!.</p>
                                    <h3 class="tp-testimonial-title">— Sarah L.</h3>
                                    <span>Event Coordinator, Elite Sportswear</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <form id="contact-form" class="contact__form appoinment-form" method="post" action="{{ route('client.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="tp-testimonial-3-from p-relative wow fadeInRight" data-wow-duration="1s"
                        data-wow-delay=".3s" data-background="{{ asset('frontend-assets/img/brand/home-2/form-img.jpg') }}"
                        style="background-image: url(&quot;frontend-assets/img/brand/home-2/form-img.jpg&quot;);">
                        <div class="tp-brands-from-overlay"></div>
                        <span class="tp-section__title-pre">GET A FREE QUOTE</span>
                        <h3 class="tp-brands-title">GET A FREE QUOTE</h3>
                        <!-- <div id="preloader"></div> -->
                        <div class="alert contact__msg" style="display: none;" role="alert"></div>
                        <div class="tp-brands-from-input">
                            <input name="name" id="name" type="text" class="form-control" placeholder="Your Full Name" required>
                        </div>
                        <div class="tp-brands-from-input">
                            <input name="email" id="email" type="email" class="form-control" placeholder="Your Email Address" required>
                        </div>
                        <div class="tp-brands-from-input">
                            <input name="phone" id="phone" type="text" class="form-control" placeholder="Your Phone Number" required>
                        </div>
                        <div class="tp-brands-from-input">
                            <select name="service" id="service" class="wide" style="display: none;">
                                <option>Choose Service:</option>
                                @foreach(['embroidered', 'woven', 'pvc', 'leather', 'dtf', 'sublimated', 'chenille'] as $type)
                                <option value="{{ ucfirst($type) }} Patches">{{ ucfirst($type) }} Patches</option>
                                @endforeach
                            </select>
                            <div class="nice-select wide" tabindex="0"><span class="current">Choose Service:</span>
                                <ul class="list">
                                    <li data-value="Choose Service:" class="option selected">Choose Service:</li>
                                    @foreach(['embroidered', 'woven', 'pvc', 'leather', 'dtf', 'sublimated', 'chenille'] as $type)
                                    <li data-value="{{ ucfirst($type) }} Patches" class="option">{{ ucfirst($type) }} Patches</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="tp-brands-from-input">
                            <textarea name="message" id="message" class="form-control" rows="8" placeholder="Your Message" required></textarea>
                        </div>
                        <button name="submit" type="submit" class="tp-btn">Submit Now <i class="fa-regular fa-arrow-right-long"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<!-- testimonial area end -->

<script>
    document.getElementById('contact-form').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent page reload

        let form = this;
        let formData = new FormData(form);
        let messageBox = document.querySelector('.contact__msg');
        let preloader = document.getElementById('preloader');

        // Reset message box
        messageBox.style.display = 'none';
        messageBox.textContent = '';

        // Show preloader
        preloader.style.display = 'block';

        fetch("{{ route('client.store') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            })
            .then(response => response.json()) // Convert response to JSON
            .then(data => {
                preloader.style.display = 'none'; // Hide preloader

                if (data.success) {
                    messageBox.classList.remove('alert-danger');
                    messageBox.classList.add('alert-success');
                    messageBox.textContent = data.message;
                    form.reset(); // Clear form
                } else {
                    messageBox.classList.remove('alert-success');
                    messageBox.classList.add('alert-danger');
                    messageBox.textContent = data.message || 'An error occurred, please try again.';
                }

                messageBox.style.display = 'block'; // Show message box
            })
            .catch(error => {
                preloader.style.display = 'none'; // Hide preloader
                messageBox.classList.remove('alert-success');
                messageBox.classList.add('alert-danger');
                messageBox.textContent = 'Something went wrong. Please try again.';
                messageBox.style.display = 'block';
                console.error('Error:', error);
            });
    });
</script>