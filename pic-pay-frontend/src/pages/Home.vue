<template>
    
    <div class="w-full min-h-screen p-4">
        <header class="w-full flex items-center justify-between gap-2">
            <div class="min-w-10 h-10 rounded-full bg-gray-100" />
            <SearchComponent />
            <NotificationsComponent />
        </header>

        <BalanceCardComponent 
            class="mt-8" 
            @transfer="handlerNavigateToTransferScreen" />

        <h2 class="text-xl font-medium mt-8 mb-4 font-roboto">
            Transferencias
        </h2>

        <p class="text-sm mb-3 font-roboto font-medium">25 Dez/26</p>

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
    </div>

</template>


<script setup lang="ts">

import { useRouter } from "vue-router"

import BalanceCardComponent from '../components/BalanceCardComponent.vue'
import TransferComponent from '../components/TransferComponent.vue'
import NotificationsComponent from "../components/NotificationsComponent.vue"
import SearchComponent from "../components/SearchComponent.vue"

const router = useRouter()


function handlerNavigateToTransferScreen() {
    router.push({ name: 'transfer' })
}

</script>