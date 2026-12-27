<template>

    <div class="flex-1 flex flex-col justify-between">
        <div>
            <h2 class="text-2xl text-neutral-900 font-semibold mt-8 font-roboto lg:text-4xl">
                Faça sua tranferencia
            </h2>

            <p class="text-base mt-6 font-normal text-neutral-400 font-roboto lg:text-2xl">
                Digite o valor que deseja transferir para Edmar Sousa.
            </p>
        </div>

        <form @submit.prevent method="POST">
            <CurrencyComponent />
        </form>

        <ButtonComponent text="Continuar" button-rounded="full" />
    </div>

</template>

<script setup lang="ts">

import CurrencyComponent from '../../components/CurrencyComponent.vue';
import ButtonComponent from '../../components/ButtonComponent.vue'

</script>
