<section class="fully-automated-wrapper">
    @foreach ($turnkeySolutions as $turnkeySolution)
    <div class="fullySemi-content-wrap">
        <div class="container">
            <div class="solutions-fully-semi">
                <!-- /wp:core-embed/youtube -->
                <div class="media-wrapper  @if($turnkeySolution->video_url)youtubevideo @endif">
                    <figure class="block-image size-large">
                        <img src="{{ Voyager::image($turnkeySolution->image) }}" alt="" srcset="">
                    </figure>
                    @if($turnkeySolution->video_url)
                    @php
                        $video_id = explode('v=', $turnkeySolution->video_url);  
                    @endphp
                    <figure class="block-embed-youtube block-embed is-type-video is-provider-youtube embed-aspect-4-3 has-aspect-ratio">
                            <iframe width="100%" height="600px" src="https://www.youtube.com/embed/{{ $video_id[1] }}?feature=oembed" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                            </iframe>
                    </figure>
                    @endif
                </div>
                <!-- /wp:core-embed/youtube -->
                <div class="heading-wrap head-0{{$loop->index + 1}}">
                    <h1 class="sol-headings">{{$turnkeySolution->title}}</h1>
                    <p class="para-small">{!! $turnkeySolution->description !!}</p>
                </div>

            </div>
            {!! $turnkeySolution->lb_content !!}
        </div>
    </div>
    @endforeach
</section>