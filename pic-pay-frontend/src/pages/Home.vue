<template>
    
    <div class="w-full min-h-screen flex flex-col lg:flex-row-reverse">

        <div class="w-full flex-1 p-4 md:px-10 lg:px-15 lg:py-8 overflow-auto max-h-[calc(100vh-60px)] lg:max-h-screen">
            <header class="w-full flex items-center justify-between gap-2">
                <SearchComponent class="max-w-125" />
                <NotificationsComponent />
            </header>
    
            <div class="lg:flex gap-20">
                <div class="w-full">
                    <BalanceCardComponent 
                        class="mt-10" 
                        @transfer="handlerNavigateToTransferScreen" />
                </div>
        
                <div class="w-full">
                    <h2 class="text-2xl font-medium mt-8 mb-4 font-roboto lg:text-3xl">
                        Transferencias
                    </h2>
            
                    <p class="text-base mb-3 font-roboto font-medium lg:text-xl">
                        25 Dez/26
                    </p>
            
                    <TransferComponent 
                        :type="'in'"
                        user="Edmar Sousa"
                        :date="new Date(2026, 11, 25, 18, 18)"
                        :value="2500" />
            
                    <TransferComponent 
                        class="mt-5"
                        :type="'out'"
                        user="Edmar Sousa"
                        :date="new Date(2026, 11, 25, 18, 18)"
                        :value="2500" />

                    <TransferComponent 
                        :type="'in'"
                        user="Edmar Sousa"
                        :date="new Date(2026, 11, 25, 18, 18)"
                        :value="2500" />
            
                    <TransferComponent 
                        class="mt-5"
                        :type="'out'"
                        user="Edmar Sousa"
                        :date="new Date(2026, 11, 25, 18, 18)"
                        :value="2500" />

                    <TransferComponent 
                        :type="'in'"
                        user="Edmar Sousa"
                        :date="new Date(2026, 11, 25, 18, 18)"
                        :value="2500" />
            
                    <TransferComponent 
                        class="mt-5"
                        :type="'out'"
                        user="Edmar Sousa"
                        :date="new Date(2026, 11, 25, 18, 18)"
                        :value="2500" />

                    <TransferComponent 
                        class="mt-5"
                        :type="'out'"
                        user="Edmar Sousa"
                        :date="new Date(2026, 11, 25, 18, 18)"
                        :value="2500" />

                    <TransferComponent 
                        class="mt-5"
                        :type="'out'"
                        user="Edmar Sousa"
                        :date="new Date(2026, 11, 25, 18, 18)"
                        :value="2500" />

                    <TransferComponent 
                        class="mt-5"
                        :type="'out'"
                        user="Edmar Sousa"
                        :date="new Date(2026, 11, 25, 18, 18)"
                        :value="2500" />
                </div>
            </div>
        </div>

        <nav class="w-full h-15 flex items-center justify-between px-4 md:px-10 lg:px-5 lg:flex-col lg:max-w-75 lg:bg-primary lg:h-screen lg:justify-start lg:py-8">
            <RouterLink
                v-for="item in menuItems" 
                :key="item.route"
                :to="{ name: item.route }"
                class="w-10 h-10 rounded-full flex items-center justify-center text-neutral-900 lg:w-full lg:justify-start lg:gap-4 lg:h-14 font-roboto font-medium">
                    <component :is="item.icon" :size="20" />
                    <p class="hidden lg:block">{{ item.title }}</p>
            </RouterLink>
        </nav>
    </div>

</template>


<script setup lang="ts">

import { markRaw } from "vue"
import { useRouter } from "vue-router"
import { House, BanknoteArrowUp, ShoppingCart, User, LogOut } from "@lucide/vue"

import BalanceCardComponent from '../components/BalanceCardComponent.vue'
import TransferComponent from '../components/TransferComponent.vue'
import NotificationsComponent from "../components/NotificationsComponent.vue"
import SearchComponent from "../components/SearchComponent.vue"

const router = useRouter()

const menuItems = [
    { icon: markRaw(House),           title: 'Home',       route: 'home' },
    { icon: markRaw(BanknoteArrowUp), title: 'Transferir', route: 'transfer' },
    { icon: markRaw(ShoppingCart),    title: 'Shopping',   route: 'empty' },
    { icon: markRaw(User),            title: 'Perfil',     route: 'empty' },
    { icon: markRaw(LogOut),          title: 'Sair',       route: 'empty' }
]

function handlerNavigateToTransferScreen() {
    router.push({ name: 'transfer' })
}

</script>


<style>

.router-link-exact-active {
    background: var(--color-primary);
    color: var(--color-white);
}

</style>