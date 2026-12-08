@if(!empty($teams))
<section class="our-team-member">
@foreach ($teams as $team)
@if($loop->odd)
<div class="msa">
@endif
    <div class="suresh-ms">
        <img src="{{ Voyager::image($team->image) }}">
        <div class="text">
            <div class="allteam-text">
                <div class="content">
                    <h4>{{$team->title}}</h4>
                    <h5>{{$team->designation}}</h5>
                </div>
            </div>
            <a href="#fancybox{{$loop->index}}" data-fancybox="modal" rel="group">EXPLORE FURTHER
                <div class="modal-team modal" id="fancybox{{$loop->index}}" style="display:none;">
                    <div class="modal-dailog">
                        <div class="modal-content">
                            <div class="team-image">
                                <img src="{{ Voyager::image($team->image) }}">
                            </div>
                            <div class="team-content">
                                <h3>{{$team->title}}</h3>
                                <h4>{{$team->designation}}</h4>
                                <p>{!! $team->description !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
@if($loop->even)
</div>
@endif
@endforeach
@if(($teams->count() % 2) == 1)
</div>
@endif
</section>
@endif