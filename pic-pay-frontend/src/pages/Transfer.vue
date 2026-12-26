<template>
    <div class="p-4 min-h-screen flex flex-col">
        <header>
            <button @click="handlerGoBack" class="w-10 h-10">
                <ChevronLeft />
            </button>
        </header>

        <div class="flex-1 flex flex-col justify-between">
            <div>
                <h2 class="text-2xl font-semibold mt-5 font-roboto">
                    Faça sua tranferencia
                </h2>
    
                <p class="mt-4 font-normal text-gray-700 font-roboto">
                    Digite o email, CPF ou CNPJ do destinatario, 
                    para continuar com a transferencia.
                </p>
            </div>

            <form @submit.prevent method="POST">
                <InputComponent type="text" label="CPF, CNPJ ou e-mail" id="tranfer-key" />
            </form>

            <button class="w-full p-3 rounded-xl bg-primary text-white font-medium font-roboto">
                Continuar
            </button>
        </div>
    </div>
</template>


<script setup lang="ts">

import { ChevronLeft } from '@lucide/vue'
import { useRouter } from "vue-router"

import InputComponent from '../components/InputComponent.vue';


const routes = useRouter()

function handlerGoBack() {
    routes.go(-1)
}

</script>

