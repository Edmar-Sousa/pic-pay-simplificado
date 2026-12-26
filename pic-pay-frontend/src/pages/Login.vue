

<template>

    <div class="w-full min-h-screen flex">
        <div 
            class="hidden flex-1 max-w-1/2 bg-cover bg-center lg:block" 
            :style="{ backgroundImage: `url(${LoginImage})`}">
        </div>
        
        <div class="w-full lg:max-w-1/2 mx-auto lg:mx-0 min-h-screen p-6 md:px-12 flex flex-col justify-between">
            <div class="w-full lg:max-w-xl">
                <h3 class="text-2xl text-neutral-900  font-semibold mt-5 font-roboto lg:text-4xl">
                    Faça login na sua conta PicPay Simplificado
                </h3>
    
                <p class="text-base mt-4 font-normal text-neutral-400 font-roboto lg:text-2xl">
                    Acesse sua conta do PicPay Simplificado para fazer transferencias.
                </p>

                <form @submit.prevent method="POST" class="mt-10">
                    <InputComponent 
                        input-style="solid"
                        type="email" 
                        id="user-email" 
                        label="Digite seu e-mail"
                        :error="$v.email.$error ? $v.email.$errors[0]?.$message.toString() : ''"
                        class="mt-4" />
        
                    <InputComponent 
                        input-style="solid"
                        type="password" 
                        id="user-password" 
                        label="Digite sua senha"
                        :error="$v.password.$error ? $v.password.$errors[0]?.$message.toString() : ''"
                        class="mt-4" />
                </form>
            </div>
    
            <div class="w-full lg:max-w-xl">
                <ButtonComponent text="Fazer Registro" button-rounded="full" button-style="secondary" @click="handlerRegister" />
                <ButtonComponent text="Acessar" button-rounded="full" class="mt-4" @click="handlerLogin" />
            </div>
        </div>
    </div>


</template>


<script setup lang="ts">


import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useVuelidate } from '@vuelidate/core'
import { email, helpers, minLength, required } from '@vuelidate/validators'

import InputComponent from '../components/InputComponent.vue'
import ButtonComponent from '../components/ButtonComponent.vue'

import LoginImage from '../assets/login-pic-pay.webp'

interface FormType {
    email: string,
    password: string,
}

const form = ref<FormType>({
    email: '',
    password: '',
})

const rules = {
    email: {
        required: helpers.withMessage('Campo obrigatorio', required),
        email: helpers.withMessage('Informe um e-mail valido', email),
    },
    password: {
        required: helpers.withMessage('Campo obrigatorio', required),
        minLength: helpers.withMessage('O campo deve ter no minimo 6 caracteres', minLength(6))
    },
}


const $v = useVuelidate(rules, form)
const router = useRouter()


async function handlerLogin() {
    await $v.value.$validate()

    if ($v.value.$invalid)
        return

    console.log(form)
}

function handlerRegister() {
    router.push({ name: 'register' })
}


</script>
