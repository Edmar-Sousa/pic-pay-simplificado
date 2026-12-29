<template>

    <button 
        :class="buttonStyle" 
        @click="$emit('click')"
        :disabled="disabled">
            <template v-if="!isLoadding">
                {{ text }}
            </template>

            <template v-else>
                <div :class="loaddingStyle" />
            </template>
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
    },

    disabled: {
        type: Boolean,
        default: false,
    },

    isLoadding: {
        type: Boolean,
        default: false,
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

const loaddingStyles: ButtonsStylesType = {
    'primary': 'border-t-gray-400 border-gray-100',
    'secondary': 'border-t-primary border-gray-300'
}

const loaddingStyle = computed(() => {
    return [
        loaddingStyles[props.buttonStyle],
        'w-5 h-5 rounded-full border-4 spin',
    ]
})

const buttonStyle = computed(() => {
    return [
        attrs.class,
        buttonsStyles[props.buttonStyle],
        buttonRounded[props.buttonRounded],
        'w-full p-3 font-medium font-roboto cursor-pointer flex items-center justify-center',
    ]

})

</script>
