<section class="banner" style="background-image: url({{ URL::asset('assets/images/banner.jpg') }});">
    <div class="slider owl-carousel">
        @foreach ($home_banners as $home_banner)
        @if($home_banner->featured_banner)
        <div class="itemone landingSlider">
            <h1><span>{{$home_banner->title_part1}}</span><img src="{{ Voyager::image($home_banner->animated_icon) }}" alt="gear"><span>{{$home_banner->title_part2}}</span></h1>
            <h2>{!! $home_banner->subtitle !!}</h2>
            <p>{!! $home_banner->description !!}</p>
            <a href="{{$home_banner->link_url}}" class="button-CTA">{{$home_banner->link_text}}</a>
            <div class="gearliver">
                <img class="Gearliver1" data-aos="fade-right" src="{{ URL::asset('assets/images/gear1.png') }}" alt="">
                <img class="Gearliver2" data-aos="fade-up" src="{{ URL::asset('assets/images/gear2.png') }}" alt="">
                <img class="Gearliver3" data-aos="fade-down" src="{{ URL::asset('assets/images/gear3.png') }}" alt="">
                <img class="Gearliver4" data-aos="fade-left" src="{{ URL::asset('assets/images/gear4.png') }}" alt="">
            </div>
            <div class="left-wire wires">
                <img src="{{ URL::asset('assets/images/section-1banner.svg') }}">
            </div>
        </div>
        @else
        <div>
            <style scoped>
                /* desktop */
                .bg-image-{{$loop->index}} {
                    background-image: url('{{ Voyager::image($home_banner->background_image_desktop)}}') !important;
                }
                /* mobile */
                @media (max-width:1199px) {
                    .bg-image-{{$loop->index}} {   
                        background-image: url('{{ Voyager::image($home_banner->background_image_mobile)}}') !important;
                    }
                }
            </style>
            <div class="itemone SubBanners bg-image-{{$loop->index}}">
                @if ($home_banner->link_url)
                <a href="{{$home_banner->link_url}}">
                @endif
                <div class="banner-container">
                    <div class="subBanner-content">
                        <h1>{{$home_banner->title_part1}}</h1>
                        <h2>{!! $home_banner->subtitle !!}</h2>
                        <p>{!! $home_banner->description !!}</p>
                        @if ($home_banner->link_url)
                        <div class="button-CTA">{{$home_banner->link_text ?? 'Know more' }}</div>
                        @endif                       
                    </div>
                </div>
                @if ($home_banner->link_url)
                </a>
                @endif

                <img class="Gearliver3 aos-init aos-animate subGear1" src="{{ URL::asset('assets/images/gear3.png')}}" alt="">
                <img class="Gearliver3 aos-init aos-animate subGear2" src="{{ URL::asset('assets/images/gear3.png')}}" alt="">
                <img class="Gearliver3 aos-init aos-animate subGear3" src="{{ URL::asset('assets/images/gear3.png')}}" alt="">
                <div class="slider-lines-top">
                    <img src="{{ URL::asset('assets/images/slider.svg')}}" alt="" srcset="">
                </div>
                <div class="slider-lines-bottom">
                    <img src="{{ URL::asset('assets/images/slider.svg')}}" alt="" srcset="">
                </div>
            </div>
        </div>
        @endif
        @endforeach
    </div>
    <div class="slider-counter"></div>
    
</section>