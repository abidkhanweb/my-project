$(document).ready(function() {
    var height = $(window).height();
    $(".sec1").height(height);
    $(".video-hero").height(height);
    // Check if the URL contains the specific fragment identifier
    if (window.location.href.indexOf("#about_aaradhya_avaan") > -1) {
        // Get the element with the ID "luxury-section"
        var aboutSection = $("#about-aaradhya-avaan");

        // Check if the element exists
        if (aboutSection.length) {
            // Calculate the offset position of the section and subtract 50 pixels
            var offsetPosition = aboutSection.offset().top - 100; // Adjust the value as needed
            // Scroll the viewport to the calculated offset position with smooth animation
            $('html, body').animate({
                scrollTop: offsetPosition
            }, 'slow');
        }
    }
    // Check if the URL contains the specific fragment identifier
    else if (window.location.href.indexOf("#configuration") > -1) {
        // Get the element with the ID "luxury-section"
        var configurationSection = $("#configuration");

        // Check if the element exists
        if (configurationSection.length) {
            // Calculate the offset position of the section and subtract 50 pixels
            var offsetPosition121111 = configurationSection.offset().top - 105; // Adjust the value as needed

            // Scroll the viewport to the calculated offset position with smooth animation
            $('html, body').animate({
                scrollTop: offsetPosition121111
            }, 'slow');
        }
    }
    else if (window.location.href.indexOf("#download_brochure") > -1) {
        // Get the element with the ID "luxury-section"
        var configurationSection = $("#configuration");

        // Check if the element exists
        if (configurationSection.length) {
            // Calculate the offset position of the section and subtract 50 pixels
            var offsetPosition12 = configurationSection.offset().top - 100; // Adjust the value as needed

            // Scroll the viewport to the calculated offset position with smooth animation
            $('html, body').animate({
                scrollTop: offsetPosition12
            }, 'slow');
        }
    }
    else if (window.location.href.indexOf("#360_view") > -1) {
        // Get the element with the ID "luxury-section"
        var Section = $("#experience-section");

        // Check if the element exists
        if (Section.length) {
            // Calculate the offset position of the section and subtract 50 pixels
            var offsetPosition22 = Section.offset().top - 80; // Adjust the value as needed

            // Scroll the viewport to the calculated offset position with smooth animation
            $('html, body').animate({
                scrollTop: offsetPosition22
            }, 'slow');
        }
    }
    else if (window.location.href.indexOf("#location") > -1) {
        // Get the element with the ID "luxury-section"
        var Section1 = $("#wellbeing-section");

        // Check if the element exists
        if (Section1.length) {
            // Calculate the offset position of the section and subtract 50 pixels
            var offsetPosition221 = Section1.offset().top - 180; // Adjust the value as needed

            // Scroll the viewport to the calculated offset position with smooth animation
            $('html, body').animate({
                scrollTop: offsetPosition221
            }, 'slow');
        }
    }
    else if (window.location.href.indexOf("#amenities") > -1) {
        // Get the element with the ID "luxury-section"
        var Section2 = $("#collaboration-section");

        // Check if the element exists
        if (Section2.length) {
            // Calculate the offset position of the section and subtract 50 pixels
            var offsetPosition2211 = Section2.offset().top - 40; // Adjust the value as needed

            // Scroll the viewport to the calculated offset position with smooth animation
            $('html, body').animate({
                scrollTop: offsetPosition2211
            }, 'slow');
        }
    }
    
    // Check if the URL needs to be modified
    // if (window.location.hash) {
    //     // Remove URL parameters
    //     var urlWithoutParams = window.location.protocol + "//" + window.location.host + window.location.pathname;

    //     // Remove URL fragment
    //     var urlWithoutFragment = urlWithoutParams.split('#')[0];

    //     // Redirect to the modified URL
    //     window.location.href = urlWithoutFragment;
    // }

    $('#home-banner').owlCarousel({
        autoplay: true,
        autoplayHoverPause: false,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        loop: true,
        dots: true,
        nav: true,
        navText: ["<img src='assets/images/leftarrow.svg'>", "<img src='assets/images/rightarrow.svg'>"],
        items: 1,

    });
    $('#home-banner-res').owlCarousel({
        autoplay: true,
        autoplayHoverPause: false,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        loop: true,
        dots: true,
        nav: true,
        navText: ["<img src='assets/images/leftarrow.svg'>", "<img src='assets/images/rightarrow.svg'>"],
        items: 1,

    });
    $('#collaboration-mob-slide').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        loop: true,
        dots: true,
        nav: true,
        navText: ["<img src='assets/images/left.svg'>", "<img src='assets/images/right.svg'>"],
        items: 2,

    });
    $('#sunrise-slide').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        loop: true,
        dots: true,
        nav: true,
        navText: ["<img src='assets/images/leftarrow.svg'>", "<img src='assets/images/rightarrow.svg'>"],
        items: 1,

    });

    $('#sunrise-slide1').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        loop: true,
        dots: true,
        nav: false,
        navText: ["<img src='assets/images/leftarrow.svg'>", "<img src='assets/images/rightarrow.svg'>"],
        items: 1,
    });
    $('#sunrise-slide15').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        loop: true,
        dots: true,
        nav: false,
        navText: ["<img src='assets/images/leftarrow.svg'>", "<img src='assets/images/rightarrow.svg'>"],
        items: 1,
    });

    $('#sunrise-slide14').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        loop: true,
        dots: true,
        nav: false,
        navText: ["<img src='assets/images/leftarrow.svg'>", "<img src='assets/images/rightarrow.svg'>"],
        items: 1,
    });

    $('#sunrise-mob-slide').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        // stagePadding: 80,
        loop: true,
        dots: true,
        nav: true,
        navText: ["<img src='assets/images/leftarrow.svg'>", "<img src='assets/images/rightarrow.svg'>"],
        items: 1,
    });

    $('#mob-sunrise-slide15').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        loop: true,
        dots: true,
        nav: false,
        navText: ["<img src='assets/images/leftarrow.svg'>", "<img src='assets/images/rightarrow.svg'>"],
        items: 1,
    });

    $('#mob-sunrise-slide11').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        loop: true,
        dots: true,
        nav: false,
        navText: ["<img src='assets/images/leftarrow.svg'>", "<img src='assets/images/rightarrow.svg'>"],
        items: 1,
    });

    $('#mob-sunrise-slide14').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        loop: true,
        dots: true,
        nav: false,
        navText: ["<img src='assets/images/leftarrow.svg'>", "<img src='assets/images/rightarrow.svg'>"],
        items: 1,
    });

    $('#wave-slide').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        loop: false,
        dots: true,
        nav: true,
        navText: ["<img src='assets/images/leftarrow.svg'>", "<img src='assets/images/rightarrow.svg'>"],
        items: 1,
    });
    $('#wave-mob-slide').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        // stagePadding: 80,
        loop: true,
        dots: true,
        nav: true,
        navText: ["<img src='assets/images/leftarrow.svg'>", "<img src='assets/images/rightarrow.svg'>"],
        items: 1,
    });

    var owl = $('#wellbeing-slide');
    owl.owlCarousel({
        autoplay: true,
        items: 1,
        loop: true,
        stagePadding: 200, // Adjust the value as per your requirement
        padding: 0,
        nav: true,
        navText: ["<img src='assets/images/left.svg' class='resp-arrow'>", "<img src='assets/images/right.svg'  class='resp-arrow'>"],
    });

    var owl = $('#wellbeing-mob-slide');
    owl.owlCarousel({
        autoplay: true,
        items: 1,
        loop: true,
        stagePadding: 30, // Adjust the value as per your requirement
        padding: 0,
        nav: true,
        navText: ["<img src='assets/images/left.svg' class='resp-arrow'>", "<img src='assets/images/right.svg'  class='resp-arrow'>"],
    });

    $('#mob-story-slider').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        // stagePadding: 30,
        loop: true,
        dots: true,
        nav: true,
        navText: ["<img src='assets/images/left.svg'>", "<img src='assets/images/right.svg'>"],
        items: 2,
    });
    $('#luxury-mob-slider').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        loop: true,
        dots: true,
        nav: true,
        navText: ["<img src='assets/images/left.svg'>", "<img src='assets/images/right.svg'>"],
        items: 2,
    });
    $('#luxury-mob-slider-2').owlCarousel({
        autoplay: true,
        autoplayHoverPause: true,
        autoplayTimeout: 3000,
        margin: 0,
        ltr: true,
        loop: true,
        dots: true,
        nav: true,
        navText: ["<img src='assets/images/left.svg'>", "<img src='assets/images/right.svg'>"],
        items: 2,
    });

    // House Section Hover Effect start
    if (screen.width > 1555) {
        $(".show-image-button-1").hover(function() { $(".my-1-image").show(); }, function() { $(".my-1-image").hide(); });
        $(".show-image-button-2").hover(function() { $(".my-2-image").show(); }, function() { $(".my-2-image").hide(); });
    }

    // House Section Hover Effect end

    // House Section Click Effect start
    $(".show-image-button-1").click(function() {
        // alert("HERE");

        if (screen.width > 767) {
            $('#nav-sunrise-tab').removeClass("disabled").addClass("active");
            $('#nav-wave-tab').removeClass("active");
            $('#nav-sunrise').addClass("active");
            $('#nav-wave').removeClass("active");

            $('html, body').animate({
                scrollTop: $("#nav-sunrise-tab").offset().top
            }, 1000);

        } else {

            $('#nav-mob-sunrise-tab').removeClass("disabled").addClass("active");
            $('#nav-mob-wave-tab').removeClass("active");
            $('#nav-mob-sunrise').addClass("active");
            $('#nav-mob-wave').removeClass("active");

            $('html, body').animate({
                scrollTop: $("#nav-mob-sunrise-tab").offset().top
            }, 1000);
        }

    });

    $(".show-image-button-2").click(function() {
        if (screen.width > 767) {
            $('#nav-wave-tab').removeClass("disabled").addClass("active");
            $('#nav-sunrise-tab').removeClass("active");
            $('#nav-wave').addClass("active");
            $('#nav-sunrise').removeClass("active");
            $('html, body').animate({
                scrollTop: $("#nav-wave-tab").offset().top
            }, 1000);
        } else {
            $('#nav-mob-sunrise-tab').removeClass("active");
            $('#nav-mob-wave-tab').removeClass("disabled").addClass("active");
            $('#nav-mob-wave').addClass("active");
            $('#nav-mob-sunrise').removeClass("active");
            $('html, body').animate({
                scrollTop: $(" #nav-mob-wave-tab").offset().top
            }, 1000);
        }

    });
    // House Section Click Effect end
});

$(window).scroll(function() {
    var scroll = $(window).scrollTop();

    if (scroll > 500) {
        $('#header').addClass("header-bg-class");
    } else {
        $('#header').removeClass('header-bg-class');
    }
});