<template>
    <!-- Embedded Map: Municipality Location -->
    <div class="mt-12">
        <h3 class="mb-6 flex items-center text-2xl font-bold text-gray-900">Municipality Location</h3>
        <div class="h-96 w-full overflow-hidden rounded-lg shadow-lg">
            <div v-if="responsiveMapEmbed" class="h-full w-full">
                <div class="h-full w-full" v-html="responsiveMapEmbed"></div>
            </div>
            <div v-else class="flex h-full w-full items-center justify-center rounded-lg border border-dashed text-gray-500">
                No map embed code available.
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const siteSettings: SiteSettings = (page.props.settings as SiteSettings) || {
    map_embed: '',
};

interface SiteSettings {
    map_embed: string;
}

const responsiveMapEmbed = computed(() => {
    let html = siteSettings.map_embed;
    if (!html) return null;

    html = html.replace(/(width|height)=["'][^"']*["']/g, '$1="100%"');

    return html;
});
</script>
