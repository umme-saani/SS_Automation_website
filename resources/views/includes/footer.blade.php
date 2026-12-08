<footer>
    {{--<div class="fooetr-main">
        <div class="industres ariya">
            <ul>
                <li><a href="#">Industries</a> 
                   <ul class="footer-menu">
                   <li><a href="#" class="hover-underline-animation"> Automotive</a></li>
                   <li><a href="#" class="hover-underline-animation"> Industrial</a></li>
                   <li><a href="#" class="hover-underline-animation"> Off Highway</a></li>
                   <li><a href="#" class="hover-underline-animation"> Energy</a></li>
                   <li><a href="#" class="hover-underline-animation"> Fmcg</a></li>
                   <li><a href="#" class="hover-underline-animation"> PHARMACEUTICALS</a></li>
                   <li><a href="#" class="hover-underline-animation"> Aerospace</a></li>
                   <li><a href="#" class="hover-underline-animation"> Life Sciences</a></li>
               </ul>
               </li>
           </ul>
        </div>
        <div class="our-offer industres">
            <ul>
                <li><a href="#">our offerings</a>
                   <ul class="footer-menu">
                       <li><a href="#" class="hover-underline-animation"> Products</a></li>
                       <li><a href="#" class="hover-underline-animation"> Turnkey Solutions </a></li>
                       <li><a href="#" class="hover-underline-animation"> services </a></li>
                   </ul>
               </li>
                <li class="aboutForMobile onlymobileshow">
                   <a href="#">About Us</a>
                   <ul class="footer-menu">
                       <li><a href="#" class="hover-underline-animation"> The Company</a></li>
                       <li><a href="our-team.html" class="hover-underline-animation"> The Team </a></li>
                       <li><a href="#" class="hover-underline-animation"> Awards & Recognition </a></li>
                       <li><a href="#" class="hover-underline-animation">Media </a></li>
                   </ul>
                </li>
                <li><a href="#">Our Technologies</a></li>
                <li><a href="#">Our Clientele</a></li>
                <li><a href="#">our Blog</a></li>               
            </ul>  
        </div>
        <div class="about industres">
           <div class="aboutForMobile onlymobilehide">
               <ul>
                   <li><a href="#">About Us</a>
                       <ul class="footer-menu">
                           <li><a href="#" class="hover-underline-animation"> The Company</a></li>
                           <li><a href="#" class="hover-underline-animation"> The Team </a></li>
                           <li><a href="#" class="hover-underline-animation"> Awards & Recognition </a></li>
                           <li><a href="#" class="hover-underline-animation">Media </a></li>
                       </ul>
                   </li>
                   <li><a href="#">Testimonials</a></li>
                   <li><a href="#">Geo Presence</a></li>                    
               </ul> 
           </div> 
        </div>
        <div class="contact industres">
            <h3>contact</h3>
            <p>#1 and 2, SY. No 46, 12th cross, 
               2nd Stage, 4th Phase, Peenya 
               Area, Bengaluru 560058, INDIA
               </p>
               <ul class="phone ">
                   <li><a href="tel: +080 46650000">080 46650000</a></li>
                   <li><a href="info@ssautomation">info@ssautomation</a></li>
               </ul>
               <div class="socal">
                  <ul class="socil-mediya">
                      <li><a href="#"><i class="fa fa-youtube" aria-hidden="true"></i></a></li>
                      <li><a href="#"><i class="fa fa-linkedin-square" aria-hidden="true"></i></a></li>
                  </ul>
                  <div class="footer-logo">
                      <a href="#">ISO 9001:2015 || TUV INDIA</a>
                      <img src="{{ URL::asset('assets/images/footerlogo.png') }}"></div>
               </div>
        </div>
    </div>--}}
    <div class="fooetr-main">
        {{ render_voyager_menu('main_menu', 'menus.footer') }}
        <div class="contact industres">
            <h3>contact</h3>
            {!!setting('site.footer_address')!!}
               <ul class="phone ">
                   <li><a href="tel: {{setting('site.footer_contact')}}">{{setting('site.footer_contact')}}</a></li>
                   <li><a href="mailto:{{setting('site.footer_email')}}">{{setting('site.footer_email')}}</a></li>
               </ul>
               <div class="socal">
                  <ul class="socil-mediya">
                      <li><a href="{{setting('site.social_youtube')}}" target="_blank"><i class="fa fa-youtube" aria-hidden="true"></i></a></li>
                      <li><a href="{{setting('site.social_linkedin')}}" target="_blank"><i class="fa fa-linkedin-square" aria-hidden="true"></i></a></li>
                  </ul>
                  <div class="footer-logo">
                      <a href="#">ISO 9001:2015 || TUV INDIA</a>
                      <img src="{{ URL::asset('assets/images/footerlogo.png')}}"></div>
               </div>
        </div>
    </div>
    <div class="copy-right">
        <img src="{{ Voyager::image(setting('site.footer_logo')) }}">
        <p>{!! setting('site.footer_copyright') !!}</p>
    </div>
</footer>