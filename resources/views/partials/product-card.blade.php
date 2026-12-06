@php
    $discount = discount_percent($product['priceOriginal'], $product['priceDiscount']);
    $isCourse = $product['kind'] === 'corso';
    $metaIcon = $isCourse ? 'calendar' : 'users';
    $metaText = $isCourse
        ? 'Inizia il '.italian_date($product['startDate'])
        : $product['ageRange'];
    $note = $isCourse ? $product['duration'] : 'kit completo';
@endphp

<article
    class="c-product-card"
    data-product
    data-id="{{ $product['id'] }}"
    data-name="{{ $product['name'] }}"
    data-category="{{ $product['category'] }}"
    data-price="{{ $product['priceDiscount'] }}"
>
    <div class="c-product-card__media">
        <img
            class="c-product-card__image"
            src="{{ $product['image'] }}"
            alt="{{ $product['imageAlt'] }}"
            width="800"
            height="600"
            loading="lazy"
            decoding="async"
        >
        <span class="c-product-card__overlay" aria-hidden="true"></span>

        <div class="c-product-card__badges">
            @include('partials.format-badge', ['format' => $product['format']])
            @if ($discount > 0)
                <span class="c-product-card__discount">-{{ $discount }}%</span>
            @endif
        </div>
    </div>

    <div class="c-product-card__body">
        <span class="c-product-card__category">{{ $categoryLabels[$product['category']] ?? $product['category'] }}</span>
        <h3 class="c-product-card__title">{{ $product['name'] }}</h3>

        <p class="c-product-card__meta">
            @include('partials.icon', ['name' => 'user', 'class' => 'c-product-card__meta-icon'])
            <span class="c-product-card__meta-text">{{ $product['author'] }}</span>
        </p>

        <p class="c-product-card__meta">
            @include('partials.icon', ['name' => $metaIcon, 'class' => 'c-product-card__meta-icon'])
            <span class="c-product-card__meta-text">{{ $metaText }}</span>
        </p>

        <p class="c-product-card__description">{{ $product['description'] }}</p>

        <div class="c-product-card__footer">
            <div class="c-product-card__price">
                <span class="c-product-card__price-current">{{ euro($product['priceDiscount']) }}</span>
                <span class="c-product-card__price-original">{{ euro($product['priceOriginal']) }}</span>
            </div>
            <p class="c-product-card__note">IVA inclusa · {{ $note }}</p>

            <div class="c-product-card__actions">
                <button class="c-button c-button--primary c-button--md c-product-card__cta" type="button">
                    Scopri di più
                    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'c-button__icon'])
                </button>
                <button
                    class="c-button c-button--icon"
                    type="button"
                    aria-label="Aggiungi {{ $product['name'] }} al carrello"
                    data-add-to-cart
                >
                    @include('partials.icon', ['name' => 'cart', 'class' => 'c-button__icon'])
                </button>
            </div>
        </div>
    </div>
</article>
