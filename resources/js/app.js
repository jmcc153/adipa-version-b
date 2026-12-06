import $ from 'jquery';

import initCatalog from './modules/catalog';
import initContactForm from './modules/contact-form';
import initMobileMenu from './modules/mobile-menu';
import initCart from './modules/cart';

window.$ = window.jQuery = $;

$(function () {
    initCatalog();
    initMobileMenu();
    initContactForm();
    initCart();
});
