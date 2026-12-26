<template>
    <div class="w-full p-4 min-h-screen flex flex-col max-w-150 mx-auto lg:py-10">
        <header>
            <button @click="handlerGoBack" class="w-10 h-10">
                <ChevronLeft />
            </button>
        </header>

        <div class="flex-1 flex flex-col justify-between">
            <div>
                <h2 class="text-2xl text-neutral-900 font-semibold mt-8 font-roboto lg:text-4xl">
                    Faça sua tranferencia
                </h2>
    
                <p class="text-base mt-6 font-normal text-neutral-400 font-roboto lg:text-2xl">
                    Digite o email, CPF ou CNPJ do destinatario, 
                    para continuar com a transferencia.
                </p>
            </div>

            <form @submit.prevent method="POST">
                <InputComponent 
                    type="text" 
                    label="CPF, CNPJ ou e-mail" 
                    id="tranfer-key"
                    is-document />
            </form>

            <ButtonComponent text="Continuar" button-rounded="full" />
        </div>
    </div>
</template>


<script setup lang="ts">

import { ChevronLeft } from '@lucide/vue'
import { useRouter } from "vue-router"

import InputComponent from '../components/InputComponent.vue';
import ButtonComponent from '../components/ButtonComponent.vue';


const routes = useRouter()

function handlerGoBack() {
    routes.go(-1)
}

</script>

