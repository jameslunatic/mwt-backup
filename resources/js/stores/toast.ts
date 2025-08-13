import { ref } from 'vue'

export type ToastType = 'success' | 'error' | 'info' | 'warning'

export interface Toast {
  id: number
  message: string
  type: ToastType
  timeout?: number
}

const toasts = ref<Toast[]>([])
let idCounter = 1

export function showToast(message: string, type: ToastType = 'info', timeout = 2500) {
  const id = idCounter++
  const t: Toast = { id, message, type, timeout }
  toasts.value.push(t)
  if (timeout && timeout > 0) {
    setTimeout(() => dismissToast(id), timeout)
  }
}

export function dismissToast(id: number) {
  toasts.value = toasts.value.filter(t => t.id !== id)
}

export function useToasts() {
  return { toasts, showToast, dismissToast }
}
