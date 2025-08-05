<template>
  <div class="masthead">
    <!-- 2. Mast Head - 140px height -->
    <div class="h-[140px] bg-white border-b border-gray-200">
      <div class="container mx-auto h-full px-4">
        <div class="flex h-full items-center justify-between">
          <div class="flex items-center space-x-3">
            <!-- 1. Agency Logo - Links to home - 100 pixels (height) -->
            <a href="/">
              <img 
                src="/images/logo.png" 
                alt="Agency Logo" 
                class="w-[100px] h-[100px] rounded-lg object-cover ml-[13px] mr-[16px] my-[20px]"
              />
            </a>
            <div class="flex flex-col">
              <!-- 2. Republic of the Philippines  -->
              <span class="font-trajan uppercase text-[14px] leading-tight text-gray-700">
                Republic of the Philippines
              </span>

              <!-- 3. Line - Same length as the Dept. name (1 or 2 pixels) -->
              <span class="block h-[1px] bg-gray-400 my-1 w-full max-w-[350px]"></span>

              <!-- 4. Department/Municipality Name -->
              <a href="/" class="font-trajan text-[24px] text-gray-900 font-bold hover:underline w-fit">
                {{ title }}
              </a>

              <!-- 5. Tagline -->
              <span class="font-trajan text-[18px] text-gray-600">
                {{ subtitle }}
              </span>
            </div>
          </div>

          <!-- 6. Clock Display -->
          <div class="flex flex-col items-end">
            <span class="font-trajan text-xs text-gray-500 mt-1">Philippine Standard Time</span>
            <span class="font-trajan text-[15px] text-gray-700"> {{ currentDate }}</span>
            <span class="font-trajan text-[18px] text-gray-700"> {{ currentTime }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted, defineProps } from 'vue'
import { usePage } from '@inertiajs/vue3'

// Props from parent
const props = defineProps({
  siteTitle: {
    type: String,
    default: ''
  },
  siteTitleSmall: {
    type: String,
    default: ''
  }
})

// Fallback to page props if not passed
const page = usePage()
const siteSettings = page.props.siteSettings || {}

// Final title and subtitle based on priority: props > siteSettings > defaults
const title = computed(() =>
  props.siteTitle || siteSettings.agency_name || 'Municipality of Camarines Sur'
)

const subtitle = computed(() =>
  props.siteTitleSmall || siteSettings.agency_tagline || 'Province of Camarines Sur'
)

// Date & Time
const currentDate = ref('')
const currentTime = ref('')
let timer: number | null = null

const updateDateTime = () => {
  const now = new Date()

  currentDate.value = now.toLocaleDateString('en-US', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  }).toUpperCase()

  currentTime.value = now.toLocaleTimeString('en-US', {
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    hour12: false
  })
}

onMounted(() => {
  updateDateTime()
  timer = setInterval(updateDateTime, 1000)
})

onUnmounted(() => {
  if (timer) clearInterval(timer)
})
</script>
