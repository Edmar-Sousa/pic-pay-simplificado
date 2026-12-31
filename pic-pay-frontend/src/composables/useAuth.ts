import axios from 'axios'
import { api } from '../services/api'

import type { 
    ApiResponseError, 
    AuthResponseType 
} from '../services/types'

import { useAuthStore } from '../stores/authStore'


export function useAuth() {

    const { isInitialized, setInitialized, setAccessToken } = useAuthStore()



    const refreshToken = async (): Promise<[AuthResponseType | null, ApiResponseError | null]> => {
        try {
            const response = await api.post('/auth/refresh')
            
            return [
                response.data as AuthResponseType, 
                null
            ]
        }
        catch (err) {
            if (axios.isAxiosError(err)) {
                return [
                    null, 
                    err.response?.data as ApiResponseError
                ]
            }

            return [
                null, 
                { 
                    message: 'Erro desconhecido', 
                    errors: [] 
                } as ApiResponseError
            ]

        }
    }


    const checkRefreshToken = async () => {
        const [authData, err] = await refreshToken()

        if (err) {
            setInitialized()
            return
        }

        console.log(authData)
        setInitialized()
    }


    return {
        checkRefreshToken,
        isInitialized,
        setAccessToken,
    }
}
