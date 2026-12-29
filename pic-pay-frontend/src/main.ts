import { createApp } from 'vue'

import App from './App.vue'

import './css/main.css'
import 'vue3-toastify/dist/index.css'

import router from './router'

createApp(App)
    .use(router)
    .mount('#app')
