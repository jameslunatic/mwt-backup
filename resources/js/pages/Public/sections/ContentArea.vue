<script setup lang="ts">
import { ref, onMounted, onUnmounted, computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import MunicipalityMap from './MunicipalityMap.vue'

interface Props {
    events?: any[]
}

const props = withDefaults(defineProps<Props>(), {
    events: () => []
})

const page = usePage()
const siteSettings = page.props.siteSettings || {}

const selectedArchiveMonth = ref('')
const news = ref([])
const events = ref(props.events || [])
const loading = ref(true)
const eventsLoading = ref(false) // Set to false since we're getting events from props

// Calendar state
const today = new Date()
const calendarMonth = ref(today.getMonth()) // 0-indexed
const calendarYear = ref(today.getFullYear())

const monthNames = [
    'January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December'
]

const calendarHeader = computed(() => {
    if (selectedDate.value) {
        const day = selectedDate.value.getDate()
        return `${monthNames[calendarMonth.value]} ${day}, ${calendarYear.value}`
    }
    return `${monthNames[calendarMonth.value]} ${calendarYear.value}`
})

function prevMonth() {
    if (calendarMonth.value === 0) {
        calendarMonth.value = 11
        calendarYear.value--
    } else {
        calendarMonth.value--
    }
}
function nextMonth() {
    if (calendarMonth.value === 11) {
        calendarMonth.value = 0
        calendarYear.value++
    } else {
        calendarMonth.value++
    }
}

// Dynamic content from site settings
const contentTitle = computed(() => siteSettings.content_area_title || 'Latest News & Updates')
const contentSubtitle = computed(() => siteSettings.content_area_subtitle || 'Stay informed with the latest news and announcements from our municipality.')

const fetchNews = async () => {
    try {
        const response = await fetch(`/api/news?t=${Date.now()}`)
        const data = await response.json()
        news.value = data
    } catch (error) {
        console.error('Error fetching news:', error)
        // Fallback to static news if API fails
        news.value = [
            {
                title: 'Municipal Development Projects',
                excerpt: 'New infrastructure projects are underway to improve our community facilities. These developments will enhance the quality of life for all residents.',
                image: '/images/construction.jpg',
                published_at: '2024-07-30T00:00:00.000000Z'
            },
            {
                title: 'Health Services Enhancement',
                excerpt: 'Enhanced medical services and facilities are now available at our municipal health center. New equipment and trained staff to serve our community better.',
                image: '/images/medical.jpg',
                published_at: '2024-07-28T00:00:00.000000Z'
            },
            {
                title: 'Educational Programs',
                excerpt: 'New scholarship programs and educational initiatives for our youth. Investing in the future of our community through quality education.',
                image: '/images/scholarship1.jpg',
                published_at: '2024-07-25T00:00:00.000000Z'
            }
        ]
    } finally {
        loading.value = false
    }
}

const fetchEvents = async () => {
    // Only fetch if no events are provided via props
    if (props.events && props.events.length > 0) {
        events.value = props.events
        return
    }

    try {
        const response = await fetch(`/api/events?t=${Date.now()}`)
        const data = await response.json()
        events.value = data
    } catch (error) {
        console.error('Error fetching events:', error)
        // Fallback to static events if API fails
        events.value = [
            {
                title: 'Municipal Council Meeting',
                excerpt: 'Regular session to discuss local ordinances and community development projects.',
                image: '/images/logo.png',
                start_date: '2024-08-05T09:00:00.000000Z',
                location: 'Municipal Hall'
            },
            {
                title: 'Health and Wellness Fair',
                excerpt: 'Free health check-ups, vaccinations, and wellness activities for all residents.',
                image: '/images/medical.jpg',
                start_date: '2024-08-12T08:00:00.000000Z',
                location: 'Municipal Plaza'
            },
            {
                title: 'Educational Scholarship Program',
                excerpt: 'Application deadline for municipal scholarship program for deserving students.',
                image: '/images/scholarship1.jpg',
                start_date: '2024-08-19T17:00:00.000000Z',
                location: 'Municipal Office'
            }
        ]
    } finally {
        eventsLoading.value = false
    }
}

const formatDate = (dateString: string) => {
    const date = new Date(dateString)
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    })
}

const formatEventDate = (dateString: string) => {
    const date = new Date(dateString)
    return date.toLocaleDateString('en-US', {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })
}

const showCalendarPopup = ref(false)

const openCalendarPopup = () => {
    showCalendarPopup.value = true
}

const closeCalendarPopup = () => {
    showCalendarPopup.value = false
}

// Helper to get number of days in a month
const daysInMonth = (month: number, year: number) => {
    return new Date(year, month + 1, 0).getDate()
}

// Helper to get the day of week the month starts on (0=Sun, 1=Mon, ...)
const startDayOfMonth = (month: number, year: number) => {
    return new Date(year, month, 1).getDay()
}

const selectedDate = ref<Date | null>(new Date())

const selectDate = (day: number) => {
    calendarMonth.value = calendarMonth.value
    calendarYear.value = calendarYear.value
    selectedDate.value = new Date(calendarYear.value, calendarMonth.value, day)
    closeCalendarPopup()
}

const eventsNearSelectedDate = computed(() => {
    if (!selectedDate.value) {
        return events.value
    }
    const selectedMonth = selectedDate.value.getMonth()
    const selectedYear = selectedDate.value.getFullYear()
    // Filter events where event date is in the same month and year as selected date
    return events.value.filter(event => {
        const eventDate = new Date(event.start_date)
        return eventDate.getMonth() === selectedMonth && eventDate.getFullYear() === selectedYear
    })
})

const navigateToArchive = () => {
    if (selectedArchiveMonth.value) {
        // Navigate to the selected archive month
        window.location.href = `/archives/${selectedArchiveMonth.value}`
    }
}

// Animation state management
const isVisible = ref(false)
const headerVisible = ref(false)
const administrativeVisible = ref(false)
const rightsidebarVisible = ref(false)
const missionVisible = ref(false)
const administrativeOrdersVisible = ref(false)
const executiveOrdersVisible = ref(false)
const onlineServicesVisible = ref(false)
const archiveVisible = ref(false)
const formsVisible = ref(false)
const hoursVisible = ref(false)
const calendarVisible = ref(false)
const showBackToTop = ref(false)

const handleScroll = () => {
  if (window.scrollY > 400) {
    showBackToTop.value = true
  } else {
    showBackToTop.value = false
  }
}

const scrollToTop = () => {
  window.scrollTo({ top: 0, behavior: 'smooth' })
}


// Intersection Observer for scroll animations
onMounted(() => {
    window.addEventListener('scroll', handleScroll)

const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const target = entry.target as HTMLElement
        if (target.classList.contains('header-section')) headerVisible.value = true
        if (target.classList.contains('administrative-section')) administrativeVisible.value = true
        if (target.classList.contains('mission-section')) missionVisible.value = true
        if (target.classList.contains('rightsidebar-section')) rightsidebarVisible.value = true
        if (target.classList.contains('administrativeOrders-section')) administrativeOrdersVisible.value = true
        if (target.classList.contains('executiveOrders-section')) executiveOrdersVisible.value = true
        if (target.classList.contains('onlineServices-section')) onlineServicesVisible.value = true
        if (target.classList.contains('archive-section')) archiveVisible.value = true
        if (target.classList.contains('forms-section')) formsVisible.value = true
        if (target.classList.contains('hours-section')) hoursVisible.value = true
        if (target.classList.contains('calendar-section')) calendarVisible.value = true
      }
    })
  }, observerOptions)

  // Observe sections after component mounts
  setTimeout(() => {
    const sections = document.querySelectorAll('.animate-section')
    sections.forEach(section => observer.observe(section))
    isVisible.value = true
  }, 100)
})

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
})

</script>

<template>
    <div class="ContentArea">
                <!-- Content Area  -->
                <div class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="grid lg:grid-cols-4 gap-8">
                    <!-- Main Content Area -->
                    <div class="lg:col-span-3">
                        <div class="bg-white rounded-lg shadow-lg p-8 header-section animate-section" >
                            <h2 class="text-3xl font-bold text-gray-900 mb-6" :class="[
                                'transition-all duration-800 transform',
                                headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">{{ contentTitle }}</h2>

                            <div class="prose max-w-none about-section animate-section">
                                <p class="text-gray-600 mb-6 leading-relaxed" :class="[
                                'transition-all duration-800 delay-200 transform',
                                headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                    Welcome to the official website of the Municipality of Camarines Sur. We are committed to providing
                                    efficient and transparent public service to our constituents. Our municipality is dedicated to
                                    fostering sustainable development, preserving our rich cultural heritage, and improving the quality
                                    of life for all our residents.
                                </p>

                                <!-- Enhanced Mission and Vision -->
          <div class="mission-section animate-section">
            <div class="grid md:grid-cols-2 gap-8">
              <!-- Mission Card -->
              <div :class="[
                'group relative overflow-hidden rounded-2xl transition-all duration-800 delay-300 transform hover:scale-105',
                missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
              ]">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-blue-700 opacity-90"></div>
                <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>

                <!-- Glassmorphism overlay -->
                <div class="relative backdrop-blur-sm bg-white/10 border border-white/20 rounded-2xl p-8 h-full">
                  <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mr-4">
                      <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                      </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white">Our Mission</h3>
                  </div>

                  <p class="text-blue-50 leading-relaxed text-lg">
                    To provide excellent public service and promote sustainable development for a progressive
                    and resilient community, ensuring the welfare and prosperity of all our constituents.
                  </p>

                  <!-- Decorative elements -->
                  <div class="absolute top-4 right-4 w-20 h-20 border border-white/20 rounded-full opacity-50"></div>
                  <div class="absolute bottom-4 left-4 w-16 h-16 border border-white/20 rounded-full opacity-30"></div>
                </div>
              </div>

              <!-- Vision Card -->
              <div :class="[
                'group relative overflow-hidden rounded-2xl transition-all duration-800 delay-500 transform hover:scale-105',
                missionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
              ]">
                <div class="absolute inset-0 bg-gradient-to-br from-green-500 to-emerald-700 opacity-90"></div>

                <!-- Glassmorphism overlay -->
                <div class="relative backdrop-blur-sm bg-white/10 border border-white/20 rounded-2xl p-8 h-full">
                  <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mr-4">
                      <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                      </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white">Our Vision</h3>
                  </div>

                  <p class="text-green-50 leading-relaxed text-lg">
                    A model municipality known for good governance, economic prosperity, environmental
                    sustainability, and inclusive growth that uplifts the quality of life for all residents.
                  </p>

                  <!-- Decorative elements -->
                  <div class="absolute top-4 right-4 w-20 h-20 border border-white/20 rounded-full opacity-50"></div>
                  <div class="absolute bottom-4 left-4 w-16 h-16 border border-white/20 rounded-full opacity-30"></div>
                </div>
              </div>
            </div>
          </div>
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
                                        v-for="(item, index) in filteredNews"
                                        :key="index"
                                        class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow"
                                    >
                                        <div class="flex">
                                            <div class="w-1/3">
                                                <img
                                                    :src="(item.image || '/images/logo.png') + '?t=' + Date.now()"
                                                    :alt="item.title"
                                                    class="w-full h-32 object-cover"
                                                    @error="handleImageError"
                                                />
                                            </div>
                                            <div class="w-2/3 p-4">
                                                <div class="flex items-center mb-2">
                                                    <span class="inline-block w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                                                    <h4 class="font-semibold text-gray-900">{{ item.title }}</h4>
                                                </div>
                                                <p class="text-gray-600 text-sm mb-3 leading-relaxed">
                                                    {{ item.excerpt }}
                                                </p>
                                                <div class="flex items-center justify-between">
                                                    <span class="text-xs text-gray-500">Posted: {{ formatDate(item.published_at) }}</span>
                                                    <a :href="`/news/${item.slug}`" class="text-xs text-blue-600 hover:text-blue-800 font-medium">Read More →</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Administrative Orders and Executive Orders Section -->
                            <div class="mt-12">
                                <div class="administrative-section animate-section">
                                    <h3 class="text-2xl font-bold text-gray-900 mb-6"
                                            :class="[
                                            'transition-all duration-800 transform',
                                            administrativeVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                            ]">Administrative Orders & Executive Orders</h3>
                                </div>
                                    <div class="grid md:grid-cols-2 gap-6">
                                        <!-- Administrative Orders -->
                                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-lg p-6">
                                            <div class="flex items-center mb-4">
                                                <h4 class="text-lg font-bold text-blue-900 administrativeOrders-section animate-section"
                                                        :class="[
                                                        'transition-all duration-800 delay-200 transform',
                                                        administrativeOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                                        ]">Administrative Orders</h4>
                                            </div>
                                            <div class="space-y-3 administrativeOrders-section animate-section">
                                                <div class="bg-white rounded-lg p-4 shadow-sm"
                                                        :class="[
                                                        'transition-all duration-800 delay-400 transform',
                                                        administrativeOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                                        ]">
                                                    <div class="flex justify-between items-start mb-2">
                                                        <h5 class="font-semibold text-gray-900 text-sm">AO No. 2024-001</h5>
                                                        <span class="text-xs text-gray-500">July 30, 2024</span>
                                                    </div>
                                                    <p class="text-gray-600 text-xs mb-2">Guidelines for Municipal Infrastructure Development Projects</p>
                                                    <a href="#" class="text-xs text-blue-600 hover:text-blue-800 font-medium">View Document →</a>
                                                </div>
                                                <div class="bg-white rounded-lg p-4 shadow-sm"
                                                        :class="[
                                                        'transition-all duration-800 delay-600 transform',
                                                        administrativeOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                                        ]">
                                                    <div class="flex justify-between items-start mb-2 ">
                                                        <h5 class="font-semibold text-gray-900 text-sm">AO No. 2024-002</h5>
                                                        <span class="text-xs text-gray-500">April 25, 2024</span>
                                                    </div>
                                                    <p class="text-gray-600 text-xs mb-2">Implementation of Enhanced Health Services Program</p>
                                                    <a href="#" class="text-xs text-blue-600 hover:text-blue-800 font-medium">View Document →</a>
                                                </div>
                                                <div class="bg-white rounded-lg p-4 shadow-sm"
                                                        :class="[
                                                        'transition-all duration-800 delay-800 transform',
                                                        administrativeOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                                        ]">
                                                    <div class="flex justify-between items-start mb-2">
                                                        <h5 class="font-semibold text-gray-900 text-sm">AO No. 2024-003</h5>
                                                        <span class="text-xs text-gray-500">February 20, 2024</span>
                                                    </div>
                                                    <p class="text-gray-600 text-xs mb-2">Environmental Protection and Waste Management Guidelines</p>
                                                    <a href="#" class="text-xs text-blue-600 hover:text-blue-800 font-medium">View Document →</a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Executive Orders -->
                                        <div class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-lg p-6 executiveOrders-section animate-section"  >
                                            <div class="flex items-center mb-4">
                                                <h4 class="text-lg font-bold text-green-900"
                                                    :class="[
                                                    'transition-all duration-800 delay-200 transform',
                                                    executiveOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                                    ]">Executive Orders</h4>
                                            </div>
                                            <div class="space-y-3">
                                                <div class="bg-white rounded-lg p-4 shadow-sm"
                                                    :class="[
                                                    'transition-all duration-800 delay-400 transform',
                                                    executiveOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                                    ]">
                                                    <div class="flex justify-between items-start mb-2">
                                                        <h5 class="font-semibold text-gray-900 text-sm">EO No. 2024-001</h5>
                                                        <span class="text-xs text-gray-500">July 28, 2024</span>
                                                    </div>
                                                    <p class="text-gray-600 text-xs mb-2">Declaration of State of Calamity in Affected Areas</p>
                                                    <a href="#" class="text-xs text-green-600 hover:text-green-800 font-medium">View Document →</a>
                                                </div>
                                                <div class="bg-white rounded-lg p-4 shadow-sm"
                                                    :class="[
                                                    'transition-all duration-800 delay-600 transform',
                                                    executiveOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                                    ]">
                                                    <div class="flex justify-between items-start mb-2">
                                                        <h5 class="font-semibold text-gray-900 text-sm">EO No. 2024-002</h5>
                                                        <span class="text-xs text-gray-500">March 22, 2024</span>
                                                    </div>
                                                    <p class="text-gray-600 text-xs mb-2">Establishment of Municipal Task Force for COVID-19 Response</p>
                                                    <a href="#" class="text-xs text-green-600 hover:text-green-800 font-medium">View Document →</a>
                                                </div>
                                                <div class="bg-white rounded-lg p-4 shadow-sm"
                                                    :class="[
                                                    'transition-all duration-800 delay-800 transform',
                                                    executiveOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                                    ]">
                                                    <div class="flex justify-between items-start mb-2">
                                                        <h5 class="font-semibold text-gray-900 text-sm">EO No. 2024-003</h5>
                                                        <span class="text-xs text-gray-500">January 18, 2024</span>
                                                    </div>
                                                    <p class="text-gray-600 text-xs mb-2">Implementation of Educational Scholarship Program</p>
                                                    <a href="#" class="text-xs text-green-600 hover:text-green-800 font-medium">View Document →</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- View All Orders Button -->
                                    <div class="text-center mt-8 executiveOrders-section animate-section"
                                                    :class="[
                                                    'transition-all duration-800 delay-1200 transform',
                                                    executiveOrdersVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                                    ]">
                                        <a href="/Administrative&ExecutiveOrder" class="inline-flex items-center px-6 py-3 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            View All Administrative & Executive Orders
                                        </a>
                                    </div>
                                </div>

                                <!-- Online Services Section -->
                                <div class="mt-12 onlineServices-section animate-section" >
                                    <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center"
                                        :class="[
                                        'transition-all duration-800 delay-200 transform',
                                        onlineServicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                        Online Services
                                    </h3>
                                    <p class="text-gray-600 mb-8"
                                        :class="[
                                        'transition-all duration-800 delay-300 transform',
                                        onlineServicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">Access our most popular government services online. Fast, secure, and convenient.</p>
                                    <div class="grid md:grid-cols-3 gap-6">
                                                                                 <!-- Service 1: Business Permits -->
                                         <a href="/BusinessPermit" class="group">
                                             <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300 group-hover:scale-105"
                                             :class="[
                                            'transition-all duration-800 delay-400 transform',
                                            onlineServicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                            ]">
                                                 <div class="h-48 bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center">
                                                     <img
                                                         src="/images/businesspermit.webp"
                                                         alt="Business Permits"
                                                         class="w-full h-full object-cover"
                                                         onerror="this.src='/images/placeholder-business.jpg'"
                                                     />
                                                 </div>
                                                 <div class="p-6 text-center">
                                                     <h4 class="text-lg font-semibold text-gray-900 mb-2">Business Permits</h4>
                                                 </div>
                                             </div>
                                         </a>

                                         <!-- Service 2: Building Permits -->
                                         <a href="/BuildingPermit" class="group">
                                             <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300 group-hover:scale-105"
                                             :class="[
                                            'transition-all duration-800 delay-600 transform',
                                            onlineServicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                            ]">
                                                 <div class="h-48 bg-gradient-to-br from-green-50 to-green-100 flex items-center justify-center">
                                                     <img
                                                         src="/images/buildingPermit.jpg"
                                                         alt="Building Permits"
                                                         class="w-full h-full object-cover"
                                                         onerror="this.src='/images/placeholder-building.jpg'"
                                                     />
                                                 </div>
                                                 <div class="p-6 text-center">
                                                     <h4 class="text-lg font-semibold text-gray-900 mb-2">Building Permits</h4>
                                                 </div>
                                             </div>
                                         </a>

                                         <!-- Service 3: Real Property Tax -->
                                         <a href="/RealPropertyTax" class="group">
                                             <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300 group-hover:scale-105"
                                                :class="[
                                                'transition-all duration-800 delay-800 transform',
                                                onlineServicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                                ]">
                                                 <div class="h-48 bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center">
                                                     <img
                                                         src="/images/propertyTax.jpg"
                                                         alt="Real Property Tax"
                                                         class="w-full h-full object-cover"
                                                         onerror="this.src='/images/placeholder-tax.jpg'"
                                                     />
                                                 </div>
                                                 <div class="p-6 text-center">
                                                     <h4 class="text-lg font-semibold text-gray-900 mb-2">Real Property Tax</h4>
                                                 </div>
                                             </div>
                                         </a>
                                    </div>

                                                                         <!-- View All Services Button -->
                                     <div class="text-center mt-8"
                                        :class="[
                                        'transition-all duration-800 delay-1000 transform',
                                        onlineServicesVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                         <a href="/OnlineServices" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                             View All Online Services
                                         </a>
                                     </div>
                                 </div>

                        <!-- Downloadable Forms Section -->
                                 <div class="mt-12 forms-section animate-section">
                                     <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center"
                                        :class="[
                                        'transition-all duration-800 delay-200 transform',
                                        formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                         Downloadable Forms
                                     </h3>
                                     <p class="text-gray-600 mb-8"
                                        :class="[
                                        'transition-all duration-800 delay-300 transform',
                                        formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">Download official forms and documents. No need to visit the office - get everything you need right here.</p>

                                     <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                                         <!-- Business Permit Application -->
                                         <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-all duration-300"
                                            :class="[
                                            'transition-all duration-800 delay-400 transform',
                                            formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                            ]">
                                             <div class="flex items-start justify-between mb-4">
                                                 <div class="flex-1">
                                                     <h4 class="text-lg font-semibold text-gray-900 mb-2">Business Permit Application</h4>
                                                     <p class="text-gray-600 text-sm mb-4">Application form for new business permits and renewals.</p>
                                                 </div>
                                             </div>
                                             <a href="/forms/business-permit-application.pdf" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors w-full justify-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                 PDF Format • 245 KB
                                             </a>
                                         </div>

                                         <!-- Building Permit Application -->
                                         <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-all duration-300"
                                            :class="[
                                            'transition-all duration-800 delay-600 transform',
                                            formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                            ]">
                                             <div class="flex items-start justify-between mb-4">
                                                 <div class="flex-1">
                                                     <h4 class="text-lg font-semibold text-gray-900 mb-2">Building Permit Application</h4>
                                                     <p class="text-gray-600 text-sm mb-4">Application form for construction and renovation permits.</p>
                                                 </div>
                                             </div>
                                             <a href="/forms/building-permit-application.pdf" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors w-full justify-center">
                                                 <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                 </svg>
                                                 PDF Format • 312 KB
                                             </a>
                                         </div>

                                         <!-- Real Property Tax Declaration -->
                                         <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-all duration-300"
                                            :class="[
                                            'transition-all duration-800 delay-800 transform',
                                            formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                            ]">
                                             <div class="flex items-start justify-between mb-4">
                                                 <div class="flex-1">
                                                     <h4 class="text-lg font-semibold text-gray-900 mb-2">Real Property Tax Declaration</h4>
                                                     <p class="text-gray-600 text-sm mb-4">Declaration form for real property tax assessment.</p>
                                                 </div>
                                             </div>
                                             <a href="/forms/real-property-tax-declaration.pdf" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 transition-colors w-full justify-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                 PDF Format • 189 KB
                                             </a>
                                         </div>

                                         <!-- Health Certificate Application -->
                                         <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-all duration-300"
                                            :class="[
                                            'transition-all duration-800 delay-1000 transform',
                                            formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                            ]">
                                             <div class="flex items-start justify-between mb-4">
                                                 <div class="flex-1">
                                                     <h4 class="text-lg font-semibold text-gray-900 mb-2">Health Certificate Application</h4>
                                                     <p class="text-gray-600 text-sm mb-4">Application form for health certificates and medical clearances.</p>
                                                 </div>
                                             </div>
                                             <a href="/forms/health-certificate-application.pdf" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors w-full justify-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                 PDF Format • 156 KB
                                             </a>
                                         </div>

                                         <!-- Scholarship Application -->
                                         <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-all duration-300"
                                            :class="[
                                            'transition-all duration-800 delay-1200 transform',
                                            formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                            ]">
                                             <div class="flex items-start justify-between mb-4">
                                                 <div class="flex-1">
                                                     <h4 class="text-lg font-semibold text-gray-900 mb-2">Scholarship Application</h4>
                                                     <p class="text-gray-600 text-sm mb-4">Application form for municipal scholarship programs.</p>
                                                 </div>
                                             </div>
                                             <a href="/forms/scholarship-application.pdf" class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-lg hover:bg-yellow-700 transition-colors w-full justify-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                 PDF Format • 278 KB
                                             </a>
                                         </div>

                                         <!-- Complaint Form -->
                                         <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-all duration-300"
                                            :class="[
                                            'transition-all duration-800 delay-1400 transform',
                                            formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                            ]">
                                             <div class="flex items-start justify-between mb-4">
                                                 <div class="flex-1">
                                                     <h4 class="text-lg font-semibold text-gray-900 mb-2">Complaint Form</h4>
                                                     <p class="text-gray-600 text-sm mb-4">Official form for filing complaints and grievances.</p>
                                                 </div>
                                             </div>
                                             <a href="/forms/complaint-form.pdf" class="inline-flex items-center px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition-colors w-full justify-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                 PDF Format • 134 KB
                                             </a>
                                         </div>
                                     </div>

                                     <!-- View All Forms Button -->
                                     <div class="text-center mt-8"
                                        :class="[
                                            'transition-all duration-800 delay-1600 transform',
                                            formsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                            ]">
                                         <a href="/DownloadableForms" class="inline-flex items-center px-6 py-3 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                                             <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                             </svg>
                                             View All Downloadable Forms
                                         </a>
                                     </div>
                                 </div>
<MunicipalityMap/>
                            </div>
                        </div>
                    </div>

                    <!-- Right Sidebar (1 column) -->
                    <div class="lg:col-span-1">
                        <div class="space-y-6">

                            <!-- Four Content Boxes Section -->
                            <div class="space-x-4 rightsidebar-section animate-section"
                                 :class="[
                                 'transition-all duration-800 delay-700 transform',
                                 rightsidebarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                 ]">
                                <!-- Transparency Seal -->
                                <a href="/TransparencySeal" class="block w-full">
                                    <img
                                        src="/images/transparency-seal.jpg"
                                        alt="Transparency Seal"
                                        class="w-68 h-68"
                                        onerror="this.src='/images/placeholder-seal.jpg'"
                                    />
                                </a>

                                <!-- Certificate of Registration -->
                                <a href="/CertificateOfRegistration" class="block w-full"
                                        :class="[
                                        'transition-all duration-800 delay-800 transform',
                                        rightsidebarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                    <img
                                        src="/images/certificate-registration.jpg"
                                        alt="Certificate of Registration"
                                        class="w-68"
                                        onerror="this.src='/images/placeholder-certificate.jpg'"
                                    />
                                </a>

                                <!-- Safety Seal -->
                                <a href="/SafetySeal" class="block w-full"
                                        :class="[
                                        'transition-all duration-800 delay-900 transform',
                                        rightsidebarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                    <img
                                        src="/images/Safety-seal.png"
                                        alt="Safety Seal"
                                        class="w-68"
                                        onerror="this.src='/images/placeholder-safety.jpg'"
                                    />
                                </a>

                                <!-- Citizen's Charter -->
                                <a href="/CitizensCharter" class="block w-full"
                                        :class="[
                                        'transition-all duration-800 delay-1000 transform',
                                        rightsidebarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                    <img
                                        src="/images/citizens-charter.png"
                                        alt="Citizen's Charter"
                                        class="w-68"
                                        onerror="this.src='/images/placeholder-charter.jpg'"
                                    />
                                </a>
                            </div>

                            <!-- Archives Section -->
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg shadow-lg p-6 archive-section animate-section"
                                        :class="[
                                        'transition-all duration-800 delay-400 transform',
                                        archiveVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-lg font-bold text-gray-900">Archives</h3>
                                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>

                                <div class="mb-4">
                                    <label for="archive-month" class="block text-sm font-medium text-gray-700 mb-2">Select Month</label>
                                    <select
                                        id="archive-month"
                                        v-model="selectedArchiveMonth"
                                        @change="(event: Event) => {
                                            const target = event.target as HTMLSelectElement;
                                            const value = target.value;
                                            const [year, month] = value.split('-');
                                            navigateToArchive(month, year);
                                        }"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-gray-500 text-sm"
                                    >
                                        <option value="">Choose a month...</option>
                                        <option value="2024-07">July 2024</option>
                                        <option value="2024-06">June 2024</option>
                                        <option value="2024-05">May 2024</option>
                                        <option value="2024-04">April 2024</option>
                                        <option value="2024-03">March 2024</option>
                                        <option value="2024-02">February 2024</option>
                                        <option value="2024-01">January 2024</option>
                                        <option value="2023-12">December 2023</option>
                                        <option value="2023-11">November 2023</option>
                                        <option value="2023-10">October 2023</option>
                                        <option value="2023-09">September 2023</option>
                                        <option value="2023-08">August 2023</option>
                                    </select>
                                </div>

                                <div class="bg-white rounded-lg p-4 shadow-sm">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-semibold text-gray-900 text-sm">Recent Archives</h4>
                                        <span class="text-xs text-gray-500">Last updated: Today</span>
                                    </div>
                                    <div class="space-y-2">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="text-gray-600">July 2024</span>
                                            <span class="text-gray-500">15 documents</span>
                                        </div>
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="text-gray-600">June 2024</span>
                                            <span class="text-gray-500">23 documents</span>
                                        </div>
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="text-gray-600">May 2024</span>
                                            <span class="text-gray-500">18 documents</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 text-center">
                                    <a href="/Archives" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                        </svg>
                                        Browse All Archives
                                    </a>
                                </div>
                            </div>
                            <!-- Google Weather Style Widget (Light Mode) -->
<div class="bg-white text-gray-800 rounded-lg shadow-lg p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold">Weather</h3>
        <div class="text-sm text-gray-500">Thursday 2:00 PM</div>
    </div>

    <!-- Current Weather Section -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center space-x-4">
            <div class="text-6xl text-gray-500">☁️</div>
            <div>
                <div class="text-4xl font-bold">32°C</div>
                <div class="text-sm text-gray-500">Cloudy</div>
            </div>
        </div>
        <div class="text-right">
            <div class="text-sm text-gray-500 mb-1">Precipitation: 0%</div>
            <div class="text-sm text-gray-500 mb-1">Humidity: 75%</div>
            <div class="text-sm text-gray-500">Wind: 24 km/h</div>
        </div>
    </div>

    <!-- Temperature Toggle -->
    <div class="flex justify-end mb-4">
        <div class="bg-gray-200 rounded-lg p-1">
            <button class="px-3 py-1 bg-blue-600 text-white rounded text-sm">°C</button>
            <button class="px-3 py-1 text-gray-600 text-sm">°F</button>
        </div>
    </div>

    <!-- Hourly Forecast Tabs -->
    <div class="flex space-x-6 mb-4 border-b border-gray-300">
        <button class="text-blue-600 border-b-2 border-blue-600 pb-2 text-sm font-medium">Temperature</button>
        <button class="text-gray-500 text-sm">Precipitation</button>
        <button class="text-gray-500 text-sm">Wind</button>
    </div>

    <!-- Hourly Temperature Graph -->
    <div class="mb-6">
        <div class="relative h-32 bg-gradient-to-t from-yellow-500/20 to-transparent rounded-lg p-4">
            <!-- Temperature line would be here in a real implementation -->
            <div class="absolute bottom-4 left-4 right-4 flex justify-between text-xs text-gray-500">
                <span>3 PM</span>
                <span>6 PM</span>
                <span>9 PM</span>
                <span>12 AM</span>
                <span>3 AM</span>
                <span>6 AM</span>
                <span>9 AM</span>
                <span>12 PM</span>
            </div>
            <div class="absolute top-4 left-4 right-4 flex justify-between text-xs text-gray-500">
                <span>32°</span>
                <span>29°</span>
                <span>27°</span>
                <span>27°</span>
                <span>26°</span>
                <span>26°</span>
                <span>28°</span>
                <span>31°</span>
            </div>
        </div>
    </div>

    <!-- 7-Day Forecast -->
    <div class="space-y-2">
        <div class="flex items-center justify-between bg-gray-100 rounded-lg p-3">
            <div class="flex items-center space-x-3">
                <span class="text-sm font-medium text-gray-600 w-8">Thu</span>
                <span class="text-xl">☁️</span>
            </div>
            <div class="text-right">
                <span class="text-sm font-medium">32°</span>
                <span class="text-sm text-gray-500 ml-2">26°</span>
            </div>
        </div>

        <div class="flex items-center justify-between bg-gray-100 rounded-lg p-3">
            <div class="flex items-center space-x-3">
                <span class="text-sm font-medium text-gray-600 w-8">Fri</span>
                <span class="text-xl">🌧️</span>
            </div>
            <div class="text-right">
                <span class="text-sm font-medium">32°</span>
                <span class="text-sm text-gray-500 ml-2">25°</span>
            </div>
        </div>

        <div class="flex items-center justify-between bg-gray-100 rounded-lg p-3">
            <div class="flex items-center space-x-3">
                <span class="text-sm font-medium text-gray-600 w-8">Sat</span>
                <span class="text-xl">⛅</span>
            </div>
            <div class="text-right">
                <span class="text-sm font-medium">32°</span>
                <span class="text-sm text-gray-500 ml-2">24°</span>
            </div>
        </div>

        <div class="flex items-center justify-between bg-gray-100 rounded-lg p-3">
            <div class="flex items-center space-x-3">
                <span class="text-sm font-medium text-gray-600 w-8">Sun</span>
                <span class="text-xl">⛅</span>
            </div>
            <div class="text-right">
                <span class="text-sm font-medium">32°</span>
                <span class="text-sm text-gray-500 ml-2">24°</span>
            </div>
        </div>

        <div class="flex items-center justify-between bg-gray-100 rounded-lg p-3">
            <div class="flex items-center space-x-3">
                <span class="text-sm font-medium text-gray-600 w-8">Mon</span>
                <span class="text-xl">⛅</span>
            </div>
            <div class="text-right">
                <span class="text-sm font-medium">32°</span>
                <span class="text-sm text-gray-500 ml-2">23°</span>
            </div>
        </div>

        <div class="flex items-center justify-between bg-gray-100 rounded-lg p-3">
            <div class="flex items-center space-x-3">
                <span class="text-sm font-medium text-gray-600 w-8">Tue</span>
                <span class="text-xl">⛅</span>
            </div>
            <div class="text-right">
                <span class="text-sm font-medium">32°</span>
                <span class="text-sm text-gray-500 ml-2">24°</span>
            </div>
        </div>

        <div class="flex items-center justify-between bg-gray-100 rounded-lg p-3">
            <div class="flex items-center space-x-3">
                <span class="text-sm font-medium text-gray-600 w-8">Wed</span>
                <span class="text-xl">⛅</span>
            </div>
            <div class="text-right">
                <span class="text-sm font-medium">32°</span>
                <span class="text-sm text-gray-500 ml-2">23°</span>
            </div>
        </div>

        <div class="flex items-center justify-between bg-gray-100 rounded-lg p-3">
            <div class="flex items-center space-x-3">
                <span class="text-sm font-medium text-gray-600 w-8">Thu</span>
                <span class="text-xl">🌧️</span>
            </div>
            <div class="text-right">
                <span class="text-sm font-medium">32°</span>
                <span class="text-sm text-gray-500 ml-2">23°</span>
            </div>
        </div>
    </div>
</div>


                            <!-- Office Hours -->
                            <div class="bg-white rounded-lg shadow-lg p-6 hours-section animate-section"
                                 :class="[
                                 'transition-all duration-800 delay-200 transform',
                                 hoursVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                 ]">
                                <h3 class="text-lg font-bold text-gray-900 mb-4">Office Hours</h3>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Monday - Friday</span>
                                        <span class="font-medium">8:00 AM - 5:00 PM</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Saturday</span>
                                        <span class="font-medium">8:00 AM - 12:00 PM</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Sunday</span>
                                        <span class="font-medium">Closed</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Municipal Calendar -->
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg shadow-lg p-6 calendar-section animate-section"

                                >
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-lg font-bold text-purple-900"
                                        :class="[
                                        'transition-all duration-800 delay-200 transform',
                                        calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">Municipal Calendar</h3>
                                <button @click="openCalendarPopup" class="focus:outline-none cursor-pointer"
                                        :class="[
                                        'transition-all duration-800 delay-400 transform',
                                        calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                </button>
                                <div v-if="showCalendarPopup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                                    <div class="bg-white rounded-lg shadow-lg p-6 w-80">
                                        <div class="flex justify-between items-center mb-4">
                                            <button @click="closeCalendarPopup" class="text-gray-600 hover:text-gray-900">&times;</button>
                                            <div class="flex items-center space-x-4">
                                                <button @click="prevMonth" class="p-1 rounded hover:bg-gray-200" title="Previous Month">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                                    </svg>
                                                </button>
                                                <h4 class="font-semibold text-gray-900">{{ calendarHeader }}</h4>
                                                <button @click="nextMonth" class="p-1 rounded hover:bg-gray-200" title="Next Month">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-7 gap-1 text-center text-xs font-semibold text-gray-500 mb-2">
                                            <div>Sun</div>
                                            <div>Mon</div>
                                            <div>Tue</div>
                                            <div>Wed</div>
                                            <div>Thu</div>
                                            <div>Fri</div>
                                            <div>Sat</div>
                                        </div>
                                        <div class="grid grid-cols-7 gap-1 text-center text-sm">
                                            <template v-for="blank in getStartDayOfMonth(calendarState.month, calendarState.year)" :key="'b' + blank">
                                                <div></div>
                                            </template>
                                            <template v-for="day in getDaysInMonth(calendarState.month, calendarState.year)" :key="'d' + day">
                                                <button
                                                    @click="selectDate(day)"
                                                    class="p-1 rounded hover:bg-purple-200"
                                                    :class="{'bg-purple-300 text-white': selectedDate && selectedDate.getDate() === day && selectedDate.getMonth() === calendarState.month && selectedDate.getFullYear() === calendarState.year}"
                                                >
                                                    {{ day }}
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                                </div>

                                <!-- Current Month Header -->
                                <div class="bg-white rounded-lg p-3 mb-4 shadow-sm"
                                        :class="[
                                        'transition-all duration-800 delay-600 transform',
                                        calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                    <div class="flex items-center justify-between">
                                        <h4 class="font-semibold text-gray-900">{{ calendarHeader }}</h4>
                                        <div class="flex space-x-1">
                                            <button @click="prevMonth" class="p-1 text-gray-400 hover:text-gray-600 focus:outline-none">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                                </svg>
                                            </button>
                                            <button @click="nextMonth" class="p-1 text-gray-400 hover:text-gray-600 focus:outline-none">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Upcoming Events -->
<<<<<<< HEAD
                                <div class="space-y-3">
                                    <div class="bg-white rounded-lg p-4 shadow-sm border-l-4 border-blue-500"
                                        :class="[
                                        'transition-all duration-800 delay-800 transform',
                                        calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-2 mb-1">
                                                    <span class="inline-block w-2 h-2 bg-blue-500 rounded-full"></span>
                                                    <span class="text-xs font-medium text-blue-600">August 5, 2024</span>
                                                </div>
                                                <h5 class="font-semibold text-gray-900 text-sm mb-1">Municipal Council Meeting</h5>
                                                <p class="text-xs text-gray-600 mb-2">Regular session to discuss local ordinances and community development projects.</p>
                                                <div class="flex items-center space-x-2 text-xs text-gray-500">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    <span>9:00 AM - 12:00 PM</span>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="inline-block px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">Official</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bg-white rounded-lg p-4 shadow-sm border-l-4 border-green-500"
                                        :class="[
                                        'transition-all duration-800 delay-1000 transform',
                                        calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-2 mb-1">
                                                    <span class="inline-block w-2 h-2 bg-green-500 rounded-full"></span>
                                                    <span class="text-xs font-medium text-green-600">August 12, 2024</span>
                                                </div>
                                                <h5 class="font-semibold text-gray-900 text-sm mb-1">Health and Wellness Fair</h5>
                                                <p class="text-xs text-gray-600 mb-2">Free health check-ups, vaccinations, and wellness activities for all residents.</p>
                                                <div class="flex items-center space-x-2 text-xs text-gray-500">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    <span>8:00 AM - 4:00 PM</span>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="inline-block px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Community</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bg-white rounded-lg p-4 shadow-sm border-l-4 border-purple-500"
                                        :class="[
                                        'transition-all duration-800 delay-1200 transform',
                                        calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-2 mb-1">
                                                    <span class="inline-block w-2 h-2 bg-purple-500 rounded-full"></span>
                                                    <span class="text-xs font-medium text-purple-600">August 19, 2024</span>
                                                </div>
                                                <h5 class="font-semibold text-gray-900 text-sm mb-1">Educational Scholarship Program</h5>
                                                <p class="text-xs text-gray-600 mb-2">Application deadline for municipal scholarship program for deserving students.</p>
                                                <div class="flex items-center space-x-2 text-xs text-gray-500">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    <span>Deadline: 5:00 PM</span>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="inline-block px-2 py-1 text-xs font-medium bg-purple-100 text-purple-800 rounded-full">Education</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bg-white rounded-lg p-4 shadow-sm border-l-4 border-orange-500"
                                        :class="[
                                        'transition-all duration-800 delay-1400 transform',
                                        calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-2 mb-1">
                                                    <span class="inline-block w-2 h-2 bg-orange-500 rounded-full"></span>
                                                    <span class="text-xs font-medium text-orange-600">August 26, 2024</span>
                                                </div>
                                                <h5 class="font-semibold text-gray-900 text-sm mb-1">Infrastructure Project Groundbreaking</h5>
                                                <p class="text-xs text-gray-600 mb-2">Ceremony for the new municipal road improvement project in Barangay San Jose.</p>
                                                <div class="flex items-center space-x-2 text-xs text-gray-500">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    <span>10:00 AM - 11:30 AM</span>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <span class="inline-block px-2 py-1 text-xs font-medium bg-orange-100 text-orange-800 rounded-full">Infrastructure</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
=======
                               <!-- Show events near selected date -->
                    <div v-if="selectedDate" class="mt-6 bg-white rounded-lg shadow-lg p-6">
                        <h4 class="text-lg font-semibold mb-4">Events Near {{ selectedDate.toLocaleDateString() }}</h4>
                        <div v-if="eventsNearSelectedDate.length === 0" class="text-gray-500">No events near this date.</div>
                        <div v-else class="space-y-4">
                            <div v-for="(event, index) in eventsNearSelectedDate" :key="index" class="border-l-4 border-blue-500 pl-4">
                                <h5 class="font-semibold text-gray-900">{{ event.title }}</h5>
                                <p class="text-xs text-gray-600">{{ formatDate(event.start_date) }}</p>
                                <p class="text-sm text-gray-700">{{ event.excerpt }}</p>
                            </div>
                        </div>
                    </div>
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7

                                <!-- View All Events Button -->
                                <div class="text-center mt-4"
                                        :class="[
                                        'transition-all duration-800 delay-1600 transform',
                                        calendarVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                        ]">
                                    <a href="/events" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-xs font-medium rounded-lg hover:bg-green-700 transition-colors">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        View All Events
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
<<<<<<< HEAD
=======

>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
                </div>
            </div>
        </div>
    </div>
</template>

<<<<<<< HEAD

<style scoped>
/* Custom animations */
@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
}

@keyframes pulse-glow {
  0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.3); }
  50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.6); }
}

.animate-float {
  animation: float 3s ease-in-out infinite;
}

.animate-pulse-glow {
  animation: pulse-glow 2s ease-in-out infinite;
}

/* Glassmorphism effects */
.backdrop-blur-sm {
  backdrop-filter: blur(8px);
}

/* Smooth scrolling */
html {
  scroll-behavior: smooth;
}

/* Custom gradient text */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
=======
<script setup lang="ts">
import { ref, onMounted, computed, reactive } from 'vue'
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

const props = withDefaults(defineProps<{
    events?: EventItem[],
    contentTitle?: string
}>(), {
    events: () => [],
    contentTitle: 'Welcome to Our Municipality'
})

const page = usePage()
const siteSettings = page.props.siteSettings as SiteSettings || {}

const selectedArchiveMonth = ref('')
const news = ref<NewsItem[]>([])
const events = ref(props.events || [])
const loading = ref(true)
const eventsLoading = ref(false) // Set to false since we're getting events from props

// Calendar state
const showCalendarPopup = ref(false)
const selectedDate = ref<Date | null>(null)
const calendarState = reactive({
    month: new Date().getMonth(),
    year: new Date().getFullYear()
})

// Image error handler
const handleImageError = (event: Event) => {
    const target = event.target as HTMLImageElement
    target.src = '/images/logo.png'
}

// Calendar methods
const openCalendarPopup = () => {
    showCalendarPopup.value = true
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
}

/* Enhanced hover effects */
.group:hover .group-hover\:scale-110 {
  transform: scale(1.1);
}

<<<<<<< HEAD
.group:hover .group-hover\:opacity-100 {
  opacity: 1;
}

.group:hover .group-hover\:translate-y-0 {
  transform: translateY(0);
}

/* Responsive improvements */
@media (max-width: 768px) {
  .text-5xl {
    font-size: 2.5rem;
  }

  .text-7xl {
    font-size: 3.5rem;
  }
}

/* Back to Top button transitions */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
=======
const prevMonth = () => {
    if (calendarState.month === 0) {
        calendarState.month = 11
        calendarState.year--
    } else {
        calendarState.month--
    }
}

const nextMonth = () => {
    if (calendarState.month === 11) {
        calendarState.month = 0
        calendarState.year++
    } else {
        calendarState.month++
    }
}

const selectDate = (day: number) => {
    selectedDate.value = new Date(calendarState.year, calendarState.month, day)
    closeCalendarPopup()
}

const eventsNearSelectedDate = computed(() => {
    if (!selectedDate.value) return []

    return events.value.filter(event => {
        try {
            const eventDate = new Date(event.start_date)
            return eventDate.getDate() === selectedDate.value?.getDate() &&
                   eventDate.getMonth() === selectedDate.value?.getMonth() &&
                   eventDate.getFullYear() === selectedDate.value?.getFullYear()
        } catch (e) {
            console.error('Error parsing event date:', e)
            return false
        }
    })
})

const calendarHeader = computed(() => {
    const date = new Date(calendarState.year, calendarState.month)
    return date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })
})

const getStartDayOfMonth = (month: number, year: number): number => {
    const date = new Date(year, month, 1)
    return date.getDay()
}

const getDaysInMonth = (month: number, year: number): number => {
    return new Date(year, month + 1, 0).getDate()
}

// Fetch news when component mounts
onMounted(async () => {
    try {
        // Simulate API call
        const response = await fetch('/api/news')
        const data = await response.json()
        news.value = data
    } catch (error) {
        console.error('Error fetching news:', error)
    } finally {
        loading.value = false
    }
})

// Format date helper
const formatDate = (dateString: string) => {
    try {
        const date = new Date(dateString)
        if (isNaN(date.getTime())) {
            return ''
        }
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        })
    } catch (error) {
        console.error('Error formatting date:', error)
        return ''
    }
}

// Archive month options
const archiveMonths = computed(() => {
    const months = new Set<string>()
    news.value.forEach(item => {
        const date = new Date(item.published_at)
        const formattedDate = date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' })
        months.add(formattedDate)
    })
    return Array.from(months).sort((a, b) => {
        const dateA = new Date(a)
        const dateB = new Date(b)
        return dateB.getTime() - dateA.getTime()
    })
})

// Filtered news based on selected archive month
const filteredNews = computed(() => {
    if (!selectedArchiveMonth.value) return news.value

    const [month, year] = selectedArchiveMonth.value.split(' ')
    return news.value.filter(item => {
        const itemDate = new Date(item.published_at)
        return itemDate.toLocaleDateString('en-US', { month: 'long' }) === month &&
               itemDate.getFullYear().toString() === year
    })
})

// Navigate to archive
const navigateToArchive = (month: string, year: string) => {
    selectedArchiveMonth.value = `${month} ${year}`
}
</script>
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
