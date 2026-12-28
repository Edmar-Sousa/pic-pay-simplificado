<template>

    <div class="w-full">
        <div class="w-full flex items-center h-14 font-roboto relative px-3 border border-gray-400 rounded-full">
            <input 
                type="text" 
                class="flex-1 h-14 p-2 outline-none font-medium"
                :value="formatValue"
                @input="handlerInput" />

            <button class="text-gray-400 cursor-pointer" @click="handlerCleanValue">
                <CircleX />
            </button>
        </div>
    </div>
    
</template>

<script setup lang="ts">

import { computed, ref } from 'vue'
import { CircleX } from '@lucide/vue'


const inputValue = ref(0)
const currencyFormater = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL', minimumFractionDigits: 2 })

const formatValue = computed(
    () => currencyFormater.format(inputValue.value)
)

function handlerInput(event: Event) {
    const target = event.target as HTMLInputElement
    inputValue.value = Number(target.value.replace(/[^0-9]/g, '')) / 100
}

function handlerCleanValue() {
    inputValue.value = 0
}

</script>