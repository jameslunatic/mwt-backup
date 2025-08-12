<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { usePage } from '@inertiajs/vue3';

const settings = usePage().props.settings as any;
</script>

<template>
    <div class="flex aspect-square size-8 items-center justify-center rounded-md text-sidebar-primary-foreground">
        <img 
            v-if="settings?.logo" 
            :src="settings.logo" 
            alt="Logo" 
            class="size-15 object-contain"
        />
        <AppLogoIcon v-else class="w-10 h-10 p-2 bg-black text-white rounded" />
    </div>
    <div class="ml-1 grid flex-1 text-left text-sm">
        <span class="mb-0.5 truncate leading-tight font-semibold">{{ settings?.site_title || 'Laravel Starter Kit' }}</span>
    </div>
</template>
