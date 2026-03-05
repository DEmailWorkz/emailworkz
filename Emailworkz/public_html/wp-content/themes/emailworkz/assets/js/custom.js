jQuery(document).ready(function () {
  jQuery('#navigation nav').slimNav_sk78();
  jQuery('#nav-icon0').click(function () {
    jQuery(this).toggleClass('open');
  });

});
jQuery(document).ready(function () {

  var owl = jQuery('.owl-carousel');
  owl.owlCarousel({
    animateOut: 'fadeOut',
    autoPlay: 5000, //Set AutoPlay to 5 seconds

    items: 1,
    itemsMobile: [568, 1],
    itemsTablet: [768, 1],
    itemsTablet: [1024, 1],
    // navigation:true,
    // navigationText: ["<i class='fas fa-caret-left'></i>", "<i class='fas fa-caret-right'></i>"],
    loop: true,
    autoplay: true,
    autoplayTimeout: 1000,
    autoplayHoverPause: true
  });
});


jQuery(document).ready(function () {
  jQuery(".step-menu a").click(function (event) {
    event.preventDefault();
    jQuery(this).parent().addClass("current");
    jQuery(this).parent().siblings().removeClass("current");
    var tab = jQuery(this).attr("href");
    jQuery(".tab_view").not(tab).css("display", "none");
    jQuery(tab).fadeIn();
  });
}); //]]>  


jQuery('.step-menu li').click(function () {
  jQuery('.current').removeClass('current')
  jQuery('.complete').removeClass('complete')
  jQuery(this).addClass('current')
  jQuery(this).prevAll().addClass('complete')
})