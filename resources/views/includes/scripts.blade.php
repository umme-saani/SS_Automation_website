<script>
    if ( navigator.serviceWorker ) {
        navigator.serviceWorker.register("{{ config('app.url') }}/sw.js")
            .then( function(reg){
                console.log('Service worker registration', reg);
            })
            .catch( function(err){
                console.error('Service Worker Error', err);
            });

        window.addEventListener('beforeinstallprompt', function (event) {
            var e = event;

            e.preventDefault();

            /*
                document.getElementById('some_id').onclick = function (e) {
                    e.prompt().then(function (result) {
                        if ( result.outcome === 'accepted' ) {
                            // do something
                        }
                    });
                }
            */
        });
    }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.2/dist/jquery.fancybox.min.js"  defer=""></script>
<script src="{{ URL::asset('assets/js/lib/aos.js') }}" defer=""></script>
<script src="{{ URL::asset('assets/js/lib/notify.js') }}" defer=""></script>
<script src="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/owl.carousel.js" defer=""></script>
<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://unpkg.com/tippy.js@6"></script>
<script src="{{ URL::asset('assets/build/custom.js') }}" defer=""></script>
<script>

    tippy('.tippy', {      
    animation: 'scale-extreme',
    theme: 'blue',
    placement:'right'
    });

</script>
@stack('footer')