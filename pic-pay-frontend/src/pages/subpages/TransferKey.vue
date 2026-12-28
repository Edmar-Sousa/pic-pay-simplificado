<template>

    <div class="flex-1 flex flex-col justify-between">
        <div>
            <h2 class="text-2xl text-neutral-900 font-semibold mt-8 font-roboto lg:text-4xl">
                Faça sua tranferencia
            </h2>

            <p class="text-base mt-6 font-normal text-neutral-400 font-roboto lg:text-2xl">
                Digite o email, CPF ou CNPJ do destinatario, 
                para continuar com a transferencia.
            </p>
        </div>

        <form @submit.prevent method="POST">
            <InputComponent 
                type="text" 
                label="CPF, CNPJ ou e-mail" 
                id="tranfer-key"
                is-document />
        </form>

        <ButtonComponent 
            text="Continuar" 
            button-rounded="full" 
            @click="handlerCloseOrOpenModal(true)" />
    </div>

    <BaseModal 
        v-model="modalIsOpen"
        @close="handlerCloseOrOpenModal(false)" 
        @confirm="handlerConfirm">
            <p class="text-xl font-semibold text-neutral-900 font-roboto mb-8">
                Você quer fazer fazer uma transferencia para Edmar Sousa?
            </p>

            <p class="text-base text-neutral-400 font-roboto mb-5">
                Confirmar transferencia para Edmar Sousa, na instituição PicPay?
            </p>
    </BaseModal>

</template>

<script setup lang="ts">

import { shallowRef } from 'vue'
import { useRouter } from 'vue-router'

import InputComponent from '../../components/InputComponent.vue'
import ButtonComponent from '../../components/ButtonComponent.vue'
import BaseModal from '../../components/modals/BaseModal.vue'


const router = useRouter()
const modalIsOpen = shallowRef(false)

function handlerCloseOrOpenModal(open: boolean) {
    modalIsOpen.value = open
}

function handlerConfirm() {
    handlerCloseOrOpenModal(false)
    router.push({ name: 'value' })
}

</script>
