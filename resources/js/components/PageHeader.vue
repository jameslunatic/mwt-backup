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

const props = withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
    subtitle: '',
});

const truncateBreadcrumbLabel = (label: string, maxLength = 32): string => {
    if (label.length <= maxLength) {
        return label;
    }

    const partLength = Math.floor((maxLength - 1) / 2);
    return `${label.slice(0, partLength)}…${label.slice(label.length - partLength)}`;
};
</script>

<template>
    <div class="mt-5 mb-5 rounded-lg border border-b border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
        <div class="mx-auto w-full px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 py-6 md:flex-row md:items-center md:justify-between">
                <div class="min-w-0">
                    <nav v-if="props.breadcrumbs && props.breadcrumbs.length" class="mb-2 flex max-w-full min-w-0" aria-label="Breadcrumb">
                        <ol class="inline-flex max-w-full min-w-0 items-center space-x-1 md:space-x-3">
                            <li v-for="(c, i) in props.breadcrumbs" :key="i" class="inline-flex max-w-full min-w-0 items-center">
                                <template v-if="c.href">
                                    <Link
                                        :href="c.href"
                                        class="truncate-text text-gray-700 hover:text-blue-600 dark:text-gray-300 dark:hover:text-blue-400"
                                        >{{ c.label }}</Link
                                    >
                                </template>
                                <template v-else>
                                    <span class="truncate-text text-gray-500 dark:text-gray-400" :title="c.label">
                                        {{ truncateBreadcrumbLabel(c.label) }}
                                    </span>
                                </template>
                                <svg
                                    v-if="i < props.breadcrumbs.length - 1"
                                    class="mx-1 h-3 w-3 text-gray-400"
                                    fill="currentColor"
                                    viewBox="0 0 20 20"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd"
                                    ></path>
                                </svg>
                            </li>
                        </ol>
                    </nav>
                    <div class="flex flex-col">
                        <h1 class="truncate-text text-2xl font-bold text-gray-900 dark:text-white">{{ props.title }}</h1>
                        <p v-if="props.subtitle" class="truncate-text mt-1 text-sm text-gray-600 dark:text-white">{{ props.subtitle }}</p>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-3">
                    <slot name="actions" />
                </div>
            </div>
        </div>
    </div>
</template>
