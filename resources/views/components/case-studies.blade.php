<section class="caseStudies">
    <div class="container">

        <div class="process-steps-wrapper">
            @foreach($case_studies as $case_study)
            <div class="process-step" href="#fancybox{{$loop->index}}" data-fancybox="caseStudies" rel="group">
                <span class="p-number">{{($loop->index < 9) ? '0':''}}{{ ($loop->index + 1) }}</span>
                <img src="{{ Voyager::image($case_study->icon) }}" alt="">
                <h3 class="p-name">{{$case_study->title}}</h3>
            </div>
            @endforeach

        </div>
    </div>
    <div class="BefittingBg2" data-aos="fade-right" data-aos-duration="500" >
        <img src="{{ URL::asset('assets/images/right-short-line-v1.svg') }}">
    </div>

</section>

@foreach($case_studies as $case_study)
<div class="modal-team modal case-studies-wrapper " id="fancybox{{$loop->index}}" style="display:none;">
    <div class="modal-dailog container p0">
        <div class="modal-content industriesPopup case-studiesPopup">

            <div class="product-section">
                <div class="productNumber">{{($loop->index < 9) ? '0':''}}{{ ($loop->index + 1) }}</div>
                <h2>{{$case_study->title}}</h2>
                <img src="{{ Voyager::image($case_study->image) }}" alt="" srcset="">
            </div>

            <div class="productDetails">
                @if($case_study->scope_of_work)
                <div class="boxSection">
                    <div class="product-textContent">
                        <h2>Scope of Work</h2>
                        {!! $case_study->scope_of_work !!}
                    </div>
                </div>
                @endif
                @if($case_study->solution)
                <div class="boxSection">
                    <div class="product-textContent">
                        <h2>Solution</h2>
                        {!! $case_study->solution !!}
                    </div>
                </div>
                @endif
                @if($case_study->highlights)
                <div class="boxSection">
                    <div class="product-textContent">
                        <h2>Highlights</h2>
                        {!! $case_study->highlights !!}
                    </div>
                </div>
                @endif
                @if($case_study->key_benefits)
                <div class="boxSection">
                    <div class="product-textContent">
                        <h2>Key Benefits</h2>
                        {!! $case_study->key_benefits !!}
                    </div>
                </div>
                @endif
            </div>
            <div class="whiteBar"></div>
        </div>
    </div>
</div>
@endforeach