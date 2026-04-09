(function ($, Drupal){
    
    $(document).ready(function() { 
         
        var partners_slider = $('#partners-slider');
         
        partners_slider.owlCarousel({
            autoplay: true,
            loop: true,
            autoplaySpeed: 300,
            navigation: false,
            singleItem: false,
            margin: 30,
            dots: false,
            mouseDrag: true,
            responsiveClass: true,
            transitionStyle: "fade",
            responsive: {
                0: {items:1},
                768: {items:3},
                1050: {items:5},
            }
        });	

    });
     
})(jQuery, Drupal);