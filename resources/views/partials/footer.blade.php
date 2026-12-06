<footer class="c-footer">
    <div class="l-container c-footer__inner">
        <p class="c-footer__brand">Giunti Psychometrics</p>

        <nav class="c-footer__nav" aria-label="Navigazione del footer">
            @foreach ($navigation['footer'] as $item)
                <a class="c-footer__nav-link" href="{{ $item['href'] }}">{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="c-footer__socials">
            @foreach ($navigation['socials'] as $social)
                <a class="c-footer__social" href="{{ $social['href'] }}" aria-label="{{ $social['label'] }} Giunti Psychometrics">
                    @include('partials.icon', ['name' => $social['icon'], 'class' => 'c-footer__social-icon'])
                </a>
            @endforeach
        </div>
    </div>

    <hr class="c-footer__divider">

    <p class="c-footer__copy">
        &copy; {{ date('Y') }} Giunti Psychometrics S.r.l. | P.IVA 07367670481 &middot; Giunti Psychometrics Italia S.r.l.,
    </p>
    <p class="c-footer__copy">
        tutti i diritti riservati &mdash; Responsabile della Protezione dei Dati (Art. 37 del REG UE 2016/679) Avv. Victoria Parise privacy@giuntipsy.com
    </p>
</footer>
