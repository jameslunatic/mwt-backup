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
                            <!-- 2. Republic of the Philippines - Trajan Pro Font - 14 pt -->
                            <span class="font-trajan uppercase text-[14px] leading-tight text-gray-700">Republic of the Philippines</span>
                            <!-- 3. Line - Same length as the Dept. name (1 or 2 pixels) -->
                            <span class="block h-[1px] bg-gray-400 my-1 w-full max-w-[350px]"></span>
                            <!-- 4. Department Name - Clickable, links to home - Trajan Pro Font - 12 pt -->
                            <a href="/" class="font-trajan text-[12px] text-gray-900 font-bold hover:underline w-fit">{{ agencyName }}</a>
                            <!-- 5. Agency Name - Clickable, links to home - Trajan Pro Font - 24 pt -->
                            <a href="/" class="font-trajan text-[24px] text-gray-900 font-bold hover:underline w-fit">{{ agencyName }}</a>
                            <!-- 6. Tagline - Trajan Pro Font - 12 pt -->
                            <span class="font-trajan text-[12px] text-gray-600">{{ agencyTagline }}</span>
                        </div>
                    </div>
                    <!-- 7. Clock - should be like this -->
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
import { ref, onMounted, onUnmounted, computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

const page = usePage()
const siteSettings = page.props.siteSettings || {}

const currentDate = ref('')
const currentTime = ref('')
let timer: number | null = null

// Dynamic content from site settings
const agencyName = computed(() => siteSettings.agency_name || 'Municipality of Camarines Sur')
const agencyTagline = computed(() => siteSettings.agency_tagline || 'Province of Camarines Sur')

const updateDateTime = () => {
    const now = new Date()
    
    // Format date to match the image format (e.g., "WEDNESDAY, JULY 30, 2025")
    const options: Intl.DateTimeFormatOptions = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    }
    currentDate.value = now.toLocaleDateString('en-US', options).toUpperCase()
    
    // Format time to match the image format (e.g., "12:53:56")
    currentTime.value = now.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false
    })
}

onMounted(() => {
    // Update immediately
    updateDateTime()
    
    // Update every second
    timer = setInterval(updateDateTime, 1000)
})

onUnmounted(() => {
    // Clean up timer when component is destroyed
    if (timer) {
        clearInterval(timer)
    }
})
</script>