<script setup>
import { Link } from '@inertiajs/vue3';
import { computed, defineProps, onMounted, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

const props = defineProps({
    events: {
        // This contains the paginator object from Laravel
        type: Object,
        required: true,
    },
    metaTitle: String,
    metaDescription: String,
});

// Local State for Animation
const eventsIndexVisible = ref(false);
const contentRef = ref(null);

// --- Logic to group events by Month/Year (Archive/List) ---
const archivedEvents = computed(() => {
    const groups = {};

    // Check if data exists and is an array before trying to iterate
    if (!props.events || !Array.isArray(props.events.data)) {
        return groups;
    }

    props.events.data.forEach((event) => {
        // Create a Date object from the start_date string
        const date = new Date(event.start_date);

        // Format the date into the grouping key (e.g., "August 2024")
        // Note: We need to use UTC methods or handle time zones carefully to prevent date shifts.
        // For simple Month/Year grouping, toLocaleString is robust.
        const month = date.toLocaleString('en-US', { month: 'long', timeZone: 'UTC' });
        const year = date.toLocaleString('en-US', { year: 'numeric', timeZone: 'UTC' });
        const key = `${month} ${year}`;

        if (!groups[key]) {
            groups[key] = [];
        }
        groups[key].push(event);
    });

    // Return the grouped object: { "Month Year": [event, event, ...], ... }
    return groups;
});

// Animation logic
onMounted(() => {
    setTimeout(() => {
        if (contentRef.value) {
            const observer = new IntersectionObserver(
                ([entry]) => {
                    if (entry.isIntersecting) {
                        eventsIndexVisible.value = true;
                        observer.unobserve(entry.target);
                    }
                },
                {
                    rootMargin: '0px',
                    threshold: 0.1,
                },
            );
            observer.observe(contentRef.value);
        } else {
            eventsIndexVisible.value = true;
        }
    }, 100);
});
</script>

<template>
    <div>
        <TopBar />
        <MastHead :title="metaTitle" :description="metaDescription" :show-back="true" />

        <div class="relative py-12 lg:py-16">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-10 lg:grid-cols-5">
                    <!-- Main Content Column (2/3 width on large screens) -->
                    <div ref="contentRef" class="lg:col-span-4">
                        <div
                            :class="[
                                'transform transition-all duration-800 ease-out',
                                eventsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div v-if="events.data.length === 0" class="py-12 text-center">
                                <h3 class="text-xl font-semibold text-gray-700">No upcoming events found.</h3>
                                <p class="mt-2 text-gray-500">Check back soon for new scheduled activities.</p>
                            </div>

                            <!-- Event List Loop: Loop over the grouped object -->
                            <div v-for="(eventsGroup, monthYear) in archivedEvents" :key="monthYear" class="mb-10">
                                <!-- The Group Header (e.g., "August 2024") -->
                                <h2 class="mb-4 border-b border-primary pb-2 text-2xl font-bold text-gray-700">
                                    {{ monthYear }}
                                </h2>

                                <div class="space-y-6">
                                    <!-- Inner loop iterates over the events in that specific month -->

                                    <div
                                        v-for="event in eventsGroup"
                                        :key="event.id"
                                        class="flex items-start rounded-lg border p-4 shadow-sm transition duration-300 hover:shadow-md"
                                    >
                                        <div
                                            class="mr-4 flex h-20 w-20 flex-shrink-0 flex-col items-center justify-center rounded-lg bg-blue-500 text-white"
                                        >
                                            <span class="text-sm font-light">
                                                {{ new Date(event.start_date).toLocaleString('en-US', { month: 'short' }) }}
                                            </span>
                                            <span class="-mt-1 text-2xl font-bold">
                                                {{ new Date(event.start_date).getDate() }}
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-start justify-between">
                                                <Link :href="route('public.events.show', { event: event.slug })" class="min-w-0 flex-1 pr-4">
                                                    <h3 class="truncate text-xl font-semibold text-gray-900 transition-colors hover:text-purple-600">
                                                        {{ event.title }}
                                                    </h3>
                                                </Link>
                                                <!-- Optional: Event Tag/Category -->
                                                <!-- Assuming you have a property like 'category_name' or similar -->
                                                <span
                                                    v-if="event.category_name"
                                                    class="inline-block flex-shrink-0 rounded-full bg-purple-100 px-3 py-1 text-xs font-medium text-purple-800"
                                                >
                                                    {{ event.category_name }}
                                                </span>
                                            </div>
                                            <p class="mt-2 line-clamp-3 text-gray-600">
                                                {{ event.excerpt || event.description }}
                                            </p>
                                            <p class="mt-3 text-sm text-gray-500">
                                                <span class="font-medium text-gray-700">Date:</span>
                                                {{
                                                    new Date(event.start_date).toLocaleDateString('en-US', {
                                                        year: 'numeric',
                                                        month: 'long',
                                                        day: 'numeric',
                                                    })
                                                }}
                                                <span v-if="event.location">
                                                    | <span class="font-medium text-gray-700">Location:</span> {{ event.location }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Pagination Links -->
                            <!-- Note: The condition should be on 'links' length from the paginator -->
                            <div v-if="events.links && events.links.length > 3" class="mt-8">
                                <RightSideBar :links="events.links" />
                            </div>
                        </div>
                    </div>
                    <RightSideBar
                        :class="[
                            'transform transition-all duration-800 ease-out',
                            newsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                        ]"
                        style="transition-delay: 400ms"
                    />
                </div>
            </div>
        </div>

        <AgencyFooter />
        <StandardFooter />
        <BackToTop />
    </div>
</template>
