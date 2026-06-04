/**
 * Ensures the Dore theme loading overlay and stray modal backdrops never block the UI.
 */
(function ($) {
    function clearPageOverlay() {
        $('body').removeClass('show-spinner modal-open');
        $('body > *').css('opacity', '');
        $('.modal-backdrop').remove();
    }

    $(document).ready(clearPageOverlay);
    $(window).on('load', clearPageOverlay);

    setTimeout(clearPageOverlay, 500);
    setTimeout(clearPageOverlay, 2000);
})(window.jQuery);
