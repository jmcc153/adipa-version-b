<section class="c-catalog" id="catalogo">
    <div class="l-container">
        <div class="c-catalog__heading">
            <h2 class="c-catalog__title">Catalogo prodotti e formazione</h2>
            <p class="c-catalog__lead">
                Seleziona una disciplina o cerca per nome per individuare lo strumento
                più adatto al tuo contesto.
            </p>
        </div>

        <div class="c-catalog__toolbar">
            <div class="c-filter">
                <h2 class="u-visually-hidden">Filtra per categoria</h2>
                <div class="c-filter__group" role="group" aria-label="Filtra per categoria">
                    @foreach ($filters as $filter)
                        <button
                            class="c-filter__pill @if ($loop->first) c-filter__pill--active @endif"
                            type="button"
                            data-filter="{{ $filter['id'] }}"
                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                        >{{ $filter['label'] }}</button>
                    @endforeach
                </div>
                <p class="c-filter__count" data-catalog-count role="status" aria-live="polite" aria-atomic="true">
                    risultati: {{ count($products) }}
                </p>
            </div>
        </div>

        <div class="c-catalog__grid" data-catalog-grid>
            @foreach ($products as $product)
                @include('partials.product-card', [
                    'product' => $product,
                    'categoryLabels' => $categoryLabels,
                ])
            @endforeach
        </div>

        <p class="c-catalog__empty" data-empty-state hidden>
            Nessun prodotto corrisponde ai filtri selezionati.
        </p>
    </div>
</section>
