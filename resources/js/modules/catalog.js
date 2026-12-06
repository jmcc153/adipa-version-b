import $ from 'jquery';

/**
 * Lowercase and strip diacritics so "cognitivo" matches "Cognitivo" and
 * "citta" matches "città".
 */
function normalize(value) {
    return (value || '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim();
}

/**
 * Client-side catalogue filtering: live name search plus category pills.
 * No page reload, no backend request.
 */
export default function initCatalog() {
    var $grid = $('[data-catalog-grid]');

    if (!$grid.length) {
        return;
    }

    var $cards = $grid.find('[data-product]');
    var $pills = $('[data-filter]');
    var $count = $('[data-catalog-count]');
    var $empty = $('[data-empty-state]');
    var $clear = $('[data-clear-search]');
    var $search = $('[data-catalog-search]');
    var $reset = $('[data-reset-filters]');

    var activeCategory = 'all';
    var query = '';

    function apply() {
        var needle = normalize(query);
        var visible = 0;

        $cards.each(function () {
            var $card = $(this);
            var matchesCategory = activeCategory === 'all' || $card.data('category') === activeCategory;
            var matchesQuery = needle.length === 0 || normalize($card.attr('data-name')).indexOf(needle) !== -1;
            var show = matchesCategory && matchesQuery;

            $card.prop('hidden', !show);

            if (show) {
                visible += 1;
            }
        });

        $grid.prop('hidden', visible === 0);
        $empty.prop('hidden', visible > 0);

        $pills.each(function () {
            var $pill = $(this);
            var isActive = $pill.data('filter') === activeCategory;

            $pill.attr('aria-pressed', isActive ? 'true' : 'false');
            $pill.toggleClass('c-filter__pill--active', isActive);
        });

        $search.each(function () {
            if (this.value !== query) {
                this.value = query;
            }
        });

        $clear.prop('hidden', query.length === 0);

        if ($count.length) {
            $count.text('risultati: ' + visible);
        }
    }

    $pills.on('click', function () {
        activeCategory = $(this).data('filter');
        apply();
    });

    $search.on('input', function () {
        query = this.value;
        apply();
    });

    $clear.on('click', function () {
        query = '';
        apply();

        var $focusTarget = $search.filter(':visible').first();

        if (!$focusTarget.length) {
            $focusTarget = $search.first();
        }

        $focusTarget.trigger('focus');
    });

    $reset.on('click', function () {
        query = '';
        activeCategory = 'all';
        apply();
    });

    // Header and mobile-menu links can pre-select a category ("Test", "Formazione").
    $('[data-nav-category]').on('click', function () {
        activeCategory = $(this).data('nav-category');
        apply();
    });

    apply();
}
