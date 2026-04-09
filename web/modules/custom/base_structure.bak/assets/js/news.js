(function ($, Drupal){

  $(document).ready(function() {

      var news_slider = $('#news-slider');

      news_slider.owlCarousel({
          autoplay: true,
          loop: true,
          autoplaySpeed: 300,
          navigation: true,
          navClass: ["owl-prev","owl-next"],
          navText: ["<span><i class='bi bi-chevron-left'></i></span>", "<span><i class='bi bi-chevron-right'></i></span>"],
          singleItem: false,
          margin: 10,
          dots: false,
          mouseDrag: true,
          responsiveClass: true,
          transitionStyle: "fade",
          responsive: {
              0: {items:1},
              768: {items:2},
              1050: {items:3},
          }
      });

  });

})(jQuery, Drupal);
