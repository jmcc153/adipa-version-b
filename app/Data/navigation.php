<?php

/*
|--------------------------------------------------------------------------
| Navigation data
|--------------------------------------------------------------------------
|
| Shared navigation, contact and social link data used by the header and
| the footer. Keeping it here avoids hard-coding link lists inside Blade.
|
*/

return [

    'main' => [
        ['label' => 'Test', 'href' => '#catalogo', 'category' => 'all'],
        ['label' => 'Formazione', 'href' => '#catalogo', 'category' => 'formazione'],
        ['label' => 'Risorse', 'href' => '#risorse'],
        ['label' => 'Contatti', 'href' => '#contatti'],
    ],

    'footer' => [
        ['label' => 'Test', 'href' => '#catalogo'],
        ['label' => 'Formazione', 'href' => '#catalogo'],
        ['label' => 'Risorse', 'href' => '#risorse'],
        ['label' => 'Contatti', 'href' => '#contatti'],
    ],

    'resources' => [
        ['label' => 'Guide', 'href' => '#risorse'],
        ['label' => 'Webinar', 'href' => '#risorse'],
        ['label' => 'Supporto', 'href' => '#contatti'],
        ['label' => 'FAQ', 'href' => '#contatti'],
    ],

    'contacts' => [
        ['label' => 'info@giuntipsy.it', 'href' => 'mailto:info@giuntipsy.it'],
        ['label' => '+39 06 1234 5678', 'href' => 'tel:+390612345678'],
        ['label' => 'Via dei Mille 12, Roma', 'href' => null],
    ],

    'socials' => [
        ['label' => 'LinkedIn', 'icon' => 'linkedin', 'href' => '#'],
        ['label' => 'YouTube', 'icon' => 'youtube', 'href' => '#'],
        ['label' => 'Instagram', 'icon' => 'instagram', 'href' => '#'],
        ['label' => 'Facebook', 'icon' => 'facebook', 'href' => '#'],
    ],

];
