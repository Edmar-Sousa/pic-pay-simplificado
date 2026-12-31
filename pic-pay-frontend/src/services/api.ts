import axios, { AxiosError, type InternalAxiosRequestConfig } from "axios"
import type { AuthResponseType } from "./types"
import { useAuth } from "../composables/useAuth"


interface CustomAxiosRequestConfig extends InternalAxiosRequestConfig {
    _retry?: boolean
}

interface FailedQueueItem {
    resolve: (token: string | null) => void
    reject: (error: unknown) => void
}


const api = axios.create({
    baseURL: import.meta.env.VITE_API_URL,
    timeout: 3000,
    withCredentials: true,

    headers: {
        'Content-Type': 'application/json',
    }
})

let isRefreshing = false
let failedQueue: FailedQueueItem[] = []


const processQueue = (error: unknown, token: string | null = null) => {
    failedQueue.forEach((prom) => {
        if (error) prom.reject(error)
        else prom.resolve(token)
    })

    failedQueue = []
}

api.interceptors.response.use(
    (response) => response,
    async (err: AxiosError) => {
        const originalRequest = err.config as CustomAxiosRequestConfig | undefined


        if (
            originalRequest &&
            err.response?.status == 401 &&
            !originalRequest?._retry &&
            !originalRequest?.url?.includes('/refresh')
        ) {

            if (isRefreshing) {
                return new Promise<string | null>(
                    (resolve, reject) => failedQueue.push({ resolve, reject })
                )
                .then((token) => {
                    if (token && originalRequest.headers) {
                        originalRequest.headers.Authorization = `Bearer ${token}`
                    }

                    return api(originalRequest)
                })
                .catch((queueError) => Promise.reject(queueError))
            }

            originalRequest._retry = true
            isRefreshing = true

            const { setAccessToken, clearAuth } = useAuth()

            try {
                const { data } = await api.post<AuthResponseType>('/refresh')
                const newAccessToken = data.access_token

                setAccessToken(newAccessToken)
                api.defaults.headers.common.Authorization = `Bearer ${newAccessToken}`
                originalRequest.headers.Authorization = `Bearer ${newAccessToken}`

                processQueue(null, newAccessToken)

                return api(originalRequest)
            }
            catch (refreshError) {
                processQueue(refreshError, null)
                clearAuth()
                return Promise.reject(refreshError)
            }

            finally {
                isRefreshing = false
            }
        }

        return Promise.reject(err)
    }
)


export { api }
