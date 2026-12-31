
export interface ApiResponseError {
    message: string
    errors: Array<{ [key: string]: string }>
}

export interface DocumentType {
    id: string
    user_id: string
    type: string
    value: string
}

export interface AccountType {
    id: string
    user_id: string
    balance: number
}

export interface RegisterResponseType {
    id: string
    name: string
    email: string
    type: string
    created_at: string
    updated_at: string

    document: DocumentType
    account: AccountType
}

export interface AuthResponseType {
    access_token: string
}
