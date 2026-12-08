<section class="our-clientele">
    <h3 data-aos="fade-down" data-aos-easing="linear" data-aos-duration="500">Our <span> Clientele </span></h3>
    <div class="clients-shap " data-aos="fade-left" data-aos-easing="linear" data-aos-duration="500">
        <img src="{{ URL::asset('assets/images/section-5-clientele-v1.svg') }}">
    </div>
    <div class="clients-cnter " data-aos="fade-left" data-aos-easing="linear" data-aos-duration="500">

    </div>
@php
    $loop = 1;
    $slider = '';
    $total_clients = $clients->count();
    foreach ($clients as $client) {
        if($loop == 1){
            $slider .= '<div class="all-client">';
        }
        $slider .= '<div class="'.Str::slug($client->title).'  clientId position-'.$loop.'" data-aos="fade-left" data-aos-easing="linear" data-aos-duration="500">
                <div class="decoration">
                    <img src="'.Voyager::image($client->logo).'" alt="'.$client->title.'">
                </div>
            </div>';

        if($loop == 5 || $total_clients == $loop){
            $slider .= '</div>';
            $loop = 0;
        }
        $loop++;
    }    
@endphp
@if(!empty($slider))
    <div class="all-clients owl-carousel">
        {!! $slider !!}
    </div>
    <div class="all-clients2 owl-carousel">
        {!! $slider !!}
    </div>

    <a href="{{route('page',array('page'=>'our-clientele'))}}" class="readMore button-CTA">Explore Further</a>
    <div class="BefittingBg" data-aos="fade-right" data-aos-duration="500">
@endif

    </div>
</section>