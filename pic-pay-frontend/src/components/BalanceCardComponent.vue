<script setup lang="ts">

import { ChevronRight } from '@lucide/vue'

defineEmits(['transfer'])

</script>

<template>
    <div :class="$attrs.class" class="bg-primary text-white p-4 rounded-2xl font-roboto">
        <a href="#" class="w-full flex items-center justify-between">
            <a class="text-sm">Conta & Extrato</a>
            <ChevronRight :size="18" />
        </a>

        <h2 class="mt-4 font-medium text-xl">
            Saldo <br />
            R$ 123,45
        </h2>

        <button 
            @click="$emit('transfer')" 
            class="bg-white text-black py-2 px-4 mt-5 rounded-full text-sm font-medium">
                Transferir
        </button>
    </div>
</template>

