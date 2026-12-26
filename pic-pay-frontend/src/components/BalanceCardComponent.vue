
<template>
    <div :class="$attrs.class" class="bg-primary text-white p-4 rounded-2xl font-roboto">
        <RouterLink to="#" class="w-full flex items-center justify-between">
            <a class="text-base lg:text-xl">Conta & Extrato</a>
            <ChevronRight :size="18" />
        </RouterLink>

        <h2 class="mt-8 font-medium text-2xl lg:text-3xl">
            Saldo <br />
            R$ 123,45
        </h2>

        <ButtonComponent 
            text="Transferir" 
            button-style="secondary" 
            button-rounded="full"
            class="mt-12"
            @click="$emit('transfer')">
        </ButtonComponent>
    </div>
</template>

<script setup lang="ts">

import { ChevronRight } from '@lucide/vue'
import { RouterLink } from 'vue-router'
import ButtonComponent from './ButtonComponent.vue';

defineEmits(['transfer'])

</script>
