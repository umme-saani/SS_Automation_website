@php
$left_industries = '';
$industries_content = '';
$right_industries = '';
$mobile_industries = '';
$total_industries = $industries->count();
$loop = 0;
$animated_rings = '<div class="first-cril">
                            <img src="'.URL::asset('assets/images/circal1.png').'">
                        </div>
                        <div class="first-cril-1">
                            <img src="'.URL::asset('assets/images/circal2.png').'">
                        </div>
                        <div class="first-cril-2">
                            <img src="'.URL::asset('assets/images/circal3.png').'">
                        </div>';
foreach ($industries as $industry) {
    $industry_route = route('page',array('page' => $industry->slug ));
    $card_content = '<img src="'.Voyager::image($industry->icon).'">
                            <p>'.$industry->home_description.'</p>
                            <a href="'.$industry_route.'" class="darkButton-CTA">Explore Further</a>';
    $style = ($loop == 1) ? 'style="display: block;"' : '';
    $active = ($loop == 1) ? 'active' : '';
    $industries_content .= '<div class="TabPanelItem" id="'.$industry->slug.'" '.$style.'>
                            '.$card_content.'
                        </div>';
    
    $mobile_industries .= '<div class="item">
                    <div class="preferred-medial" data-aos="fade-top-zoom" data-aos-easing="linear"
                        data-aos-duration="500">
                        '.$animated_rings.'
                        <div class="first-cril-3">
                            <div class="TabPanel">
                                <div class="TabPanelItem">
                                    '.$card_content.'
                                </div>
                            </div>
                        </div>
                    </div>
                    <h3 data-aos="fade-right" data-aos-duration="500"><a href="'.$industry_route.'">'.$industry->title.'</a>
                    </h3>
                </div>';
    if($loop < $total_industries/2){
    $left_industries .= '<li data-aos="fade-left" data-aos-duration="300"><a href="'.$industry_route.'"
                            data-id="'.$industry->slug.'" class="'.$active.'">'.$industry->title.'</a></li>'; 
    }else{
        $right_industries .= '<li data-aos="fade-right" data-aos-duration="500"><a href="'.$industry_route.'"
                            data-id="'.$industry->slug.'">'.$industry->title.'</a></li>';
    }
    $loop++; 
}   
@endphp
<section class="industries">
    <div class="container">
        <h2 class="title" data-aos="fade-up" data-aos-duration="1500">
            We are the preferred choice of partners for leading industry leaders to provide
            <span>End to End customized and built to suit solutions</span>
        </h2>
        <div class="preferred">
            <!---Tab left -->
            @if(!empty($left_industries))
            <div class="preferred-item">
                <ul class="left-item tabsSystem">
                    {!! $left_industries !!}
                </ul>
            </div>
            @endif
            <!---Tab left End  -->

            <!---Tab middle  -->
            @if(!empty($industries_content))
            <div class="preferred-medial" data-aos="fade-top-zoom" data-aos-easing="linear"
                data-aos-duration="500">
                {!! $animated_rings !!}

                <div class="first-cril-3">
                    <div class="TabPanel">
                        {!! $industries_content !!}
                    </div>
                </div>
            </div>
            @endif
            <!---Tab middle  -->

            <!---Tab right  -->
            @if(!empty($right_industries))
            <div class="preferred-item">
                <ul class="right-item tabsSystem">
                    {!! $right_industries !!}
                </ul>
            </div>
            @endif
            <!---Tab right  -->
        </div>

        <!---Tab mobile  -->
        @if(!empty($mobile_industries))
        <div class="preferred-item">
            <div class="right-item tabsSystem owl-carousel mobaileslider">
                {!! $mobile_industries !!}

            </div>
        </div>
        @endif
        <!---Tab mobile  -->
    </div>
</section>