jQuery(window).on('load', function () {
  //Preloader
  setTimeout(function () {
    jQuery('body').addClass('loaded');
  }, 100);
});


$('.slider').on('initialized.owl.carousel changed.owl.carousel', function (e) {}).owlCarousel({
  items: 1,
  loop: true,
  autoplay: true,
  autoplayTimeout: 7000,
  autoplaySpeed: 1000,
  margin: 0,
  nav: false,
  dots: true,
});

$('.testimonial').on('initialized.owl.carousel changed.owl.carousel', function (e) {}).owlCarousel({
  items: 1,
  margin: 0,
  nav: false,
  dots: true,
  animateIn: 'fadeIn',
  animateOut: 'fadeOut',
  loop: true,
  autoplay: true,
  autoplayTimeout: 9000,
  autoplaySpeed: 10000,


});
jQuery('.listOrderslider').on('initialized.owl.carousel changed.owl.carousel', function (e) {}).owlCarousel({
  items: 1,
  loop: true,
  margin: 0,
  nav: false,
  dots: true

});
jQuery('.listOrderslider2').on('initialized.owl.carousel changed.owl.carousel', function (e) {}).owlCarousel({
  items: 1,
  loop: true,
  autoplay: true,
  autoplayTimeout: 7000,
  autoplaySpeed: 1000,
  margin: 0,
  nav: false,
  dots: true,
});
jQuery('.all-clients').on('initialized.owl.carousel changed.owl.carousel', function (e) {}).owlCarousel({
  items: 1,
  loop: true,
  autoplay: true,
  autoplayTimeout: 7000,
  autoplaySpeed: 1000,
  margin: 0,
  nav: false,
  dots: true,


});
jQuery('.all-clients2').on('initialized.owl.carousel changed.owl.carousel', function (e) {}).owlCarousel({
  items: 1,
  loop: true,
  autoplay: true,
  autoplayTimeout: 7000,
  autoplaySpeed: 1000,
  margin: 0,
  nav: false,
  dots: true,


});

//AOS animation
AOS.init({
  disable: 'mobile'
});
window.addEventListener('load', AOS.refresh);

//////////////////////////////////////////////////////////////////////////
jQuery('.tabsSystem li a').on('mouseover', function () {
  var id = jQuery(this).attr("data-id");
  jQuery('.TabPanelItem').css('display', 'none');
  jQuery('#' + id).css('display', 'block');
  jQuery('.tabsSystem li a').removeClass('active');
  jQuery(this).addClass('active');
});

$('.mobaileslider').owlCarousel({
  loop: true,
  margin: 10,
  nav: true,
  items: 1,
  autoplay: true,
  autoplayTimeout: 7000,
  autoplaySpeed: 1000,
});
/////////////////////////////////////
//$('.header-link').on('click', function(){
//$(this).addClass('active').siblings().removeClass('active');
//});


$('.header-link').on('click', function () {
  $(this).toggleClass('active').siblings().removeClass('active');
});
///////////////////////////////
$('.menuhumbrger').on('click', function () {
  $(".menuCustom").slideToggle("slow", function () {
    $('.menuCustom').show('open');
    $('body').css("overflow","hidden");
    

  });
});

$('.menuCustom a.close, .sabsub-menu ul li a').on("click", function () {
  $(".menuCustom").slideUp("slow", function () {
    $('.menuCustom').hide();
    $('body').css("overflow","scroll");
  });
});




$(".get-in-touch-cta a").click(function () {
  $(".getInTouch-popup").css('display', 'block');
  $(".getInTouch-popup").removeClass('slideClose');
  $("body").css("overflow", "hidden")
});
$(".get-in-touch-cta-close a").click(function () {
  $(".getInTouch-popup").addClass('slideClose');
  setTimeout(function () {
    $(".getInTouch-popup").css('display', 'none');
  }, 500);

  $("body").css("overflow", "auto")
});
///////////////////////////////////////////////
jQuery(document).ready(function () {
  $('[data-fancybox="modal"]').fancybox({
    buttons: ["slideShow", "zoom", "close"],
    loop: false,
    protect: true
  });


  $('[data-fancybox="industries"]').fancybox({
    infobar: false,
    buttons: false,
    btnTpl: {

      // Arrows
      arrowLeft: '<button data-fancybox-prev class="fancybox-button fancybox-button--arrow_left industry-prev" title="{{PREV}}">' +
        '<div>PREVIOUS</div>' +
        "</button>",

      arrowRight: '<button data-fancybox-next class="fancybox-button fancybox-button--arrow_right industry-next" title="{{NEXT}}">' +
        '<div>NEXT</div>' +
        "</button>",


    }
  });


  $('[data-fancybox="milestones"]').fancybox({
    infobar: false,
    buttons: false,
    btnTpl: {

      arrowLeft: '<button data-fancybox-prev class="fancybox-button fancybox-button--arrow_left hidden industry-prev" title="{{PREV}}">' +
        '<div>PREVIOUS</div>' +
        "</button>",

      arrowRight: '<button data-fancybox-next class="fancybox-button fancybox-button--arrow_right hidden industry-next" title="{{NEXT}}">' +
        '<div>NEXT</div>' +
        "</button>",

    }
  });


  // $('.timeline .small-Circle').on('click', function (e) {
  //   setTimeout(function() {


  //   var popUpWindow = $(window).height();
  //   console.log(popUpWindow);
  //   var popUpHeight = $('.modal-team').innerHeight();
  //   $('.modal-team').css('height',popUpHeight + 50);
  //   console.log(popUpHeight);
  //   var diffHeight = popUpWindow - popUpHeight;
  //   console.log(diffHeight);
  //   var positionNavbar = diffHeight / 2;
  //   console.log(positionNavbar);

  //   var finalPositionNavbar = positionNavbar ;
  //   console.log(finalPositionNavbar);
  //   $('.industry-prev').css('bottom', finalPositionNavbar);
  //   $('.industry-next').css('bottom', finalPositionNavbar);
 
  // }, 500);

  // });

  // $('.svg-circleNew').on('click', function (e) {
  //   var popUpWindow = $(window).height();

  //   var popUpHeight = $('.modal-team').height();

  //   var diffHeight = popUpWindow - popUpHeight;

  //   var positionNavbar = diffHeight / 2;


  //   var finalPositionNavbar = positionNavbar - 30;
  //   setTimeout(function () {
  //     $('.industry-prev').css('bottom', finalPositionNavbar);
  //     $('.industry-next').css('bottom', finalPositionNavbar);
  //   }, 100);

  // });
  $('.youtubevideo').click(function(){
    // alert('sdf');
    //console.log($(this).find('.block-image').width() , $(this).find('.block-image').height() );
    var iframe_height = $(this).find('.block-image').height();
    var iframe_width = $(this).find('.block-image').width();
    //var youtube_url = $(this).find('.block-embed-youtube iframe').attr('src');

    $(this).find(".block-image").hide();       
    $(this).find('.block-embed-youtube iframe').attr('width',iframe_width);
    $(this).find('.block-embed-youtube iframe').attr('height',iframe_height);
    $(this).find('.block-embed-youtube').fadeIn();
    $(this).find('.block-embed-youtube iframe')[0].src += "&autoplay=1";
  });

});

// Products Page

$('.p-menu').on('click', function (e) {
  var indexli = $(".p-menu").index(this);
  $(".p-menu").removeClass('activatedMenu')
  $(this).addClass('activatedMenu')
  $('.productPage-container').hide();
  $(".productPage-container:eq(" + indexli + ")").fadeIn(500);

});

$(window).scroll(function(event){

  if ($(document).scrollTop() > 50){
     $('header').addClass('fixedHeader');
     $('.hamburger-menu').addClass('fixedMenu');
     $('.get-in-touch-cta').addClass('fixedGetIn');
  } else if($(document).scrollTop() < 50){
   $('header').removeClass('fixedHeader');
   $('.hamburger-menu').removeClass('fixedMenu');
   $('.get-in-touch-cta').removeClass('fixedGetIn');
  }

});

$('.youtubevideo ').on('click', function () {
  $(this).children('figure').css( "display", "none" );
  });
