<script setup lang="ts">
import PublicLayout from './PublicLayout.vue';
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import Banner from './sections/Banner.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const events = computed(() => page.props.events || { data: [] });

const formatEventDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        weekday: 'long',
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const formatEventTime = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleTimeString('en-US', { 
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <TopBar/>
    <MastHead/>
    <Banner/>
    
    <!-- Events Content -->
    <div class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <!-- Page Header -->
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">Upcoming Events</h1>
                    <p class="text-lg text-gray-600">Discover all the exciting events and activities happening in our municipality</p>
                </div>

                <!-- Events Grid -->
                <div v-if="events.data && events.data.length > 0" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div 
                        v-for="event in events.data" 
                        :key="event.id"
                        class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300"
                    >
                        <!-- Event Image -->
                        <div class="h-48 overflow-hidden">
                            <img 
                                :src="event.image || '/images/logo.png'" 
                                :alt="event.title"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                                @error="$event.target.src = '/images/logo.png'"
                            />
                        </div>
                        
                        <!-- Event Content -->
                        <div class="p-6">
                            <!-- Event Date Badge -->
                            <div class="mb-4">
                                <span class="inline-block px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                                    {{ formatEventDate(event.start_date) }}
                                </span>
                            </div>
                            
                            <!-- Event Title -->
                            <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2">
                                {{ event.title }}
                            </h3>
                            
                            <!-- Event Description -->
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                {{ event.excerpt || event.description }}
                            </p>
                            
                            <!-- Event Details -->
                            <div class="space-y-2 mb-6">
                                <!-- Time -->
                                <div class="flex items-center text-sm text-gray-500">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>{{ formatEventTime(event.start_date) }}</span>
                                    <span v-if="event.end_date"> - {{ formatEventTime(event.end_date) }}</span>
                                </div>
                                
                                <!-- Location -->
                                <div v-if="event.location" class="flex items-center text-sm text-gray-500">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span>{{ event.location }}</span>
                                </div>
                            </div>
                            
                            <!-- View Details Button -->
                            <a 
                                :href="`/events/${event.slug}`"
                                class="inline-flex items-center justify-center w-full px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors"
                            >
                                View Details
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- No Events Message -->
                <div v-else class="text-center py-16">
                    <div class="mb-6">
                        <svg class="w-24 h-24 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 01-2-2V7a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">No Events Available</h3>
                    <p class="text-gray-600">There are currently no upcoming events. Please check back later for new events and activities.</p>
                </div>

                <!-- Pagination -->
                <div v-if="events.data && events.data.length > 0 && events.links" class="mt-12">
                    <nav class="flex items-center justify-center space-x-2">
                        <template v-for="(link, index) in events.links" :key="index">
                            <a 
                                v-if="link.url && !link.active"
                                :href="link.url"
                                class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-700 transition-colors"
                                v-html="link.label"
                            ></a>
                            <span 
                                v-else-if="link.active"
                                class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-green-600 rounded-lg"
                                v-html="link.label"
                            ></span>
                            <span 
                                v-else
                                class="px-4 py-2 text-sm font-medium text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed"
                                v-html="link.label"
                            ></span>
                        </template>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <AgencyFooter/>
    <StandardFooter/>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style> 