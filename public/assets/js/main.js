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
    spinner();
    
    
    // Initiate the wowjs
    new WOW().init();


    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 90) {
            $('.nav-bar').addClass('sticky-top shadow');
        } else {
            $('.nav-bar').removeClass('sticky-top shadow');
        }
    });
    
    
    // Dropdown on mouse hover
    const $dropdown = $(".dropdown");
    const $dropdownToggle = $(".dropdown-toggle");
    const $dropdownMenu = $(".dropdown-menu");
    const showClass = "show";
    
    $(window).on("load resize", function() {
        if (this.matchMedia("(min-width: 992px)").matches) {
            $dropdown.hover(
            function() {
                const $this = $(this);
                $this.addClass(showClass);
                $this.find($dropdownToggle).attr("aria-expanded", "true");
                $this.find($dropdownMenu).addClass(showClass);
            },
            function() {
                const $this = $(this);
                $this.removeClass(showClass);
                $this.find($dropdownToggle).attr("aria-expanded", "false");
                $this.find($dropdownMenu).removeClass(showClass);
            }
            );
        } else {
            $dropdown.off("mouseenter mouseleave");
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


    // Facts counter
    $('[data-toggle="counter-up"]').counterUp({
        delay: 10,
        time: 2000
    });


    // Date and time picker
    $('.date').datetimepicker({
        format: 'DD/MM/YYYY'
    });
    $('.time').datetimepicker({
        format: 'LT'
    });


    // Modal Video
    $(document).ready(function () {
        var $videoSrc;
        $('.btn-play').click(function () {
            $videoSrc = $(this).data("src");
        });
        console.log($videoSrc);

        $('#videoModal').on('shown.bs.modal', function (e) {
            $("#video").attr('src', $videoSrc + "?autoplay=1&amp;modestbranding=1&amp;showinfo=0");
        })

        $('#videoModal').on('hide.bs.modal', function (e) {
            $("#video").attr('src', $videoSrc);
        })
    });


    // Header carousel
    $(".header-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1500,
        items: 1,
        dots: false,
        loop: true,
        nav : true,
        navText : [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>'
        ]
    });


    // Service carousel
    $(".service-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        center: true,
        margin: 25,
        dots: true,
        loop: true,
        nav : false,
        responsive: {
            0:{
                items:1
            },
            576:{
                items:2
            },
            768:{
                items:3
            },
            992:{
                items:2
            },
            1200:{
                items:3
            }
        }
    });

    /**Traduction**/

    // Expose la fonction de callback pour Google (doit être sur window pour le callback ?cb=...)
    window.googleTranslateElementInit = function() {
    new google.translate.TranslateElement(
        { pageLanguage: 'fr', includedLanguages: 'fr,en' },
        'google_translate_element'
    );
    };

    // Expose la fonction pour les appels inline (fallback) et pour les listeners
    window.changeLanguage = function(lang) {
    var selectField = document.querySelector("select.goog-te-combo");
    if (selectField) {
        selectField.value = lang;
        selectField.dispatchEvent(new Event("change"));
    } else {
        console.warn('goog-te-combo introuvable. Google Translate peut ne pas être chargé.');
    }
    };

    // Meilleure pratique : attacher des listeners après DOM ready (évite les onclick inline)
    document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.dropdown-item[data-lang]').forEach(function(el) {
        el.addEventListener('click', function(e) {
        e.preventDefault();
        var lang = el.dataset.lang;
        window.changeLanguage(lang);
        });
    });
    });

    //Surveiller en continu si Google Translate insère sa bannière. La supprimer dès qu’elle apparaît. Réinitialiser la mise en page du body
    document.addEventListener("DOMContentLoaded", function() {
    setInterval(function() {
        var bannerFrame = document.querySelector('iframe.goog-te-banner-frame');
        if (bannerFrame) bannerFrame.remove();
        if (document.body.style.top !== '0px') document.body.style.top = '0px';
    }, 500);
    });

    document.addEventListener('DOMContentLoaded', function () {

    function updateLangButton() {
        var selectField = document.querySelector("select.goog-te-combo");
        if (selectField) {
            var lang = selectField.value; // "fr" ou "en"
            var item = document.querySelector(`.dropdown-item[data-lang="${lang}"]`);
            if (item) {
                var flag = item.dataset.flag;
                var label = item.dataset.label;
                document.getElementById('currentFlag').src = flag;
                document.getElementById('currentFlag').alt = label;
                document.getElementById('currentLang').textContent = label;
            }
        }
    }

    // Mettre à jour le bouton au clic
    document.querySelectorAll('.dropdown-item[data-lang]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            var lang = el.dataset.lang;
            var flag = el.dataset.flag;
            var label = el.dataset.label;

            document.getElementById('currentFlag').src = flag;
            document.getElementById('currentFlag').alt = label;
            document.getElementById('currentLang').textContent = label;

            if (typeof changeLanguage === "function") {
                changeLanguage(lang);
            }
        });
    });

    // Vérifier toutes les 500ms si Google Translate a déjà chargé la langue
    var checkTranslateLoaded = setInterval(function() {
        var selectField = document.querySelector("select.goog-te-combo");
        if (selectField && selectField.value) {
            updateLangButton();
            clearInterval(checkTranslateLoaded);
        }
    }, 500);

});




    // Testimonials carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        center: true,
        dots: false,
        loop: true,
        nav : true,
        navText : [
            '<i class="bi bi-arrow-left"></i>',
            '<i class="bi bi-arrow-right"></i>'
        ],
        responsive: {
            0:{
                items:1
            },
            768:{
                items:2
            },
            992:{
                items:3
            }
        }
    });
    
})(jQuery);

