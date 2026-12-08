@extends('layouts.main')

@section('content')

<main>

    <section>
        <picture>
            <source media="(max-width: 540px)" srcset="{{ Voyager::image($page->mobile_image) }}">
            <img src="{{ Voyager::image($page->image) }}" alt="" title="">
        </picture>
    </section>

    <div class="container">
        @include('includes.bread-crumbs')
    </div>

    <section class="topHeading">
        <div class="container">
            <h2 class="title" data-aos="fade-up" data-aos-duration="1500">{{strtok($page->title, " ")}} @if( strpos($page->title, ' ') )<span>{{ substr($page->title, strpos($page->title, ' ' )+1) }} </span> </h2> @endif
            @if(!empty($page->excerpt))
            <div class="para-small-cms">
                {!! $page->excerpt !!}
            </div>
            @endif
        </div>
    </section>


    

    {!! $page->lb_content !!}

    @if(!empty($page_blocks))
        {!! $page_blocks !!}
    @endif

    @if($page->turnkey_solutions->count())
        <x-turnkey-solutions :turnkey_solutions="$page->turnkey_solutions" />
    @endif

    @if($page->domain_solutions->count())
    <x-domain-solutions :domain_solutions="$page->domain_solutions" />
    @endif

</main>
		
@endsection