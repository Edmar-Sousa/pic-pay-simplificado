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

    <div class="absolute top-0 left-0 right-0 bottom-0 bg-black/25 lg:flex lg:items-center lg:justify-center">
        <div class="px-5 py-8 bg-white min-h-87.5 rounded-2xl lg:max-w-100 absolute bottom-0 left-0 right-0 lg:relative">
            <div class="w-full max-w-100 mx-auto">
                <p class="text-xl font-semibold text-neutral-900 font-roboto mb-8">
                    Você quer fazer fazer uma transferencia para Edmar Sousa?
                </p>
    
                <p class="text-base text-neutral-400 font-roboto mb-5">
                    Confirmar transferencia para Edmar Sousa, na instituição PicPay?
                </p>
    
                <ButtonComponent text="Continuar" button-rounded="full" class="mb-4" />
                <ButtonComponent text="Cancelar" button-rounded="full" button-style="secondary" />
            </div>
        </div>
    </div>

</template>


<script setup lang="ts">

import { ChevronLeft } from '@lucide/vue'
import { useRouter } from "vue-router"

import InputComponent from '../components/InputComponent.vue';
import ButtonComponent from '../components/ButtonComponent.vue';
import { Teleport } from 'vue';


const routes = useRouter()

function handlerGoBack() {
    routes.go(-1)
}

</script>

