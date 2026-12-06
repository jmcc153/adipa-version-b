const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix compiles the Stylus design system into public/css/app.css and bundles
 | the jQuery modules (catalog filters, mobile menu, contact form) into
 | public/js/app.js.
 |
 */

mix
    .setPublicPath('public')
    .js('resources/js/app.js', 'public/js')
    .stylus('resources/stylus/app.styl', 'public/css')
    .options({
        processCssUrls: false,
    })
    .sourceMaps(false);
