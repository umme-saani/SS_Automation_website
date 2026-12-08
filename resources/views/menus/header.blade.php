<ul>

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
            $isParent = null;
    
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
            }
    
        @endphp

        <li class="{{ $isActive }} {{ $isParent }}">
            <a href="{{ ( $item->link() == '#' ) ? 'javascript:;' : url(config('app.url').$item->link()) }}" target="{{ $item->target }}" style="{{ $styles }}">
                @if($isParent)
                <h4>{{ $item->title }}</h4>
                @else
                {{ $item->title }}
                @endif
            </a>
            @if(!$originalItem->children->isEmpty())
                <div class="sabsub-menu">
                @include('menus.header', ['items' => $originalItem->children, 'options' => $options])
                </div>
            @endif
        </li>
    @endforeach
    
    </ul>
    