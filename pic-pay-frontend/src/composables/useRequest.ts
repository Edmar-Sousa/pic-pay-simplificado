import { shallowRef, computed } from 'vue'
import axios, { type AxiosResponse, type AxiosError, type AxiosRequestConfig } from 'axios'
import { api } from '../services/api'

export type RequestStatus = 'IDLE' | 'PENDING' | 'SUCCESS' | 'ERROR'


export type RequestState<T, E> =
    | {
        status: 'IDLE'
        data: null
        error: null
        statusCode: null
        headers: null
    }
    | {
        status: 'PENDING'
        data: null
        error: null
        statusCode: null
        headers: null
    }
    | {
        status: 'SUCCESS'
        data: T
        error: null
        statusCode: number
        headers: AxiosResponse['headers']
    }
    | {
        status: 'ERROR'
        data: null
        error: E
        statusCode: number | null
        headers: AxiosResponse['headers'] | null
    }

const initialState = <T, E>(): RequestState<T, E> => ({
    status: 'IDLE',
    data: null,
    error: null,
    statusCode: null,
    headers: null,
})

export function useRequest<TData = unknown, TError = unknown>() {

    const state = shallowRef<RequestState<TData, TError>>(initialState())

    const isIdle = computed(() => state.value.status === 'IDLE')
    const isPending = computed(() => state.value.status === 'PENDING')
    const isSuccess = computed(() => state.value.status === 'SUCCESS')
    const isError = computed(() => state.value.status === 'ERROR')


    const handlerError = (error: string) => {
        return { 
            message: error, 
            errors: []
        }
    }

    const execute = async (requestFn: () => Promise<AxiosResponse<TData>>) => {
        state.value = {
            status: 'PENDING',
            data: null,
            error: null,
            statusCode: null,
            headers: null,
        }

        try {
            const response = await requestFn()

            state.value = {
                status: 'SUCCESS',
                data: response.data,
                error: null,
                statusCode: response.status,
                headers: response.headers,
            }

            return response.data
        } 

        catch (err) {
            if (axios.isAxiosError(err)) {
                const axiosError = err as AxiosError<TError>

                state.value = {
                    status: 'ERROR',
                    data: null,
                    error: axiosError.response?.data as TError,
                    statusCode: axiosError.response?.status ?? null,
                    headers: axiosError.response?.headers ?? null,
                }
            } else {
                state.value = {
                    status: 'ERROR',
                    data: null,
                    error: err instanceof Error 
                        ? handlerError(err.message) as TError 
                        : handlerError('Erro desconhecido') as TError,
                    statusCode: null,
                    headers: null,
                }
            }

            return null
        }
    }

    const post = (url: string, payload?: unknown, config?: AxiosRequestConfig) => {
        return execute(() => api.post<TData>(url, payload, config))
    }

    const get = (url: string, config?: AxiosRequestConfig) => {
        return execute(() => api.get<TData>(url, config))
    }

    const reset = () => {
        state.value = initialState()
    }

    return {
        state,
        isIdle,
        isPending,
        isSuccess,
        isError,
        execute,
        
        get,
        post,
        reset,
    }
}