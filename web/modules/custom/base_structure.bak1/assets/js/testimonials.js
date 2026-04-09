(function ($, Drupal){

    $(document).ready(function() {

        var testimonials_slider = $('#testimonials-slider');

        testimonials_slider.owlCarousel({
            autoplay: true,
            loop: true,
            autoplaySpeed: 300,
            navigation: true,
            singleItem: false,
            margin: 10,
            dots: true,
            nav: true,
            navClass: ["owl-prev","owl-next"],
            navText: ["<span> < </span>","<span> > </span>"],
            mouseDrag: true,
            responsiveClass: true,
            transitionStyle: "fade",
            responsive: {
                0: {items:1},
                768: {items:2},
                1050: {items:2},
            }
        });

    });

})(jQuery, Drupal);
