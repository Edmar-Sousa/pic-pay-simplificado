import { createRouter, createWebHistory, type RouteRecordRaw } from 'vue-router'
import { useAuth } from './composables/useAuth'



const routes: Array<RouteRecordRaw> = [
    { 
        path: '/', 
        component: () => import('./pages/Home.vue'), 
        name: 'home',
    },
    { 
        path: '/registro',
        component: () => import('./pages/Register.vue'),
        name: 'register',
    },
    { 
        path: '/entrar',
        component: () => import('./pages/Login.vue'),
        name: 'login',
    },
    { 
        path: '/transfer',
        component: () => import('./pages/Transfer.vue'),
        children: [
            {
                path: '',
                component: () => import('./pages/subpages/TransferKey.vue'),
                name: 'transfer',
            },
            {
                path: '/value',
                component: () => import('./pages/subpages/TransferValue.vue'),
                name: 'value',
            },
            {
                path: '/comprovante',
                component: () => import('./pages/subpages/TransferSuccess.vue'),
                name: 'transfer-success'
            }
        ]
    },

    { 
        path: '/empty',
        component: () => import('./pages/Home.vue'),
        name: 'empty',
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes
})


router.beforeEach(async () => {
    const { isInitialized, checkRefreshToken } = useAuth()

    if (!isInitialized)
        await checkRefreshToken()

})


export default router
