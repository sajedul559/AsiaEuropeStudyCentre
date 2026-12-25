(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner(0);
    
    
    // Initiate the wowjs
    new WOW().init();


    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 45) {
            $('.nav-bar').addClass('sticky-top shadow-sm');
        } else {
            $('.nav-bar').removeClass('sticky-top shadow-sm');
        }
    });


    // Testimonial-carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 2000,
        center: false,
        dots: false,
        loop: true,
        margin: 25,
        nav : true,
        navText : [
            '<i class="bi bi-arrow-left"></i>',
            '<i class="bi bi-arrow-right"></i>'
        ],
        responsiveClass: true,
        responsive: {
            0:{
                items:1
            },
            576:{
                items:1
            },
            768:{
                items:2
            },
            992:{
                items:2
            },
            1200:{
                items:2
            }
        }
    });

    
   // Back to top button
   $(window).scroll(function () {
    if ($(this).scrollTop() > 300) {
        $('.back-to-top').fadeIn('slow');
    } else {
        $('.back-to-top').fadeOut('slow');
    }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });

    // Submit the study enquiry without leaving the page.
    var enquiryForm = document.getElementById('study-enquiry-form');
    if (enquiryForm) {
        enquiryForm.addEventListener('submit', function (event) {
            event.preventDefault();

            var submitButton = enquiryForm.querySelector('button[type="submit"]');
            var status = document.getElementById('enquiry-form-status');
            var originalButtonText = submitButton.textContent;
            submitButton.disabled = true;
            status.textContent = 'Sending your enquiry...';

            fetch(enquiryForm.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(enquiryForm)
            }).then(function (response) {
                return response.json().then(function (data) {
                    if (!response.ok) {
                        var errors = data.errors ? Object.values(data.errors) : [];
                        var firstError = errors.length && errors[0].length ? errors[0][0] : null;
                        throw new Error(firstError || data.message || 'Unable to send your enquiry. Please try again.');
                    }

                    return data;
                });
            }).then(function (data) {
                status.textContent = data.message;
                enquiryForm.reset();
            }).catch(function (error) {
                status.textContent = error.message || 'Unable to send your enquiry. Please try again.';
            }).then(function () {
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            });
        });
    }

})(jQuery);
