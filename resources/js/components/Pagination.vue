<template>
    <nav class="relative z-0 inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
        <a
            v-for="link in links"
            :key="link.label"
            :href="link.url || '#'"
            v-html="link.label"
            :class="[
                link.active ? 'z-10 border-indigo-500 bg-indigo-50 text-indigo-600' : 'border-gray-300 bg-white text-gray-500 hover:bg-gray-50',
                'relative inline-flex items-center border px-4 py-2 text-sm font-medium',
            ]"
            :aria-current="link.active ? 'page' : undefined"
            @click.prevent="navigate(link.url)"
        ></a>
    </nav>
</template>

<script setup lang="ts">
import { router } from '@inertiajs/vue3';

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

const props = defineProps<{
    links: PaginationLink[];
}>();

const navigate = (url: string | null) => {
    if (url) {
        router.visit(url, {
            preserveState: true,
            preserveScroll: true,
        });
    }
};
</script>
