<template>
    <div class="w-full p-4 min-h-screen flex flex-col max-w-150 mx-auto lg:py-10">
        <header>
            <button @click="handlerGoBack" class="w-10 h-10 cursor-pointer">
                <ChevronLeft />
            </button>
        </header>

        <RouterView />
    </div>

</template>


<script setup lang="ts">

import { useRouter, RouterView } from "vue-router"
import { ChevronLeft } from '@lucide/vue'





const routes = useRouter()


function handlerGoBack() {
    routes.replace({ name: 'home' })
}

</script>

