@php
    $modifiers = [
        'Cartaceo' => 'c-format-badge--paper',
        'Digitale' => 'c-format-badge--digital',
        'Corso online' => 'c-format-badge--online',
        'In presenza' => 'c-format-badge--onsite',
    ];
@endphp
<span class="c-format-badge {{ $modifiers[$format] ?? '' }}">{{ $format }}</span>
