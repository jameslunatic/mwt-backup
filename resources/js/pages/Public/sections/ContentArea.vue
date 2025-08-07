<template>
    <div class="ContentArea">
        <!-- 4. Content Area - Two Column Layout -->
        <div class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="grid lg:grid-cols-4 gap-8">
                    <!-- Main Content Area (3 columns) -->
                    <div class="lg:col-span-3">
                        <div class="bg-white rounded-lg shadow-lg p-8">
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">{{ contentTitle }}</h2>
                            
                            <div class="prose max-w-none">
                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    Welcome to the official website of the Municipality of Camarines Sur. We are committed to providing 
                                    efficient and transparent public service to our constituents. Our municipality is dedicated to 
                                    fostering sustainable development, preserving our rich cultural heritage, and improving the quality 
                                    of life for all our residents.
                                </p>
                                
                                <!-- News Section -->
                                <h3 class="text-2xl font-bold text-gray-900 mb-6">{{ contentTitle }}</h3>
                                <div v-if="loading" class="space-y-6">
                                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                                        <div class="flex">
                                            <div class="w-1/3 bg-gray-200 animate-pulse h-32"></div>
                                            <div class="w-2/3 p-4">
                                                <div class="h-4 bg-gray-200 rounded animate-pulse mb-2"></div>
                                                <div class="h-3 bg-gray-200 rounded animate-pulse mb-3"></div>
                                                <div class="h-3 bg-gray-200 rounded animate-pulse mb-3"></div>
                                                <div class="flex items-center justify-between">
                                                    <div class="h-3 bg-gray-200 rounded animate-pulse w-24"></div>
                                                    <div class="h-3 bg-gray-200 rounded animate-pulse w-20"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-else-if="news.length === 0" class="text-center py-8">
                                    <p class="text-gray-500">No news available at the moment.</p>
                                </div>
                                <div v-else class="space-y-6">
                                    <div 
                                        v-for="(item, index) in news" 
                                        :key="index"
                                        class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow"
                                    >
                                        <div class="flex">
                                            <div class="w-1/3">
                                                <img 
                                                    :src="(item.image || '/images/logo.png') + '?t=' + Date.now()"<thinking>
The attempt to overwrite the entire ContentArea.vue file failed due to the large size and complexity of the file. The editing tool requires precise diff-based edits rather than full file replacements.

I will instead perform targeted incremental edits using the diff format to fix the TypeScript errors. This will involve:

1. Adding the TypeScript interfaces near the top of the script section.
2. Typing the news and events refs.
3. Fixing the image error event handler with proper type casting.
4. Typing the siteSettings object.

I will locate the relevant parts of the file and provide precise search/replace blocks for each change.
</thinking>

<create_file>
<path>temp_diff_for_contentarea.txt</path>
<content>
```
<<<<<<< <script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import MunicipalityMap from './MunicipalityMap.vue'
=======

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import MunicipalityMap from './MunicipalityMap.vue'

// Type definitions
interface NewsItem {
    id?: number
    title: string
    excerpt: string
    image?: string
    published_at: string
    slug: string
    content?: string
}

interface EventItem {
    id?: number
    title: string
    excerpt: string
    image?: string
    start_date: string
    end_date?: string
    location?: string
    slug: string
}

interface SiteSettings {
    content_area_title?: string
    content_area_subtitle?: string
    [key: string]: any
}
>>>>>>> <script setup lang="ts">
```

```
<<<<<<< const props = withDefaults(defineProps<Props>(), {
    events: () => []
})

const page = usePage()
const siteSettings = page.props.siteSettings || {}

const selectedArchiveMonth = ref('')
const news = ref([])
const events = ref(props.events || [])
const loading = ref(true)
const eventsLoading = ref(false) // Set to false since we're getting events from props
======= const props = withDefaults(defineProps<{ events?: EventItem[] }>(), {
    events: () => []
})

const page = usePage()
const siteSettings = page.props.siteSettings as SiteSettings || {}

const selectedArchiveMonth = ref('')
const news = ref<NewsItem[]>([])
const events = ref(props.events || [])
const loading = ref(true)
const eventsLoading = ref(false) // Set to false since we're getting events from props
>>>>>>> const props = withDefaults(defineProps<Props>(), {
    events: () => []
})
```

```
<<<<<<< <img 
    :src="(item.image || '/images/logo.png') + '?t=' + Date.now()" 
    :alt="item.title" 
    class="w-full h-32 object-cover"
    @error="$event.target.src = '/images/logo.png'"
/>
======= <img 
    :src="(item.image || '/images/logo.png') + '?t=' + Date.now()" 
    :alt="item.title" 
    class="w-full h-32 object-cover"
    @error="($event.target as HTMLImageElement).src = '/images/logo.png'"
/>
>>>>>>> <img 
    :src="(item.image || '/images/logo.png') + '?t=' + Date.now()" 
    :alt="item.title" 
    class="w-full h-32 object-cover"
    @error="$event.target.src = '/images/logo.png'"
/>
