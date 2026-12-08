<section class="products-page">
    <div class="container">
        @if(!empty($products))
        <div class="flexbox">
            <div class="productsPage-menu">
                <ul>
                    @foreach ($products as $product)

                    <li class="p-menu @if(!Str::contains($product->title, '<br>')) oneline-word @endif @if($loop->first) activatedMenu @endif ">
                        {{ $product->title }}
                    </li>
                    @endforeach
                </ul>
            </div>

            @foreach ($products as $product)
            <div class="productPage-container" @if(!$loop->first) style="display:none" @endif>
                <div class="productPage-img">
                    <img src="{{ Voyager::image($product->image) }}" alt="{{$product->title}}" srcset="">
                </div>
                <div class="productPage-content">
                    <h1>
                        {{$product->title}}
                    </h1>
                    <p class="para-small">{!! $product->description !!}
                    </p>
                    @if($product->slug)
                    <br>
                    <a href="{{route('product',array('product'=> $product->slug))}}" class="button-CTA">Explore Further</a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
    <div class="BefittingBg2  w100-products"  data-aos="fade-right" data-aos-duration="500">
        <img src="{{ URL::asset('assets/images/right-short-line-v1.svg') }}">
    </div>
</section>