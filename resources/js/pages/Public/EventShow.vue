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
const event = computed(() => page.props.event);

const formatEventDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        weekday: 'long',
        year: 'numeric', 
        month: 'long', 
        day: 'numeric'
    });
};

const formatEventTime = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleTimeString('en-US', { 
        hour: '2-digit',
        minute: '2-digit'
    });
};

const formatEventDateTime = (dateString: string) => {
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
</script>

<template>
    <TopBar/>
    <MastHead/>
    <Banner/>
    
    <!-- Event Details Content -->
    <div class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <!-- Breadcrumb -->
                <nav class="mb-8">
                    <ol class="flex items-center space-x-2 text-sm text-gray-500">
                        <li>
                            <a href="/" class="hover:text-gray-700">Home</a>
                        </li>
                        <li>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </li>
                        <li>
                            <a href="/events" class="hover:text-gray-700">Events</a>
                        </li>
                        <li>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </li>
                        <li class="text-gray-900">{{ event.title }}</li>
                    </ol>
                </nav>

                <!-- Event Content -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <!-- Event Image -->
                    <div class="h-96 overflow-hidden">
                        <img 
                            :src="event.image || '/images/logo.png'" 
                            :alt="event.title"
                            class="w-full h-full object-cover"
                            @error="$event.target.src = '/images/logo.png'"
                        />
                    </div>
                    
                    <!-- Event Details -->
                    <div class="p-8">
                        <!-- Event Header -->
                        <div class="mb-8">
                            <!-- Event Date Badge -->
                            <div class="mb-4">
                                <span class="inline-block px-4 py-2 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                                    {{ formatEventDate(event.start_date) }}
                                </span>
                            </div>
                            
                            <!-- Event Title -->
                            <h1 class="text-3xl font-bold text-gray-900 mb-4">
                                {{ event.title }}
                            </h1>
                            
                            <!-- Event Meta Information -->
                            <div class="grid md:grid-cols-2 gap-6 mb-6">
                                <!-- Date and Time -->
                                <div class="space-y-3">
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-5 h-5 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 01-2-2V7a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                        </svg>
                                        <div>
                                            <div class="font-medium">Date & Time</div>
                                            <div class="text-sm">
                                                {{ formatEventDateTime(event.start_date) }}
                                                <span v-if="event.end_date"> - {{ formatEventTime(event.end_date) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Location -->
                                    <div v-if="event.location" class="flex items-center text-gray-600">
                                        <svg class="w-5 h-5 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <div>
                                            <div class="font-medium">Location</div>
                                            <div class="text-sm">{{ event.location }}</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Event Status -->
                                <div class="space-y-3">
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-5 h-5 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <div>
                                            <div class="font-medium">Status</div>
                                            <div class="text-sm">
                                                <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                                    Published
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Event Type -->
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-5 h-5 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                        </svg>
                                        <div>
                                            <div class="font-medium">Event Type</div>
                                            <div class="text-sm">Community Event</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Event Description -->
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">Event Details</h2>
                            <div class="prose max-w-none text-gray-600 leading-relaxed">
                                <div v-if="event.excerpt" class="mb-6">
                                    <p class="text-lg font-medium text-gray-900">{{ event.excerpt }}</p>
                                </div>
                                <div v-if="event.description" v-html="event.description"></div>
                                <div v-else-if="event.body" v-html="event.body"></div>
                                <div v-else>
                                    <p>No detailed description available for this event.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                            <a 
                                href="/events"
                                class="inline-flex items-center justify-center px-6 py-3 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Back to Events
                            </a>
                            
                            <a 
                                href="/"
                                class="inline-flex items-center justify-center px-6 py-3 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                                Back to Home
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <AgencyFooter/>
    <StandardFooter/>
</template> 