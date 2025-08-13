<script setup lang="ts">
import { useToasts } from '@/stores/toast'
import { CheckCircle2, AlertTriangle, Info, X } from 'lucide-vue-next'

const { toasts, dismissToast } = useToasts()

function iconFor(type: string) {
  switch (type) {
    case 'success': return CheckCircle2
    case 'warning': return AlertTriangle
    case 'error': return AlertTriangle
    default: return Info
  }
}
</script>

<template>
  <teleport to="body">
    <div class="fixed inset-0 pointer-events-none z-[1000]">
      <div class="absolute right-4 top-4 flex w-full max-w-sm flex-col gap-3">
        <div v-for="t in toasts" :key="t.id" class="pointer-events-auto rounded-lg border shadow-lg p-4 flex items-start gap-3"
             :class="[
               'backdrop-blur bg-white/90 dark:bg-gray-800/90',
               'border-gray-200 dark:border-gray-700',
             ]">
          <component :is="iconFor(t.type)" class="h-5 w-5"
            :class="{
              'text-green-600': t.type==='success',
              'text-yellow-600': t.type==='warning',
              'text-red-600': t.type==='error',
              'text-blue-600': t.type==='info',
            }"/>
          <div class="flex-1 text-sm text-gray-800 dark:text-gray-200">{{ t.message }}</div>
          <button class="rounded p-1 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700" @click="dismissToast(t.id)">
            <X class="h-4 w-4" />
          </button>
        </div>
      </div>
    </div>
  </teleport>
</template>
