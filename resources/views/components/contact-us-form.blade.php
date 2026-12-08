<section class="get-in-touch">
    <div class="container flex-box">
        <div class="git-content">
            <h2>Get in<br>touch</h2>
            <p>Connect with us for <br>any enquiry</p>
        </div>
        <div class="git-form">
            <form name="contact_us" action="{{route('form.store')}}" method="post">
            <div class="git-form-wrap">
                <input type="text" name="first_name" placeholder="First Name" class="name required">
                <input type="text" name="last_name" placeholder="Last Name" class="name required">
                <input type="email" name="email" placeholder="Email" class="email required">
                <input type="text" name="phone" placeholder="Phone" class="mobile required">
                <input type="text" name="subject" placeholder="Subject">
                <textarea name="message" cols="30" rows="10" placeholder="Message"></textarea>
                <div class="smallCircle-wrap">
                    <input type="hidden" name="page_url" value="contact us">
                    @csrf
                    <button type="submit" class="button-CTA">Submit</button>
                </div>
            </div>
            </form>
        </div>
    </div>
</section>