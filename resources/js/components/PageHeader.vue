<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
export interface Crumb {
    label: string;
    href?: string;
}

interface Props {
    breadcrumbs?: Crumb[];
    title: string;
    subtitle?: string;
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
    subtitle: '',
});
</script>

<template>
    <div class="mt-5 mb-5 rounded-lg border border-b border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
        <div class="mx-auto w-full px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-6">
                <div>
                    <nav v-if="breadcrumbs && breadcrumbs.length" class="mb-2 flex" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-3">
                            <li v-for="(c, i) in breadcrumbs" :key="i" class="inline-flex items-center">
                                <template v-if="c.href">
                                    <Link :href="c.href" class="text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400">{{
                                        c.label
                                    }}</Link>
                                </template>
                                <template v-else>
                                    <span class="text-gray-500 dark:text-gray-400">{{ c.label }}</span>
                                </template>
                                <svg v-if="i < breadcrumbs.length - 1" class="mx-1 h-3 w-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd"
                                    ></path>
                                </svg>
                            </li>
                        </ol>
                    </nav>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ title }}</h1>
                    <p v-if="subtitle" class="mt-1 text-sm text-gray-600 dark:text-white">{{ subtitle }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <slot name="actions" />
                </div>
            </div>
        </div>
    </div>
</template>
