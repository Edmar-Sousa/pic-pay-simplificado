<template>

    <div class="w-full" :class="$attrs.class">
        <div 
            class="w-full flex items-center h-14 font-roboto relative px-3 border border-gray-400 rounded-full" 
            :class="$attrs.class">

                <slot name="icon-before" />

                <input 
                    :type="type" 
                    class="flex-1 h-14 p-2 outline-none font-medium" 
                    :id="id"
                    :value="inputValue"
                    :disabled="isDisabled"
                    :placeholder="label"
                    @focusin="handlerFocus"
                    @focusout="handlerFocus"
                    @input="handleInput" />

                <button class="text-gray-400" @click="handlerClearField" v-show="allowClean && isFieldFill">
                    <CircleX />
                </button>
        </div>
        
        <small v-show="error" class="text-red-500 text-xs">
            {{ error }}
        </small>
    </div>
</template>


<script setup lang="ts">

import { CircleX } from '@lucide/vue';
import { computed, shallowRef } from 'vue';

const props = defineProps({
    id: {
        type: String,
        required: true,
    },
    type: {
        type: String,
        required: true,
        validation: (v: string) => ['text', 'password', 'email'].includes(v),
    },
    inputStyle: {
        type: String,
        default: 'border',
        validation: (v: string) => ['border', 'solid'].includes(v),
    },
    label: {
        type: String,
    },
    isDocument: {
        type: Boolean,
    },
    error: {
        type: String,
        required: false,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    allowClean: {
        type: Boolean,
        default: true,
    }
})

interface InputComponentModelType {
    type: 'text' | 'email' | 'cpf' | 'cnpj',
    value: string
}

const model = defineModel<InputComponentModelType>({ 
    default: () => ({
        type: 'text',
        value: ''
    })
})
const inputValue = shallowRef<string>('')
const inputFocused = shallowRef(false)


const isDisabled = computed(() => props.disabled)
const isFieldFill = computed(() => inputFocused.value || inputValue.value.length)



// LOGIC TO FORMAT INPUT VALUE
function isValidDocumentDigit(value: string) {
    const result = /^([0-9\-\/\-\.]+)$/.test(value.trim())
    return result
}

function getFormatedValue(key: string, value: string): string {

    if (key == 'email')
        return value

    const cleaned = value.replace(/[^0-9]/g, '')

    if (key == 'cpf' && cleaned.length == 11)
        return cleaned.replace(/^(\d{3})(\d{3})(\d{3})(\d{2})$/, '$1.$2.$3-$4')

    else if (key == 'cnpj' && cleaned.length == 14)
        return cleaned.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})$/, '$1.$2.$3/$4-$5')

    else if (key == 'text' && isValidDocumentDigit(value))
        return cleaned

    return value
}

function getKeyType(value: string): string {
    const isNumbersOnly = isValidDocumentDigit(value)

    if (isNumbersOnly) {
        const numbersOnly = value.replace(/[^0-9]/g, '')
        return numbersOnly.length == 11 ? 'cpf' : 'cnpj'
    }

    const isEmail = value.includes('@')
    return isEmail ? 'email' : 'text'
}


// LOGIC TO UPDATE INPUT VALUE
function handleInput(event: Event) {
    const input = event.target as HTMLInputElement
    const value = input.value

    let finalKey = 'text'
    let finalValue = value

    if (props.isDocument) {
        finalKey = getKeyType(value)
        finalValue = getFormatedValue(finalKey, value)
    }

    inputValue.value = finalValue
    model.value = {
        type: 'text',
        value: inputValue.value
    }
}

function handlerFocus() {
    inputFocused.value = !inputFocused.value
}

function handlerClearField() {
    inputValue.value = ''
    model.value = {
        type: 'text',
        value: inputValue.value
    }
}

</script>

