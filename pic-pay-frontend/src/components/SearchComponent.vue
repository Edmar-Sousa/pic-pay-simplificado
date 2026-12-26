<script setup lang="ts">

import { Search } from '@lucide/vue';
import InputComponent from './InputComponent.vue';

</script>

<template>

    <InputComponent
        id="input-search"
        type="text"
        label="Buscar no PicPay"
        :allow-clean="false"
        :class="$attrs.class"
    >
        <template #icon-before>
            <Search :size="20" />
        </template>
    </InputComponent>

</template>

