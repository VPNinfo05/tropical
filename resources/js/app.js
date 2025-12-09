// MDC material components web
import { MDCTopAppBar } from '@material/top-app-bar';
import { MDCDrawer } from "@material/drawer";
import { MDCRipple } from '@material/ripple';
import { MDCTextField } from '@material/textfield';
import 'jquery-mask-plugin';
// Vuetify
import vuetify from './vuetify'

// Version Maker Result
const version_file = require('./version.json')

// Jquery
window.$ = window.jQuery = require('jquery');

// Loadash
window._ = require('lodash');

// Axios 
window.axios = require('axios');
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Vue
window.Vue = require('vue');

const files = require.context('./', true, /\.vue$/i)
files.keys().map(key => Vue.component(key.split('/').pop().split('.')[0], files(key).default))

const app = new Vue({
  vuetify,
  el: '#app',
  data: () => ({
      showPassword: false,
      version_app: version_file.version
    })
});

// instancia MDC topbar
const topAppBarElement = document.querySelector('.mdc-top-app-bar');
const topAppBar = new MDCTopAppBar(topAppBarElement);

// instancia Drawer
var drawers = document.querySelector('.mdc-drawer');
if(drawers){
    const drawer = new MDCDrawer(drawers);
    topAppBar.listen('MDCTopAppBar:nav', () => {
      drawer.open = !drawer.open;
    });
}
document.body.addEventListener('MDCDrawer:closed', () => {
  topAppBarElement.querySelector('input, button').focus();
});

// instancia Buttons
var buttons = document.querySelectorAll('.mdc-button');
if (buttons) {
  for (var i = 0; i < buttons.length; i++) {
    new MDCRipple(buttons[i]);
  }
}
// instancia Textfields
var textFields = document.querySelectorAll('.mdc-text-field');
if (textFields) {
  for (var i = 0; i < textFields.length; i++) {
    new MDCTextField(textFields[i]);
  }
}

$(document).ready(function () {
  $('#telefone').mask('(00) 0000-0000');
  $('#celular').mask('(00) 00000-0000');
});