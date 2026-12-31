import { defineStore } from "pinia";
import { computed, ref, shallowRef } from "vue";


export const useAuthStore = defineStore('auth-store', () => {

    const accessToken = ref<string>('')
    const initialized = shallowRef(false)

    const isInitialized = computed(() => initialized.value)
    const userHaveAccessToken = computed(() => accessToken.value.length > 0)


    const isValidToken = function (token: string) {
        const base64Url = token.split('.')[1]
        const payload = JSON.parse(atob(base64Url))

        return payload
    }


    const setAccessToken = function (token: string) {
        accessToken.value = token
    }

    const setInitialized = function () {
        initialized.value = true
    }



    return {
        accessToken,
        isInitialized,
        userHaveAccessToken,

        setInitialized,
        setAccessToken,
        isValidToken,
    }
})
