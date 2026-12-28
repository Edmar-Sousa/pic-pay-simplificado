<template>

    <Teleport to="body">
        <div 
            v-if="isOpen" 
            class="absolute top-0 left-0 right-0 bottom-0 bg-black/25 lg:flex lg:items-center lg:justify-center">
                <div class="px-5 py-8 bg-white min-h-87.5 rounded-2xl lg:max-w-100 absolute bottom-0 left-0 right-0 lg:relative">
                    <div class="w-full max-w-100 mx-auto">
                        <slot />
            
                        <div class="w-full">
                            <ButtonComponent 
                                text="Continuar" 
                                button-rounded="full" 
                                class="mb-4"
                                @click="$emit('confirm')" />
                            
                            <ButtonComponent 
                                text="Cancelar" 
                                button-rounded="full" 
                                button-style="secondary"
                                @click="$emit('close')" />
                        </div>
                    </div>
                </div>
        </div>
    </Teleport>

</template>

<script setup lang="ts">

import ButtonComponent from '../ButtonComponent.vue'

const isOpen = defineModel({ 
    type: Boolean, 
    default: false
})

const emit = defineEmits([ 'confirm', 'close' ])



</script>