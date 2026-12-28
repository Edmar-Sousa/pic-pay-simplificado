<template>

    <Teleport to="body">
        <div class="fixed top-0 left-0 right-0 bottom-0 bg-white">
            <div class="absolute top-0 bottom-0 left-0 right-0 w-full flex flex-col justify-end px-10 py-16 max-w-150 mx-auto">
                <Transition name="slide-fade" mode="out-in">
                    <p :key="currentMessage" class="text-2xl text-neutral-900 font-semibold">
                        {{ currentMessage }}
                    </p>
                </Transition>
            </div>
        </div>
    </Teleport>

</template>

<script setup lang="ts">

import { onUnmounted, shallowRef } from 'vue';


const messages = [
    'Validando sua senha...',
    'Verificando saldo disponível...',
    'Finalizando transferência...',
]

const currentIndex = shallowRef(0)
const currentMessage = shallowRef(messages[0])

let internalId: ReturnType<typeof setInterval> | null = null

const startCycle = () => {
    currentIndex.value = 0
    currentMessage.value = messages[0]

    internalId = setInterval(() => {
        currentIndex.value = (currentIndex.value + 1) % messages.length
        currentMessage.value = messages[currentIndex.value]
    }, 1800)
}

startCycle()

onUnmounted(() => {
    if (internalId)
        clearInterval(internalId)
})

</script>


<style>

.pix-status-container {
  height: 28px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.slide-fade-enter-from {
  opacity: 0;
  transform: translateY(14px);
}

.slide-fade-leave-to {
  opacity: 0;
  transform: translateY(-14px);
}

</style>
