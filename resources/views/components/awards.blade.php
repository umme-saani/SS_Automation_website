<section class="awards-wrapper">
    <div class="container">
        @foreach ($awards as $award)
        <div class="flex-box">
            <div class="award-content">
                <h2 class="a-year">{{$award->year}}</h2>
                <h3 class="a-title">{{$award->title}}</h3>
                <p class="a-description">
                    {{$award->description}}
                </p>
            </div>
            <div class="award-img">
                <img src="{{ Voyager::image($award->image) }}" alt="{{$award->title}}" srcset="">
            </div>
        </div>
        @endforeach
    </div>
    <div class="BefittingBg" data-aos="fade-right" data-aos-duration="500">
        <img src="{{ URL::asset('assets/images/section2.svg') }}">    
    </div> 
    <div class="BefittingBg2"  data-aos="fade-right" data-aos-duration="500">
        <img src="{{ URL::asset('assets/images/right-short-line-v1.svg') }}">
    </div>
</section>