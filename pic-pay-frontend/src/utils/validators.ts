export function isValidCPF(value: string): boolean {
    const cpf = value.replace(/\D/g, '')
    if (cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) return false

    let sum = 0
    for (let i = 0; i < 9; i++) {
        sum += Number(cpf[i]) * (10 - i)
    }
    let firstCheck = (sum * 10) % 11
    if (firstCheck === 10) firstCheck = 0
    if (firstCheck !== Number(cpf[9])) return false

    sum = 0
    for (let i = 0; i < 10; i++) {
        sum += Number(cpf[i]) * (11 - i)
    }
    let secondCheck = (sum * 10) % 11
    if (secondCheck === 10) secondCheck = 0
    return secondCheck === Number(cpf[10])
}

export function isValidCNPJ(value: string): boolean {
    const cnpj = value.replace(/\D/g, '')
    if (cnpj.length !== 14 || /^(\d)\1{13}$/.test(cnpj)) return false

    const calcDigit = (base: string, weights: number[]) => {
        const sum = base.split('').reduce((acc, num, i) => acc + Number(num) * weights[i], 0)
        const remainder = sum % 11
        return remainder < 2 ? 0 : 11 - remainder
    }

    const firstWeights = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2]
    const secondWeights = [6, ...firstWeights]

    const firstDigit = calcDigit(cnpj.slice(0, 12), firstWeights)
    if (firstDigit !== Number(cnpj[12])) return false

    const secondDigit = calcDigit(cnpj.slice(0, 13), secondWeights)
    return secondDigit === Number(cnpj[13])
}

export function isValidDocument(value: string): boolean {
    const digits = value.replace(/\D/g, '')
    if (digits.length === 11) return isValidCPF(digits)
    if (digits.length === 14) return isValidCNPJ(digits)
    return false
}

export function isCpf(value: string): boolean {
    const digits = value.replace(/\D/g, '')
    return /^\d{11}$/.test(digits)
}
