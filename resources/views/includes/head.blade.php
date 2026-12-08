<meta charset="utf-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
@if(config('app.env') !== 'production')
<meta name="robots" content="noindex">
@endif

@if(in_array(config('app.env'), ['production']))
<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
@endif
<!-- IMPORTANT -->
<!-- Change this value -->
<!--
    Needed for name resolution when providing relative paths.
    Uncomment if required to solve rewritten path
-->
<!-- <base href="/new-project-template/" /> -->
<!-- Retina iPhone --> 
<link rel="apple-touch-icon" sizes="114x114" href="{{ URL::asset('assets/images/pwa/114.png')}}" />
<link rel="apple-touch-icon" sizes="180x180" href="{{ URL::asset('assets/images/pwa/180.png')}}" />
<!-- Standard iPad --> 
<link rel="apple-touch-icon" sizes="72x72" href="{{ URL::asset('assets/images/pwa/72.png')}}" />
<!-- Retina iPad --> 
<link rel="apple-touch-icon" sizes="144x144" href="{{ URL::asset('assets/images/pwa/144.png')}}" />
<link rel="apple-touch-icon" sizes="152x152" href="{{ URL::asset('assets/images/pwa/152.png')}}" />
<link rel="apple-touch-icon" href="{{ URL::asset('assets/images/pwa/512.png')}}" />

<link rel="icon" href="{{ URL::asset('assets/images/favicon.ico') }} " type="image/x-icon" />
<link rel="shortcut icon" href="{{ URL::asset('assets/images/favicon.ico')}} " type="image/x-icon" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.2/dist/jquery.fancybox.min.css">
<link rel="stylesheet" href="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/assets/owl.carousel.min.css"/>
<link rel="stylesheet" href="https://unpkg.com/tippy.js@6/animations/scale-extreme.css">
<link rel="stylesheet" href="{{ URL::asset('assets/css/aos.css') }}">
<link rel="stylesheet" type="text/css" href="{{ URL::asset('assets/css/style.css') }}" media="all" />

<!-- MANIFEST FILE FOR PWA -->
<link rel="manifest" href="{{ URL::asset('manifest.json')}}">
<!-- THEME Color -->
<!--
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="msapplication-TileImage" content="ms-icon-144x144.png">-->
<meta name="theme-color" content="#2f1896">
<link rel="canonical" href="{{ url()->current() }}" />
{!! SEO::generate() !!}
@production
{!! setting('site.google_analytics') !!}
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-Q1EP3VM082"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-Q1EP3VM082');
</script>
@endproduction
