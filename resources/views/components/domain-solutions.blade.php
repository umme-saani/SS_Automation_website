<section class="industries-page">
    <div class="container">
        <div class="sol-circle-wrapper bigCircle has4Circle">
            @foreach ($domainSolutions as $domainSolution)
            <div class="svg-circleNew" href="#fancybox{{ $loop->index }}" data-fancybox="industries" rel="group">
                <div class="circle-content">
                    {{ $domainSolution->title }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@foreach ($domainSolutions as $domainSolution)
<div class="modal-team modal industry-wrapper" id="fancybox{{ $loop->index }}" style="display:none;">
    <div class="modal-dailog container p0">
        <div class="modal-content industriesPopup">
            <h3>{{ $domainSolution->title }}</h3>

            <div class="industries-list">
                {!! $domainSolution->solutions !!}
            </div>
            <div class="whiteBar"></div>
        </div>
    </div>
</div>
@endforeach