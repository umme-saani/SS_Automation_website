@if($home_testimonials->count())
<section class="product-testimonial">
    <div class="container">
        <h3 data-aos="fade-right" data-aos-easing="linear" data-aos-duration="500">Testimonials</h3>
        <div class="testimonial  owl-carousel">
            @foreach ($home_testimonials as $testimonial)
            <div class="item">
                <div class="last-slider">
                    <div class="image-netlify">
                        <img src="{{ URL::asset('assets/images/slider-dots.png') }}">
                    </div>
                    <div class="slider-contant">
                        {!! $testimonial->description !!}
                    </div>
                    <div class="honda-item">
                        <img src="{{ Voyager::image($testimonial->image) }}" alt="{{ $testimonial->title }}">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        {{--<a class="readMore" href="#">READ ALL TESTIMONIALS</a>--}}
    </div>
    </div>
    <div class="BefittingBg" data-aos="fade-right" data-aos-duration="500"><img
            src="{{ URL::asset('assets/images/section2.svg') }}"> </div>
    <div class="BefittingBg BefittingBgTestimonial" data-aos="fade-right" data-aos-duration="500"></div>
</section>
@endif