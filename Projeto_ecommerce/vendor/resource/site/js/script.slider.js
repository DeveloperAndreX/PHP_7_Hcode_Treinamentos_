(function($){

    // Slider home 4
    if ($('#bxslider-home4').length > 0) {
        var slider = $('#bxslider-home4').bxSlider({
            nextText: '<i class="fa fa-angle-right"></i>',
            prevText: '<i class="fa fa-angle-left"></i>',
            auto: true,
            pause: 4000,         // Tempo de exibição de cada slide (4 segundos)
            speed: 600,          // Velocidade da transição
            autoHover: true,     // Pausa apenas quando o mouse estiver em cima
            infiniteLoop: true,  // Garante o loop contínuo do último para o primeiro
            onSliderLoad: function(currentIndex) {
                $('#bxslider-home4 li').find('.caption').each(function(i) {
                    $(this).show().addClass('animated fadeInRight').one('webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend', function() {
                        $(this).removeClass('fadeInRight animated');
                    });
                });
            },
            onSlideBefore: function(slideElement, oldIndex, newIndex) {
                slideElement.find('.caption').each(function() {
                    $(this).hide().removeClass('animated fadeInRight');
                });
            },
            onSlideAfter: function(slideElement, oldIndex, newIndex) {
                // Reinicia o autoplay caso o usuário tenha clicado nas setas
                slider.startAuto();
                setTimeout(function() {
                    slideElement.find('.caption').each(function() {
                        $(this).show().addClass('animated fadeInRight').one('webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend', function() {
                            $(this).removeClass('fadeInRight animated');
                        });
                    });
                }, 500);
            }
        });
    }
})(jQuery); // End of use strict
