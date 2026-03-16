import Vue from 'vue';

window.Vue = Vue;

export const  eventHub = new Vue();

 Vue.component('repasse-pesquisa', require('./components/RepassePesquisa.vue').default);
 Vue.component('repasse-table', require('./components/RepasseTable.vue').default);
 Vue.component('repasse-form', require('./components/RepasseForm.vue').default);
 Vue.component('repasse-fat', require('./components/RepasseFat.vue').default);
 Vue.component('destinatario-modal', require('./components/DestinatarioModal.vue').default);


/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

const app = new Vue({
    el: '#app',
});
