<section class="c-contact" id="contatti">
    <div class="l-container c-contact__grid">
        <div class="c-contact__info">
            <h2 class="c-contact__title">Contatti</h2>
            <p class="c-contact__lead">
                Hai domande su un test, un corso o una licenza d'uso? Scrivici e ti
                risponderemo il prima possibile.
            </p>

            <ul class="c-contact__details">
                <li class="c-contact__detail">
                    @include('partials.icon', ['name' => 'mail', 'class' => 'c-contact__detail-icon'])
                    <span>info@giuntipsy.com</span>
                </li>
                <li class="c-contact__detail">
                    @include('partials.icon', ['name' => 'phone', 'class' => 'c-contact__detail-icon'])
                    <span>+39 055 623671</span>
                </li>
                <li class="c-contact__detail">
                    @include('partials.icon', ['name' => 'map-pin', 'class' => 'c-contact__detail-icon'])
                    <span>Via Fra&apos; Paolo Sarpi 7/A, Firenze</span>
                </li>
            </ul>
        </div>

        <div class="c-contact__card">
            <form class="c-form" data-contact-form novalidate>
                <div class="c-form__field">
                    <label class="c-form__label" for="nome">
                        Nome <span class="c-form__required" aria-hidden="true">*</span>
                        <span class="u-visually-hidden"> (obbligatorio)</span>
                    </label>
                    <input
                        class="c-form__input"
                        id="nome"
                        name="nome"
                        type="text"
                        autocomplete="name"
                        placeholder="Mario Rossi"
                        required
                        aria-required="true"
                        aria-invalid="false"
                        data-field="nome"
                    >
                    <p class="c-form__error" id="nome-error" role="alert" data-error-message="Inserisci almeno 2 caratteri." hidden>
                        @include('partials.icon', ['name' => 'alert-circle', 'class' => 'c-form__error-icon'])
                        <span data-error-text></span>
                    </p>
                </div>

                <div class="c-form__field">
                    <label class="c-form__label" for="email">
                        Email <span class="c-form__required" aria-hidden="true">*</span>
                        <span class="u-visually-hidden"> (obbligatorio)</span>
                    </label>
                    <input
                        class="c-form__input"
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        placeholder="mario.rossi@example.com"
                        required
                        aria-required="true"
                        aria-invalid="false"
                        data-field="email"
                    >
                    <p class="c-form__error" id="email-error" role="alert" data-error-message="Inserisci un indirizzo email valido." hidden>
                        @include('partials.icon', ['name' => 'alert-circle', 'class' => 'c-form__error-icon'])
                        <span data-error-text></span>
                    </p>
                </div>

                <div class="c-form__field">
                    <label class="c-form__label" for="messaggio">
                        Messaggio <span class="c-form__required" aria-hidden="true">*</span>
                        <span class="u-visually-hidden"> (obbligatorio)</span>
                    </label>
                    <textarea
                        class="c-form__input c-form__textarea"
                        id="messaggio"
                        name="messaggio"
                        rows="5"
                        placeholder="Scrivi il tuo messaggio qui..."
                        required
                        aria-required="true"
                        aria-invalid="false"
                        data-field="messaggio"
                    ></textarea>
                    <p class="c-form__error" id="messaggio-error" role="alert" data-error-message="Il messaggio deve contenere almeno 10 caratteri." hidden>
                        @include('partials.icon', ['name' => 'alert-circle', 'class' => 'c-form__error-icon'])
                        <span data-error-text></span>
                    </p>
                </div>

                <button class="c-button c-button--primary c-button--md c-form__submit" type="submit">
                    Invia messaggio
                </button>
            </form>

            <div class="c-contact__success" data-contact-success role="status" tabindex="-1" hidden>
                <span class="c-contact__success-icon">
                    @include('partials.icon', ['name' => 'check', 'class' => 'c-contact__success-icon-svg'])
                </span>
                <h3 class="c-contact__success-title">Messaggio inviato!</h3>
                <p class="c-contact__success-text">
                    Grazie per averci contattato. Ti risponderemo a breve.
                </p>
                <button class="c-button c-button--outline c-button--md c-contact__success-reset" type="button" data-contact-reset>
                    Invia un altro messaggio
                </button>
            </div>
        </div>
    </div>
</section>
