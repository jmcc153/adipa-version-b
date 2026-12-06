<div class="c-cart-overlay" data-cart-overlay hidden></div>

<aside
    class="c-cart"
    id="cart-drawer"
    role="dialog"
    aria-modal="true"
    aria-label="Carrello"
    aria-hidden="true"
    tabindex="-1"
    data-cart-drawer
    hidden
>
    <div class="c-cart__header">
        <h2 class="c-cart__title">
            Carrello <span class="c-cart__count" data-cart-count-title></span>
        </h2>
        <button class="c-cart__close" type="button" aria-label="Chiudi il carrello" data-cart-close>
            @include('partials.icon', ['name' => 'close', 'class' => 'c-cart__close-icon'])
        </button>
    </div>

    <div class="c-cart__body">
        <p class="c-cart__empty" data-cart-empty>Il carrello &egrave; vuoto.</p>
        <ul class="c-cart__list" data-cart-items></ul>
    </div>

    <div class="c-cart__footer">
        <div class="c-cart__total-row">
            <span>Totale</span>
            <span class="c-cart__total" data-cart-total>0,00 &euro;</span>
        </div>
        <button class="c-button c-button--primary c-button--md c-button--block c-cart__checkout" type="button" data-cart-checkout disabled>
            Vai al checkout
        </button>
        <p class="c-cart__note">Checkout dimostrativo</p>
    </div>
</aside>
