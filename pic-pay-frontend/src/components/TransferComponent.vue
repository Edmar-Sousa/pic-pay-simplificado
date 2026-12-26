<template>
    
    <div class="flex gap-4 items-start" :class="$attrs.class">
        <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center">
            <ArrowDown v-if="isInTranfering" :size="20" />
            <ArrowUp v-else :size="20" />
        </div>

        <div class="flex-1">
            <div class="flex-1 flex items-start justify-between">
                <div>
                    <p v-if="!isInTranfering" class="text-base font-medium">Pagamento enviado</p>
                    <p v-else class="text-base font-medium">Pagamento recebido</p>
                    <p class="text-base">{{ user }}</p>
                </div>
    
                <div>
                    <p class="text-sm">{{ hour }}</p>
                </div>
            </div>

            <div class="mt-2 flex w-full items-center justify-between text-base">
                <p class="text-gray-500">Saldo</p>
                <p :class="balanceStyle"> 
                    {{ balanceSimbols }}
                    R$ {{ decimalValue }}
                </p>
            </div>
        </div>
    </div>

</template>

<script setup lang="ts">
import { ArrowDown, ArrowUp } from '@lucide/vue';
import { computed } from 'vue';


const props = defineProps({
    type: {
        type: String,
        validator: (v: string) => ['in', 'out'].includes(v)
    },
    user: {
        type: String,
        required: true,
    },
    date: {
        type: Date,
        required: true,
    },
    value: {
        type: Number,
        required: true,
    }
})


const isInTranfering = computed(() => props.type == 'in')
const decimalValue = computed(() => (props.value / 100).toFixed(2))
const balanceSimbols = computed(() => isInTranfering.value ? '+' : '-')

const balanceStyle = computed(() => isInTranfering.value ? 'text-green-400' : 'text-red-400')

const hour = computed(() => {
    const minutes = props.date.getSeconds()
    const hour = props.date.getHours()

    return hour.toString().padStart(2, '0') + ':' + minutes.toString().padStart(2, '0')
})


</script>
