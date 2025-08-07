import { ref, onMounted, onUnmounted } from 'vue'

export function useScrollReveal(selectors: string[] = []) {
  const visibilityMap = ref<Record<string, boolean>>({})

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const target = entry.target as HTMLElement
          const key = target.dataset.revealKey || ''
          if (key) {
            visibilityMap.value[key] = true
          }
        }
      })
    },
    {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px',
    }
  )

  onMounted(() => {
    setTimeout(() => {
      selectors.forEach((selector) => {
        const elements = document.querySelectorAll(selector)
        elements.forEach((el) => {
          const key = el.getAttribute('data-reveal-key') || ''
          if (key) {
            visibilityMap.value[key] = false
            observer.observe(el)
          }
        })
      })
    }, 100)
  })

  onUnmounted(() => {
    observer.disconnect()
  })

  return { visibilityMap }
}
