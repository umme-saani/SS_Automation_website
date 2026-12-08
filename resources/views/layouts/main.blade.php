<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang="en"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang="en"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang="en"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="en"> <!--<![endif]-->
<head>
	@include('includes.head')
</head>
<body class="{{ bodyClass() }} {{ $bodyClass ?? '' }}">
	@include('includes.header')

	<main class="wrapper">
		@yield('content')
		<x-get-in-touch />
	</main>
	@include('includes.footer')
    @include('includes.scripts')
</body>
</html>