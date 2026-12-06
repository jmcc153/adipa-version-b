<section class="c-resources" id="risorse">
    <div class="l-container">
        <div class="c-resources__heading">
            <h2 class="c-resources__title">Risorse</h2>
            <p class="c-resources__lead">
                Materiali, guide e incontri per i professionisti che usano i nostri
                strumenti ogni giorno.
            </p>
        </div>

        <div class="c-resources__grid">
            <article class="c-resource-card">
                <span class="c-resource-card__icon">
                    @include('partials.icon', ['name' => 'brain', 'class' => 'c-resource-card__icon-svg'])
                </span>
                <h3 class="c-resource-card__title">Guide pratiche</h3>
                <p class="c-resource-card__text">
                    Approfondimenti sull'uso degli strumenti di valutazione nella
                    pratica clinica e scolastica.
                </p>
                <a class="c-resource-card__link" href="#contatti">
                    Scopri di più
                    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'c-resource-card__link-icon'])
                </a>
            </article>

            <article class="c-resource-card">
                <span class="c-resource-card__icon">
                    @include('partials.icon', ['name' => 'sparkles', 'class' => 'c-resource-card__icon-svg'])
                </span>
                <h3 class="c-resource-card__title">Webinar e formazione</h3>
                <p class="c-resource-card__text">
                    Incontri con esperti su novità normative, interpretazione dei
                    risultati e casi applicativi.
                </p>
                <a class="c-resource-card__link" href="#contatti">
                    Scopri di più
                    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'c-resource-card__link-icon'])
                </a>
            </article>

            <article class="c-resource-card">
                <span class="c-resource-card__icon">
                    @include('partials.icon', ['name' => 'shield-check', 'class' => 'c-resource-card__icon-svg'])
                </span>
                <h3 class="c-resource-card__title">FAQ e supporto</h3>
                <p class="c-resource-card__text">
                    Risposte rapide su ordini, licenze d'uso e somministrazione dei
                    test.
                </p>
                <a class="c-resource-card__link" href="#contatti">
                    Scopri di più
                    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'c-resource-card__link-icon'])
                </a>
            </article>
        </div>
    </div>
</section>
