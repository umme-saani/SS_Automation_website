@extends('layouts.main')

@section('content')
<main>

    <section>
        <picture>
            <source media="(max-width: 540px)" srcset="{{ Voyager::image($product->mobile_banner) }}">
            <img src="{{ Voyager::image($product->desktop_banner) }}" alt="" title="">
        </picture>
    </section>

    <section class="topHeading">
        <div class="container">
            <h2 class="title" data-aos="fade-up" data-aos-duration="1500">{{strtok($product->title, " ")}} @if( strpos($product->title, ' ') )<span>{{ substr($product->title, strpos($product->title, ' ' )+1) }} </span> @endif </h2>
        </div>
    </section>

    @if($product->lb_content)
        {!! $product->lb_content !!}
    @endif

</main>		
@endsection