@if($clients->count())
<div class="container clientele-animation">
    <div class="our">
        <ul>
            @foreach ($clients as $client)
            <li>
                <div class="clint-list-table">
                    <figcaption>
                        <img src="{{ Voyager::image($client->logo) }}" alt="{{ $client->title }}">
                    </figcaption>
                </div>
            </li>
            @endforeach
        </ul>
    </div>
</div>
@endif