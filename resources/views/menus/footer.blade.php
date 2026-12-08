    @php
    
        if (Voyager::translatable($items)) {
            $items = $items->load('translations');
        }
    
    @endphp
    
    @foreach ($items as $item)
    
        @php
    
            $originalItem = $item;
            if (Voyager::translatable($item)) {
                $item = $item->translate($options->locale);
            }
    
            $isActive = null;
            $styles = null;
            $icon = null;
            $hrefClass = $isParent = null;
    
            // Background Color or Color
            if (isset($options->color) && $options->color == true) {
                $styles = 'color:'.$item->color;
            }
            if (isset($options->background) && $options->background == true) {
                $styles = 'background-color:'.$item->color;
            }
    
            // Check if link is current
            if(url($item->link()) == url()->current()){
                $isActive = 'active';
            }
    
            // Set Icon
            if(isset($options->icon) && $options->icon == true){
                $icon = '<i class="' . $item->icon_class . '"></i>';
            }

            if(!$originalItem->parent_id){
                $isParent = 'header-link';
            }else{
                $hrefClass = 'hover-underline-animation';
            }
    
        @endphp
@if($loop->first && $originalItem->icon_class ==  'col-items')
<div class="industres ariya">
    <ul>
@elseif(!$loop->first && $originalItem->icon_class ==  'col-items')
        </ul>
</div>
<div class="industres ariya">
    <ul>
@endif
        <li class="{{ $isActive }} {{ $isParent }} {{$originalItem->icon_class}}">
            <a href="{{ ( $item->link() == '#' ) ? 'javascript:;' : url(config('app.url').$item->link()) }}" target="{{ $item->target }}" style="{{ $styles }}" class="{{ $hrefClass}}">
                {{ $item->title }}
            </a>
            @if(!$originalItem->children->isEmpty())
                <ul class="footer-menu">
                @include('menus.footer', ['items' => $originalItem->children, 'options' => $options])
                </ul>
            @endif
        </li>
@if($loop->last && $isParent)
    </div>
@endif
    @endforeach