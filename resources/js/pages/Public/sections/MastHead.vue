<template>
    <div class="masthead">
        <!-- Mast Head -->
        <div class="h-[140px] border-b border-gray-200 bg-white">
            <div class="container mx-auto h-full px-4">
                <div class="flex h-full items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <!-- Agency Logo  -->
                        <a href="/">
                            <img
                                src="/images/logo.png"
                                alt="Agency Logo"
                                class="my-[20px] mr-[16px] ml-[13px] h-[100px] w-[100px] rounded-lg object-cover"
                            />
                        </a>
                        <div class="flex flex-col">
                            <!--  Republic of the Philippines -->
                            <span class="font-trajan text-[14px] leading-tight text-gray-700 uppercase">Republic of the Philippines</span>

                            <span class="my-1 block h-[1px] w-full max-w-[350px] bg-gray-400"></span>
                            <!-- 4. Department Name - Clickable, links to home - Trajan Pro Font - 12 pt -->
                            <a href="/" class="w-fit font-trajan text-[12px] font-bold text-gray-900 hover:underline">{{ agencyName }}</a>
                            <!-- 5. Agency Name - Clickable, links to home - Trajan Pro Font - 24 pt -->
                            <a href="/" class="w-fit font-trajan text-[24px] font-bold text-gray-900 hover:underline">{{ agencyName }}</a>
                            <!-- 6. Tagline - Trajan Pro Font - 12 pt -->
                            <span class="font-trajan text-[12px] text-gray-600">{{ agencyTagline }}</span>
                        </div>
                    </div>

                    <!-- Clock  -->
                    <div class="flex flex-col items-end text-right md:items-end">
                        <span class="mt-1 font-trajan text-[10px] text-gray-500 sm:text-xs">Philippine Standard Time</span>
                        <span class="font-trajan text-[12px] text-gray-700 sm:text-sm md:text-base">{{ currentDate }}</span>
                        <span class="font-trajan text-[14px] text-gray-700 sm:text-lg md:text-xl">{{ currentTime }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';

const page = usePage();
const siteSettings = page.props.siteSettings || {};

const currentDate = ref('');
const currentTime = ref('');
let timer: number | null = null;

// Dynamic content from site settings
const agencyName = computed(() => siteSettings.agency_name || 'Municipality of Camarines Sur');
const agencyTagline = computed(() => siteSettings.agency_tagline || 'Province of Camarines Sur');

const updateDateTime = () => {
    const now = new Date();

    // Format date to match the image format (e.g., "WEDNESDAY, JULY 30, 2025")
    const options: Intl.DateTimeFormatOptions = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    };
    currentDate.value = now.toLocaleDateString('en-US', options).toUpperCase();

    // Format time to match the image format (e.g., "12:53:56")
    currentTime.value = now.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false,
    });
};

onMounted(() => {
    // Update immediately
    updateDateTime();

    // Update every second
    timer = setInterval(updateDateTime, 1000);
});

onUnmounted(() => {
    // Clean up timer when component is destroyed
    if (timer) {
        clearInterval(timer);
    }
});
</script>
