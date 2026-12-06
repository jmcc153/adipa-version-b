<header class="c-header">
    <div class="l-container c-header__inner">
        <a class="c-header__logo" href="#top" aria-label="Giunti Psychometrics — torna all'inizio">
            <span class="c-header__logo-line">Giunti</span>
            <span class="c-header__logo-line">Psychometrics</span>
        </a>

        <nav class="c-header__nav" aria-label="Navigazione principale">
            @foreach ($navigation['main'] as $item)
                <a
                    class="c-header__nav-link"
                    href="{{ $item['href'] }}"
                    @isset($item['category']) data-nav-category="{{ $item['category'] }}" @endisset
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="c-header__search">
            <label class="u-visually-hidden" for="header-search">Cerca un prodotto per nome</label>
            <input
                class="c-search__input"
                id="header-search"
                type="search"
                placeholder="Cerca..."
                autocomplete="off"
                aria-controls="catalogo"
                data-catalog-search
            >
        </div>

        <button class="c-button c-button--primary c-button--md c-header__login" type="button">
            @include('partials.icon', ['name' => 'user', 'class' => 'c-button__icon'])
            Accedi
        </button>

        <button class="c-button c-button--outline c-button--md c-header__cart" type="button" aria-label="Apri il carrello" aria-haspopup="dialog" aria-controls="cart-drawer" data-cart-open>
            <span class="c-header__cart-badge" data-cart-count hidden>0</span>
            @include('partials.icon', ['name' => 'cart', 'class' => 'c-button__icon'])
        </button>

        <div class="c-header__mobile-actions">
            <button class="c-button c-button--outline c-button--md c-header__cart-mobile" type="button" aria-label="Apri il carrello" aria-haspopup="dialog" aria-controls="cart-drawer" data-cart-open>
                <span class="c-header__cart-badge" data-cart-count hidden>0</span>
                @include('partials.icon', ['name' => 'cart', 'class' => 'c-button__icon'])
            </button>

            <button
                class="c-header__toggle"
                type="button"
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="Apri il menu"
                data-menu-toggle
            >
                @include('partials.icon', ['name' => 'menu', 'class' => 'c-header__toggle-icon c-header__toggle-icon--menu'])
                @include('partials.icon', ['name' => 'close', 'class' => 'c-header__toggle-icon c-header__toggle-icon--close'])
            </button>
        </div>
    </div>

    <div class="c-mobile-menu" id="mobile-menu" data-mobile-menu hidden>
        <div class="c-mobile-menu__search">
            <label class="u-visually-hidden" for="mobile-search">Cerca un prodotto per nome</label>
            <input
                class="c-search__input"
                id="mobile-search"
                type="search"
                placeholder="Cerca..."
                autocomplete="off"
                aria-controls="catalogo"
                data-catalog-search
            >
        </div>

        <nav class="c-mobile-menu__nav" aria-label="Navigazione mobile">
            <ul class="c-mobile-menu__list">
                @foreach ($navigation['main'] as $item)
                    <li>
                        <a
                            class="c-mobile-menu__link"
                            href="{{ $item['href'] }}"
                            @isset($item['category']) data-nav-category="{{ $item['category'] }}" @endisset
                        >
                            {{ $item['label'] }}
                            @include('partials.icon', ['name' => 'arrow-right', 'class' => 'c-mobile-menu__link-icon'])
                        </a>
                    </li>
                @endforeach
                <li class="c-mobile-menu__cta">
                    <button class="c-button c-button--primary c-button--md c-button--block" type="button">
                        @include('partials.icon', ['name' => 'user', 'class' => 'c-button__icon'])
                        Accedi
                    </button>
                </li>
            </ul>
        </nav>
    </div>
</header>
