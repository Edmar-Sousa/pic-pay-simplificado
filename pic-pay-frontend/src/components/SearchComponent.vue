<script setup lang="ts">

import { Search } from '@lucide/vue';

</script>

<template>

    <div class="flex items-center gap-2 bg-gray-100 p-2 rounded-full">
        <Search :size="20" />
        <input class="focus:outline-0 flex-1 w-full font-roboto text-sm" placeholder="Buscar no PicPay" />
    </div>

</template>

