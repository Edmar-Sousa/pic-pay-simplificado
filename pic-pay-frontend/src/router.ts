import { createRouter, createWebHistory, type RouteRecordRaw } from 'vue-router'
import { useAuth } from './composables/useAuth'



const routes: Array<RouteRecordRaw> = [
    { 
        path: '/registro',
        component: () => import('./pages/Register.vue'),
        name: 'register',
        meta: {
            auth: false,
        },
    },
    { 
        path: '/entrar',
        component: () => import('./pages/Login.vue'),
        name: 'login',
        meta: {
            auth: false,
        },
    },
    { 
        path: '/', 
        component: () => import('./pages/Home.vue'), 
        name: 'home',
        meta: {
            auth: true,
        },
    },
    { 
        path: '/transfer',
        component: () => import('./pages/Transfer.vue'),
        meta: {
            auth: true,
        },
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
        meta: {
            auth: true,
        },
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes
})


router.beforeEach(async to => {
    const { isInitialized, setInitialized, isUserAuthenticated } = useAuth()
    let isAuth = false

    if (!isInitialized) {
        isAuth = await isUserAuthenticated()
        setInitialized()
    }


    if (!isAuth && to.meta.auth)
        return { name: 'login' }

})


export default router
