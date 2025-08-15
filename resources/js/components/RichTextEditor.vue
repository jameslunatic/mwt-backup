<script setup lang="ts">
import { onMounted, onBeforeUnmount, ref, watch } from 'vue'

// Lightweight Quill integration via CDN to avoid adding NPM deps immediately.
// This component will dynamically load Quill from CDN if not present.
// Emits HTML content through v-model.

const props = defineProps<{
  modelValue: string
  placeholder?: string
  compact?: boolean
}>()

const emit = defineEmits<{
  (e: 'update:modelValue', value: string): void
}>()

const editorEl = ref<HTMLDivElement | null>(null)
let quill: any = null

function ensureQuillLoaded(): Promise<void> {
  return new Promise((resolve, reject) => {
    if ((window as any).Quill) return resolve()

    const link = document.createElement('link')
    link.rel = 'stylesheet'
    // Upgrade to Quill 2 to avoid deprecated DOM mutation events
    link.href = 'https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css'
    document.head.appendChild(link)

    const script = document.createElement('script')
    script.src = 'https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.min.js'
    script.async = true
    script.onload = () => resolve()
    script.onerror = () => reject(new Error('Failed to load Quill'))
    document.body.appendChild(script)
  })
}

onMounted(async () => {
  await ensureQuillLoaded()
  const Quill = (window as any).Quill
  if (!editorEl.value) return

  quill = new Quill(editorEl.value, {
    theme: 'snow',
    placeholder: props.placeholder || 'Write your content... ',
    modules: {
      toolbar: [
        [{ header: [1, 2, 3, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ list: 'ordered' }, { list: 'bullet' }],
        [{ script: 'sub' }, { script: 'super' }],
        [{ indent: '-1' }, { indent: '+1' }],
        [{ align: [] }],
        ['blockquote', 'code-block'],
        ['link', 'image', 'video'],
        ['clean']
      ]
    }
  })

  // Set initial content
  if (props.modelValue) {
    quill.root.innerHTML = props.modelValue
  }

  quill.on('text-change', () => {
    const html = quill.root.innerHTML
    emit('update:modelValue', html)
  })
})

onBeforeUnmount(() => {
  quill = null
})

// Keep external v-model in sync if changed programmatically
watch(
  () => props.modelValue,
  (val) => {
    if (!quill) return
    const current = quill.root.innerHTML
    if (val !== current) {
      quill.root.innerHTML = val || ''
    }
  }
)
</script>

<template>
  <div :class="['rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800', compact ? 'p-0' : 'p-0']">
    <div ref="editorEl" class="min-h-[220px]"></div>
  </div>
</template>

<style scoped>
/***** Improve contrast in dark mode *****/
:deep(.ql-toolbar.ql-snow) {
  border-color: var(--border, #e5e7eb);
}
:deep(.ql-container.ql-snow) {
  border: none;
}
:deep(.ql-editor) {
  min-height: 180px;
}
</style>
