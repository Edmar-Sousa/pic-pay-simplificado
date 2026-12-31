import axios from 'axios'
import { api } from '../services/api'

import type { 
    ApiResponseError, 
    AuthResponseType 
} from '../services/types'

import { useAuthStore } from '../stores/authStore'


export function useAuth() {

    const { setInitialized, setAccessToken } = useAuthStore()

    const clearAuth = () => {
        setAccessToken('')
    }

    const getAccessToken = async (): Promise<[AuthResponseType | null, ApiResponseError | null]> => {
        try {
            const response = await api.post<AuthResponseType>('/auth/refresh')
            
            return [
                response.data, 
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


    const isUserAuthenticated = async () => {
        const [authData, err] = await getAccessToken()

        if (err || !authData)
            return false

        setAccessToken(authData.access_token)
        return true
    }


    return {
        isUserAuthenticated,
        clearAuth,
        setAccessToken,
        setInitialized
    }
}
