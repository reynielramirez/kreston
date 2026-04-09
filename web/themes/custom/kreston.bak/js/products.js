(function ($, Drupal){

  $(document).ready(function() {

        let products_slider = $('#products-slider');

        products_slider.owlCarousel({
          loop:true,
          autoplay: true,
          margin:15,
          nav:true,
          navClass: ["owl-prev","owl-next"],
          navText: ["<i class='bi bi-chevron-left'></i>","<i class='bi bi-chevron-right'></i>"],
          dots: false,
          responsive:{
              0:{
                  items:1
              },
              600:{
                  items:3
              },
              1000:{
                  items:3
              }
          }
        });
  });

})(jQuery, Drupal);
