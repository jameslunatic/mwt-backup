<template>
    <nav class="flex items-center justify-between px-4 py-3 bg-white border-t border-gray-200 sm:px-6 dark:bg-gray-800 dark:border-gray-700">
        <div class="flex justify-between flex-1 sm:hidden">
            <Link
                v-if="prevUrl"
                :href="prevUrl"
                preserve-state="true"
                preserve-scroll="true"
                class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-600"
            >
                Previous
            </Link>
            <span v-else aria-disabled="true" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:text-gray-500">
                Previous
            </span>
            <Link
                v-if="nextUrl"
                :href="nextUrl"
                preserve-state="true"
                preserve-scroll="true"
                class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-600"
            >
                Next
            </Link>
            <span v-else aria-disabled="true" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:text-gray-500">
                Next
            </span>
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <p class="text-sm text-gray-700 dark:text-gray-300">
                    Showing
                    <span class="font-medium">{{ links.from || 0 }}</span>
                    to
                    <span class="font-medium">{{ links.to || 0 }}</span>
                    of
                    <span class="font-medium">{{ links.total || 0 }}</span>
                    results
                </p>

            </div>
            <div>
                <nav class="relative z-0 inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                    <Link
                        v-if="firstPageLink && firstPageLink.url && !isOnFirstPage"
                        :href="firstPageLink.url"
                        preserve-state="true"
                        preserve-scroll="true"
                        title="First page"
                        class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-l-md hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        <span class="sr-only">First</span>
                        <ChevronsLeft class="w-5 h-5" />
                    </Link>
                    <span v-else class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-l-md cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:text-gray-500">
                        <span class="sr-only">First</span>
                        <ChevronsLeft class="w-5 h-5" />
                    </span>
                    <Link
                        v-if="prevUrl"
                        :href="prevUrl"
                        preserve-state="true"
                        preserve-scroll="true"
                        class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        <span class="sr-only">Previous</span>
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <span v-else class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:text-gray-500">
                        <span class="sr-only">Previous</span>
                        <ArrowLeft class="w-5 h-5" />
                    </span>
                    <template v-for="(link, index) in pageNumberLinks" :key="index">
                        <span v-if="link.url === null" aria-disabled="true" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400">
                            {{ link.label }}
                        </span>
                        <Link
                            v-else-if="!link.active"
                            :href="link.url"
                            preserve-state="true"
                            preserve-scroll="true"
                            class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-600"
                        >
                            {{ link.label }}
                        </Link>
                        <span v-else aria-current="page" class="relative z-10 inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-indigo-500 dark:bg-indigo-500 dark:border-indigo-400">
                            {{ link.label }}
                        </span>
                    </template>
                    <Link
                        v-if="nextUrl"
                        :href="nextUrl"
                        preserve-state="true"
                        preserve-scroll="true"
                        class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        <span class="sr-only">Next</span>
                        <ArrowRight class="w-5 h-5" />
                    </Link>
                    <span v-else aria-disabled="true" class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:text-gray-500">
                        <span class="sr-only">Next</span>
                        <ArrowRight class="w-5 h-5" />
                    </span>
                    <Link
                        v-if="lastPageLink && lastPageLink.url && !isOnLastPage"
                        :href="lastPageLink.url"
                        preserve-state="true"
                        preserve-scroll="true"
                        title="Last page"
                        class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-md hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        <span class="sr-only">Last</span>
                        <ChevronsRight class="w-5 h-5" />
                    </Link>
                    <span v-else class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-md cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:text-gray-500">
                        <span class="sr-only">Last</span>
                        <ChevronsRight class="w-5 h-5" />
                    </span>
                </nav>


            </div>
            <div class="flex items-center gap-2">
                    <label for="jump-page" class="text-sm text-gray-700 dark:text-gray-300">Jump to:</label>
                    <input
                        id="jump-page"
                        v-model="jumpToPage"
                        type="number"
                        min="1"
                        :max="lastPageLink?.label || 1"
                        @keyup.enter="handleJumpToPage"
                        placeholder="Page #"
                        class="w-16 rounded-md border border-gray-300 bg-white px-2 py-1 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    />
                    <button
                        @click="handleJumpToPage"
                        class="rounded-md border border-gray-300 bg-white px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        Go
                    </button>
                </div>
        </div>
    </nav>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, ChevronsLeft, ChevronsRight } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps({
    links: {
        type: Object,
        required: true,
    },
});

const prevUrl = computed(() => props.links.prev_page_url ?? props.links.links?.prev ?? null);
const nextUrl = computed(() => props.links.next_page_url ?? props.links.links?.next ?? null);
const pageLinks = computed(() => {
    if (Array.isArray(props.links.links)) {
        return props.links.links;
    }

    if (props.links.links && Array.isArray(props.links.links.links)) {
        return props.links.links.links;
    }

    return [];
});

const pageNumberLinks = computed(() => {
    return pageLinks.value.filter((link) => {
        const label = String(link.label || '').trim();
        return !label.includes('Previous') && !label.includes('Next');
    });
});

const firstPageLink = computed(() => {
    return pageNumberLinks.value.find((link) => String(link.label).trim() === '1');
});

const lastPageLink = computed(() => {
    const filtered = pageNumberLinks.value.filter(
        (link) => String(link.label).trim() !== '...',
    );
    return filtered[filtered.length - 1];
});

const currentPage = computed(() => {
    return pageNumberLinks.value.find((link) => link.active);
});

const currentPageNumber = computed(() => parseInt(currentPage.value?.label || '0', 10));
const firstPageNumber = computed(() => parseInt(firstPageLink.value?.label || '0', 10));
const lastPageNumber = computed(() => parseInt(lastPageLink.value?.label || '0', 10));

const isOnFirstPage = computed(() => currentPageNumber.value > 0 && currentPageNumber.value === firstPageNumber.value);
const isOnLastPage = computed(() => currentPageNumber.value > 0 && currentPageNumber.value === lastPageNumber.value);

const jumpToPage = ref('');

const handleJumpToPage = () => {
    const pageNum = parseInt(jumpToPage.value);
    if (
        pageNum &&
        pageNum > 0 &&
        pageNum !== parseInt(currentPage.value?.label || 0)
    ) {
        const targetLink = pageNumberLinks.value.find(
            (link) => String(link.label).trim() === String(pageNum),
        );
        if (targetLink && targetLink.url) {
            router.visit(targetLink.url, {
                preserveState: true,
                preserveScroll: true,
            });
            jumpToPage.value = '';
        }
    }
};
</script>
