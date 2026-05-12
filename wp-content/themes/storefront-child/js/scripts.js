jQuery(document).ready(function () {
    jQuery(".header-slider").slick({
        dots: false,
        autoplay: true,
        infinite: true,
        speed: 300,
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        adaptiveHeight: true,
    });
    jQuery(".home-section-3").slick({
        dots: false,
        autoplay: true,
        infinite: true,
        speed: 300,
        slidesToShow: 5,
        slidesToScroll: 1,
        arrows: false,
        responsive: [{
            breakpoint: 991,
            settings: {
                slidesToShow: 4,
                slidesToScroll: 1,
                infinite: true,
            },
        },
        {
            breakpoint: 768,
            settings: {
                slidesToShow: 2,
                slidesToScroll: 1,
                infinite: true,
            },
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
                slidesToScroll: 1,
                infinite: true,
            },
        },
        ],
    });




    // Toggle to show register form
    jQuery('#signup-btn').click(function () {
        jQuery('.custome-acc-login').hide();
        jQuery('.custome-acc-reg').show();

        // Add active class to signup button, remove from login button
        jQuery('#signup-btn').addClass('active-btn');
        jQuery('#login-btn').removeClass('active-btn');

    });

    // Toggle to show login form
    jQuery('#login-btn').click(function () {
        jQuery('.custome-acc-login').show();
        jQuery('.custome-acc-reg').hide();


        // Add active class to login button, remove from signup button
        jQuery('#login-btn').addClass('active-btn');
        jQuery('#signup-btn').removeClass('active-btn');
    });








    jQuery(".home-section-2-left").slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        infinite: true,
        speed: 300,
        arrows: false,
        asNavFor: '.home-section-2-right',
        arrows: false,
    });
    jQuery(".home-section-2-right").slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        infinite: true,
        speed: 300,
        asNavFor: '.home-section-2-left',
        dots: false,
        arrows: false,
    });




        jQuery(".service-sliderssss").slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay:true,
        infinite: true,
        speed: 300,
        arrows: true,
    });
  



    jQuery('.search-toggle').addClass('closed');

    jQuery('.search-toggle .search-icon').click(function (e) {
        if (jQuery('.search-toggle').hasClass('closed')) {
            jQuery('.search-toggle').removeClass('closed').addClass('opened');
            jQuery('.search-toggle, .search-container').addClass('opened');
            jQuery('#search-terms').focus();
        } else {
            jQuery('.search-toggle').removeClass('opened').addClass('closed');
            jQuery('.search-toggle, .search-container').removeClass('opened');
        }
    });

});