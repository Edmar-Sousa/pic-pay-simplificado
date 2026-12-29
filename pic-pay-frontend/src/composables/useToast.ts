import { toast } from 'vue3-toastify'

export function useToast() {

    const toastSuccess = (message: string) => {
        toast(message, { 
            autoClose: 2000, 
            type: toast.TYPE.SUCCESS,
            position: toast.POSITION.TOP_RIGHT,
        })
    }

    const toastError = (message: string) => {
        toast(message, { 
            autoClose: 2000, 
            type: toast.TYPE.ERROR,
            position: toast.POSITION.TOP_RIGHT,
        })
    }

    return {
        toastSuccess,
        toastError,
    }
}
