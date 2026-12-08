<ul class="breadcrumbs-block wrap-clear">
    <li><a href="{{url('/')}}">Home</a></li>
    @if(!empty(bread_crumbs()))
    
    @foreach(bread_crumbs() as $crumb => $value)
    
    @if(array_key_exists('active', $value) == FALSE)
    <li>
        <a href="">{{$value['parent'][0]['title']}} </a>
        <ul class="subBredcrums">
            @foreach($value['child'] as $child)
            <li><a href="{{$child['parameters']->page}} ">{{$child['title']}} </a></li>
            @endforeach
        </ul>    
    </li>
    @else
    <li class="active"><a href="">{{$value['active'][0]['title']}} </a></li>
    @endif
    @endforeach
    @else
    <?php
    $url = Request::segment(1);
    ?>
    <li><a href="{{$url}}">{{$url}}</a></li>
    @endif
</ul>


