<template>
    <div class="rounded-lg bg-white p-6 text-gray-800 shadow-lg">
        <div class="mb-1 flex items-center justify-between">
            <h3 class="text-xl font-bold">Weather</h3>
            <div class="text-sm text-gray-500">{{ currentDate }}</div>
        </div>
        <div
            id="ww_d89be18a36ad0"
            v="1.3"
            loc="id"
            a='{"t":"responsive","lang":"en","sl_lpl":1,"ids":["wl5386"],"font":"Arial","sl_ics":"one_a","sl_sot":"celsius","cl_bkg":"#FFFFFF00","cl_font":"#000000","cl_cloud":"#d4d4d4","cl_persp":"#2196F3","cl_sun":"#FFC107","cl_moon":"#FFC107","cl_thund":"#FF5722","cl_odd":"#00000000"}'
        >
            <a href="https://weatherwidget.org/" id="ww_d89be18a36ad0_u" target="_blank">Html weather widget</a>
        </div>
    </div>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue';

const currentDate = ref('');

const updateDate = () => {
    const now = new Date();

    // Format date to match the image format (e.g., "WEDNESDAY, JULY 30, 2025")
    const options: Intl.DateTimeFormatOptions = {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    };
    currentDate.value = now.toLocaleDateString('en-US', options).toUpperCase();
};

onMounted(() => {
    updateDate();

    // Load the weather widget script dynamically to avoid CORS issues
    const script = document.createElement('script');
    script.src = 'https://app3.weatherwidget.org/js/?id=ww_d89be18a36ad0';
    script.async = true;
    document.head.appendChild(script);
});
</script>
