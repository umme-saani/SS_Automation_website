<section class="getInTouch-popup">
    <div class="gate get-in-touch-cta-close">
        <a href="javascript:;" class="btan">X<br>CLOSE</a>
    </div>
    <h2>Get in touch</h2>
    <form name="get_in_touch" action="{{route('form.store')}}" method="post">
    <div class="getInTouch-form">
        <input type="text" name="first_name" placeholder="First Name" class="name required">
        <input type="text" name="last_name" placeholder="Last Name" class="name required">
        <input type="email" name="email" placeholder="Email" class="email required">
        <input type="text" name="phone" placeholder="Phone" class="mobile required">
        <input type="text" name="address" placeholder="Address"  class="adddress">
        <input type="hidden" name="page_url" value="{{Request::url()}}">
        <textarea name="message" cols="30" rows="10" placeholder="Message" class="message required"></textarea>
        @csrf
        <button type="submit" class="button-CTA">Submit</button>
    </div>
    </form>

    <img class="Gearliver1 aos-init aos-animate" data-aos="fade-right" src="{{ URL::asset('assets/images/gear1.png') }}" alt="">

    <img class="Gearliver3 aos-init aos-animate" src="{{ URL::asset('assets/images/gear3.png') }}" alt="">

</section>

@push('footer')
<!-- Scripts -->
<script src="{{ asset('assets/js/custom/form.js')}}"></script>
@endpush