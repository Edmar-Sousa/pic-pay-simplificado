import { createApp } from 'vue'
import { createPinia } from 'pinia'

import App from './App.vue'

import './css/main.css'
import 'vue3-toastify/dist/index.css'

import router from './router'

const pinia = createPinia()

createApp(App)
    .use(router)
    .use(pinia)
    .mount('#app')
