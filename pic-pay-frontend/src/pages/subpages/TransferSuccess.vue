<template>

    <div class="w-full min-h-screen font-roboto">
        <div class="w-16 h-16 bg-primary text-white rounded-full flex items-center justify-center mx-auto">
            <Check :size="35" />
        </div>

        <p class="text-2xl text-neutral-900 font-semibold text-center mt-6">
            Pix enviado <br />
            R$ 10,00
        </p>

        <p class="text-md text-neutral-900 font-semibold mt-10">
            Sobre a transação
        </p>

        <div class="text-sm text-neutral-500 font-normal flex justify-between mt-4">
            <p>Data da transação</p>
            <p class="font-medium">Sábado, 26/12/2026</p>
        </div>

        <div class="text-sm text-neutral-500 font-normal flex justify-between mt-4">
            <p>Horário</p>
            <p class="font-medium">19h28</p>
        </div>

        <div class="w-full h-0.5 border-b border-dashed border-neutral-500 mt-6" />


        <p class="text-md text-neutral-900 font-semibold mt-10">
            Quem recebeu
        </p>

        <div class="text-sm text-neutral-500 font-normal flex justify-between mt-4">
            <p>Nome</p>
            <p class="font-medium">Edmar Sousa</p>
        </div>

        <div class="text-sm text-neutral-500 font-normal flex justify-between mt-4">
            <p>CPF/CNPJ</p>
            <p class="font-medium">***.123.345-**</p>
        </div>

        <div class="w-full h-0.5 border-b border-dashed border-neutral-500 mt-6" />


        <p class="text-md text-neutral-900 font-semibold mt-10">
            Quem pagou
        </p>

        <div class="text-sm text-neutral-500 font-normal flex justify-between mt-4">
            <p>Nome</p>
            <p class="font-medium">Edmar Sousa</p>
        </div>

        <div class="text-sm text-neutral-500 font-normal flex justify-between mt-4">
            <p>CPF/CNPJ</p>
            <p class="font-medium">***.123.345-**</p>
        </div>


        <ButtonComponent text="Continuar" button-rounded="full" class="mt-15" />
    </div>

</template>

<script setup lang="ts">

import { Check } from '@lucide/vue';
import ButtonComponent from '../../components/ButtonComponent.vue';




</script>