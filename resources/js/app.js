/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');


/**
 * Documentation For Vue 2
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
*/
// import * as Vue from 'vue'
// window.Vue = Vue;

// Vue.component('example', require('./components/Example.vue').default);

// Vue.component(
//     'passport-clients',
//     require('./components/passport/Clients.vue').default,
// );

// Vue.component(
//     'passport-authorized-clients',
//     require('./components/passport/AuthorizedClients.vue').default,
// );

// Vue.component(
//     'passport-personal-access-tokens',
//     require('./components/passport/PersonalAccessTokens.vue').default,
// );

// const app = new Vue({
//     el: '#app',
// });

/**
 * Documentation For Vue 3
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
*/

import { createApp } from "vue";
import Example from "./components/Example.vue";
import PassportClients from "./components/passport/Clients.vue";
import PassportAuthorizedClients from "./components/passport/AuthorizedClients.vue";
import vSelect from 'vue-select'
import 'vue-select/dist/vue-select.css';
import PassportPersonalAccessToken from "./components/passport/PersonalAccessTokens.vue";
// import App from "./App.vue";

const app = createApp({});

app.component("example", Example);
app.component("passport-clients", PassportClients);
app.component("passport-authorized-clients",PassportAuthorizedClients)
app.component("passport-personal-access-token",PassportPersonalAccessToken);
app.component('v-select', vSelect)

app.mount("#app");
