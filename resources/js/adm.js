
require('./bootstrap');

window.Vue = require('vue');

const files = require.context('./', true, /\.vue$/i)
files.keys().map(key => Vue.component(key.split('/').pop().split('.')[0], files(key).default))

import vuetify from './vuetify'

if( $('#adm-home').length ){

    const adm_home = new Vue({
        el: '#adm-home',
        vuetify,
        data: () => ({
            rules:{ 
                email: [
                    value => !!value || 'Required.',
                    value => (value || '').length <= 20 || 'Max 20 characters',
                    value => {
                        const pattern = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/
                        return pattern.test(value) || 'Invalid e-mail.'
                    },
                ],
                password: [
                    value => !!value || 'Required.',
                    value => (value || '').length >= 8 || 'Min 8 characters',
                ]
            },
            inputs: {},
            showPassword: false 
        })
    });
}    

if( $('#adm').length ){

    const adm = new Vue({
        el: '#adm',
        vuetify,
        data: () => ({
            tab: null,
        }),
        mounted: function (){
            let url = new URL(window.location.href);
            if (url.searchParams.get('tab')) {
                this.tab = parseInt(url.searchParams.get('tab'))
            }
        }
    });

}