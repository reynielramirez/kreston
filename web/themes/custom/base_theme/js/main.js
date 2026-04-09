jQuery(function($) {'use strict';
    $.material.init();
    var URLactual = window.location;
    var url = URLactual.toString();
    var search;

    switch (drupalSettings.path.currentLanguage) {
        case "en":
            search="Search in the site..."; 
            break;
        default:
            search="Buscar en el sitio...";
    }

    //Initiat WOW JS
    new WOW().init();

    //goto top
    var offset = 200;
    $(window).scroll(function() {
        if ($(this).scrollTop() > offset) {
            $('.back-to-top').fadeIn(400);
        } else {
            $('.back-to-top').fadeOut(400);
        }
    });
    $('.back-to-top').click(function(event) {
        event.preventDefault();
        $('html, body').animate({
            scrollTop: 0
        }, 600);
        return false;
    });

    //images gallery
    $('.detalle .slide').owlCarousel({
        autoplay: true,
        loop: true,
        autoplaySpeed: 500,
        navigation: true,
        singleItem: false,
        margin: 10,
        dots: false,
        navText: ["<span> < </span>","<span> > </span>"],
        mouseDrag: true,
        responsiveClass: true,
        transitionStyle: "fade",
        responsive: {
            0: {items:1},
            960: {items:4}
        }
    });

    $("#page-header form input").attr("placeholder", search);

    let name = $(".contact-form #edit-field-nombre-wrapper label").text();
    let email = $(".contact-form #edit-field-email-wrapper label").text();
    let message = $(".contact-form #edit-message-wrapper label").text();

    $(".contact-form #edit-field-nombre-wrapper input").attr("placeholder",name+" *");
    $(".contact-form #edit-field-email-wrapper input").attr("placeholder",email+" *");
    $(".contact-form #edit-message-wrapper textarea").attr("placeholder",message+" *");

});
