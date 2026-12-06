import $ from 'jquery';

/**
 * Client-side shopping cart, mirroring Version A's CatalogContext cart state.
 * State lives in memory only (lost on reload); there is no backend checkout.
 */

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, function (char) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;',
        }[char];
    });
}

function euro(value) {
    return (
        Number(value).toLocaleString('it-IT', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }) + ' €'
    );
}

function icon(name, className) {
    var paths = {
        minus: '<path d="M5 12h14"/>',
        plus: '<path d="M12 5v14M5 12h14"/>',
        trash:
            '<path d="M3 6h18"/>' +
            '<path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>' +
            '<path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>' +
            '<path d="M10 11v6M14 11v6"/>',
    };

    return (
        '<svg class="' + className + '" viewBox="0 0 24 24" fill="none" ' +
        'stroke="currentColor" stroke-width="1.8" stroke-linecap="round" ' +
        'stroke-linejoin="round" aria-hidden="true">' + paths[name] + '</svg>'
    );
}

export default function initCart() {
    var $drawer = $('[data-cart-drawer]');

    if (!$drawer.length) {
        return;
    }

    var $overlay = $('[data-cart-overlay]');
    var $items = $('[data-cart-items]');
    var $empty = $('[data-cart-empty]');
    var $total = $('[data-cart-total]');
    var $checkout = $('[data-cart-checkout]');
    var $countTitle = $('[data-cart-count-title]');
    var $badges = $('[data-cart-count]');
    var $openers = $('[data-cart-open]');

    var items = []; // [{ id, name, price, quantity }]
    var lastOpener = null;

    function itemCount() {
        return items.reduce(function (total, item) {
            return total + item.quantity;
        }, 0);
    }

    function cartTotal() {
        return items.reduce(function (total, item) {
            return total + item.price * item.quantity;
        }, 0);
    }

    function render() {
        var count = itemCount();

        $badges.each(function () {
            var $badge = $(this);
            if (count > 0) {
                $badge.text(count).prop('hidden', false);
            } else {
                $badge.prop('hidden', true);
            }
        });

        $countTitle.text(count > 0 ? '(' + count + ')' : '');
        $total.text(euro(cartTotal()));
        $empty.prop('hidden', items.length > 0);
        $checkout.prop('disabled', items.length === 0);

        if (items.length === 0) {
            $items.empty();
            return;
        }

        var html = '';

        items.forEach(function (item) {
            var safeName = escapeHtml(item.name);

            html +=
                '<li class="c-cart__item" data-cart-item="' + escapeHtml(item.id) + '">' +
                    '<div class="c-cart__item-top">' +
                        '<p class="c-cart__item-name">' + safeName + '</p>' +
                        '<button class="c-cart__item-remove" type="button" ' +
                        'aria-label="Rimuovi ' + safeName + ' dal carrello" data-cart-remove>' +
                        icon('trash', 'c-cart__icon') +
                        '</button>' +
                    '</div>' +
                    '<p class="c-cart__item-price">' + euro(item.price) + ' cad.</p>' +
                    '<div class="c-cart__item-controls">' +
                        '<div class="c-cart__stepper">' +
                            '<button class="c-cart__step" type="button" ' +
                            'aria-label="Diminuisci la quantità di ' + safeName + '" data-cart-dec>' +
                            icon('minus', 'c-cart__icon') +
                            '</button>' +
                            '<span class="c-cart__qty" aria-live="polite">' + item.quantity + '</span>' +
                            '<button class="c-cart__step" type="button" ' +
                            'aria-label="Aumenta la quantità di ' + safeName + '" data-cart-inc>' +
                            icon('plus', 'c-cart__icon') +
                            '</button>' +
                        '</div>' +
                        '<span class="c-cart__line-total">' + euro(item.price * item.quantity) + '</span>' +
                    '</div>' +
                '</li>';
        });

        $items.html(html);
    }

    function addItem(data) {
        var existing = items.find(function (item) {
            return item.id === data.id;
        });

        if (existing) {
            existing.quantity += 1;
        } else {
            items.push({
                id: data.id,
                name: data.name,
                price: Number(data.price),
                quantity: 1,
            });
        }

        render();
    }

    function removeItem(id) {
        items = items.filter(function (item) {
            return item.id !== id;
        });
        render();
    }

    function setQuantity(id, quantity) {
        if (quantity <= 0) {
            removeItem(id);
            return;
        }

        var item = items.find(function (entry) {
            return entry.id === id;
        });

        if (item) {
            item.quantity = quantity;
            render();
        }
    }

    function openDrawer() {
        lastOpener = document.activeElement;

        $overlay.prop('hidden', false);
        $drawer.prop('hidden', false).attr('aria-hidden', 'false');
        $('body').addClass('c-cart-lock');
        $drawer.trigger('focus');
    }

    function closeDrawer() {
        $overlay.prop('hidden', true);
        $drawer.prop('hidden', true).attr('aria-hidden', 'true');
        $('body').removeClass('c-cart-lock');

        if (lastOpener && typeof lastOpener.focus === 'function') {
            lastOpener.focus();
        }
    }

    $openers.on('click', function () {
        openDrawer();
    });

    $('[data-cart-close]').on('click', function () {
        closeDrawer();
    });

    $overlay.on('click', function () {
        closeDrawer();
    });

    $(document).on('keydown', function (event) {
        if (event.key === 'Escape' && $drawer.attr('aria-hidden') === 'false') {
            closeDrawer();
        }
    });

    $(document).on('click', '[data-add-to-cart]', function (event) {
        event.preventDefault();

        var $card = $(this).closest('[data-product]');

        addItem({
            id: $card.data('id'),
            name: $card.attr('data-name'),
            price: $card.data('price'),
        });

        openDrawer();
    });

    $items.on('click', '[data-cart-remove]', function () {
        removeItem($(this).closest('[data-cart-item]').data('cart-item'));
    });

    $items.on('click', '[data-cart-inc]', function () {
        var $item = $(this).closest('[data-cart-item]');
        var id = $item.data('cart-item');
        var current = items.find(function (entry) {
            return entry.id === id;
        });

        if (current) {
            setQuantity(id, current.quantity + 1);
        }
    });

    $items.on('click', '[data-cart-dec]', function () {
        var $item = $(this).closest('[data-cart-item]');
        var id = $item.data('cart-item');
        var current = items.find(function (entry) {
            return entry.id === id;
        });

        if (current) {
            setQuantity(id, current.quantity - 1);
        }
    });

    render();
}
