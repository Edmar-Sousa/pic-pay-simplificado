<template>

    <button 
        :class="buttonStyle" 
        @click="$emit('click')">
            {{ text }}
    </button>

</template>

<script setup lang="ts">
import { computed, useAttrs } from 'vue';


defineEmits([ 'click' ])

const attrs = useAttrs()

const props = defineProps({
    text: {
        type: String,
    },
    buttonStyle: {
        type: String,
        default: 'primary',
        validator: (v: string) => ['primary', 'secondary'].includes(v)
    },
    buttonRounded: {
        type: String,
        default: 'xl',
        validator: (v: string) => ['xl', 'full'].includes(v)
    }
})

interface ButtonsStylesType {
    [key: string]: string
}

const buttonsStyles: ButtonsStylesType = {
    'primary': 'bg-primary text-white',
    'secondary': 'bg-gray-100 text-neutral-900'
}

const buttonRounded: ButtonsStylesType = {
    'xl': 'rounded-xl',
    'full': 'rounded-full',
}

const buttonStyle = computed(() => {

    return [
        attrs.class,
        buttonsStyles[props.buttonStyle],
        buttonRounded[props.buttonRounded],
        'w-full p-3 font-medium font-roboto cursor-pointer',
    ]

})

</script>
