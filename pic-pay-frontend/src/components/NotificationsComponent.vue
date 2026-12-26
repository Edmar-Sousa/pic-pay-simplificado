<script setup lang="ts">

import { Bell } from '@lucide/vue';


defineProps<{
    hasNotification?: boolean
}>()

</script>

<template>

    <button class="min-w-10 h-10 bg-gray-100 text-neutral-900 rounded-full relative flex items-center justify-center">
        <Bell :size="20"/>
        <span 
            class="w-3 h-3 bg-red-400 rounded-full absolute top-0 right-0" 
            v-show="hasNotification">
        </span>
    </button>

</template>

