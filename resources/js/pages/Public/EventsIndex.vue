<script setup>
import { router } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

// Prop Definitions
const props = defineProps({
    events: {
        type: Array, // Now an array of all events for the selected year
        default: () => [],
    },
    availableYears: {
        type: Array, // Array of years with published events
        default: () => [],
    },
    selectedYear: {
        type: Number, // The year currently being displayed
        default: new Date().getFullYear(),
    },
    metaTitle: String,
    metaDescription: String,
});

// State for year dropdown
const currentYear = ref(props.selectedYear);

// Data Grouping by Month
const groupedEvents = computed(() => {
    const groups = {};

    props.events.forEach((event) => {
        // Create a Date object from the start_date string
        const date = new Date(event.start_date);

        // Format the date into the grouping key (e.g., "August 2024")
        const monthYearKey = date.toLocaleString('en-US', {
            month: 'long',
            year: 'numeric',
            // Time zone handling is critical here. Using UTC methods might be safer
            // if the dates are stored without time zone information, but toLocaleString
            // is often sufficient for presentation.
        });

        // Initialize the group array if it doesn't exist
        if (!groups[monthYearKey]) {
            groups[monthYearKey] = [];
        }

        // Add the event to the appropriate month group
        groups[monthYearKey].push(event);
    });

    // Sort the keys (Month Year strings) by date (newest first)
    return Object.keys(groups)
        .sort((a, b) => new Date(b) - new Date(a))
        .reduce((sortedGroups, key) => {
            // Sort events within the group by start_date (newest first)
            groups[key].sort((a, b) => new Date(b.start_date) - new Date(a.start_date));
            sortedGroups[key] = groups[key];
            return sortedGroups;
        }, {});
});

// Year Filter
watch(currentYear, (newYear) => {
    // If the year changes, send Inertia request to reload the page with the new 'year' query parameter
    router.get(
        route('public.events.index'),
        { year: newYear },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true, // Replace the history state
        },
    );
});

// Local State for Animation
const eventsIndexVisible = ref(false);
const contentRef = ref(null);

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

        <div class="relative bg-gray-50 py-12 lg:py-16">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-5">
                    <div ref="contentRef" class="lg:col-span-4">
                        <div class="mb-8 flex items-center justify-between">
                            <h1
                                class="text-4xl font-extrabold text-gray-900"
                                :class="[
                                    'transform transition-all duration-800 ease-out',
                                    eventsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                                style="transition-delay: 50ms"
                            >
                                New & Upcoming Events
                            </h1>

                            <div
                                v-if="availableYears.length > 0"
                                :class="[
                                    'transform transition-all duration-800 ease-out',
                                    eventsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                                style="transition-delay: 200ms"
                            >
                                <label for="year-select" class="sr-only">Filter by Year</label>
                                <select
                                    id="year-select"
                                    v-model="currentYear"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-600 focus:border-gray-500 focus:ring-2 focus:ring-gray-500 focus:outline-none"
                                >
                                    <option v-for="year in availableYears" :key="year" :value="year">
                                        {{ year }}
                                    </option>
                                </select>
                            </div>
                        </div>
                        <!-- Main Content Column -->
                        <div
                            :class="[
                                'transform transition-all duration-800 ease-out',
                                eventsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="space-y-12">
                                <template v-if="Object.keys(groupedEvents).length > 0">
                                    <div v-for="(eventsList, monthYear) in groupedEvents" :key="monthYear">
                                        <h2 class="mb-6 border-b border-gray-200 pb-2 text-2xl font-bold text-gray-700">
                                            {{ monthYear }}
                                        </h2>

                                        <div class="space-y-6">
                                            <div
                                                v-for="event in eventsList"
                                                :key="event.id"
                                                class="flex rounded-lg bg-white p-4 shadow-md transition duration-200 hover:shadow-lg"
                                            >
                                                <div
                                                    class="mr-4 flex h-20 w-20 flex-shrink-0 flex-col items-center justify-center rounded-xl bg-blue-600 text-center font-bold text-white"
                                                >
                                                    <span class="text-3xl leading-none">
                                                        {{ new Date(event.start_date).toLocaleString('en-US', { day: 'numeric' }) }}
                                                    </span>
                                                    <span class="mt-0.5 text-sm leading-none uppercase">
                                                        {{ new Date(event.start_date).toLocaleString('en-US', { month: 'short' }) }}
                                                    </span>
                                                </div>

                                                <div class="min-w-0 flex-1">
                                                    <a
                                                        :href="route('public.events.show', event.slug)"
                                                        class="block truncate text-xl font-semibold text-gray-900 hover:text-blue-600"
                                                    >
                                                        {{ event.title }}
                                                    </a>
                                                    <p class="mt-1 text-sm text-gray-500">
                                                        <span class="font-medium text-gray-700">Date:</span>
                                                        {{
                                                            new Date(event.start_date).toLocaleDateString('en-US', {
                                                                year: 'numeric',
                                                                month: 'long',
                                                                day: 'numeric',
                                                            })
                                                        }}
                                                        <span v-if="event.end_date">
                                                            to
                                                            {{
                                                                new Date(event.end_date).toLocaleDateString('en-US', {
                                                                    year: 'numeric',
                                                                    month: 'long',
                                                                    day: 'numeric',
                                                                })
                                                            }}
                                                        </span>
                                                        <span v-if="event.location">
                                                            | <span class="font-medium text-gray-700"> Location:</span> {{ event.location }}
                                                        </span>
                                                    </p>
                                                    <p class="mt-2 line-clamp-2 text-gray-600">
                                                        {{ event.excerpt || event.body }}
                                                    </p>
                                                </div>
                                                <div v-if="event.image" class="mx-2 my-2">
                                                    <img
                                                        :src="`/storage/${event.image}`"
                                                        :alt="event.title"
                                                        class="h-30 w-36 rounded-md border border-gray-200 object-cover"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                <div v-else class="rounded-lg border bg-white py-12 text-center">
                                    <svg class="mx-auto mb-4 h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                        ></path>
                                    </svg>
                                    <p class="text-lg text-gray-700">No events found for {{ currentYear }}.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <RightSideBar
                        :class="[
                            'transform transition-all duration-800 ease-out',
                            eventsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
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
