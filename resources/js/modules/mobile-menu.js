import $ from 'jquery';

/**
 * Accessible mobile navigation: aria-expanded state, Escape to close and
 * automatic closing after a navigation link is used.
 */
export default function initMobileMenu() {
    var $toggle = $('[data-menu-toggle]');
    var $menu = $('[data-mobile-menu]');

    if (!$toggle.length || !$menu.length) {
        return;
    }

    function setOpen(open) {
        $toggle
            .attr('aria-expanded', open ? 'true' : 'false')
            .attr('aria-label', open ? 'Chiudi il menu' : 'Apri il menu');

        $menu.prop('hidden', !open);
    }

    $toggle.on('click', function () {
        setOpen($toggle.attr('aria-expanded') !== 'true');
    });

    $menu.find('a').on('click', function () {
        setOpen(false);
    });

    $(document).on('keydown', function (event) {
        if (event.key === 'Escape' && $toggle.attr('aria-expanded') === 'true') {
            setOpen(false);
            $toggle.trigger('focus');
        }
    });
}
