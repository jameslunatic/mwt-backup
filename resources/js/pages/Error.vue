<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { AlertCircle, ArrowLeft, Home, RefreshCw } from 'lucide-vue-next';
import { computed } from 'vue';

interface Props {
    statusCode?: number;
    statusText?: string;
    message?: string;
    incident_id?: string;
    show_shell?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    statusCode: 500,
    statusText: 'Server Error',
    message: 'Something went wrong on our end.',
    incident_id: '',
    show_shell: true,
});

const breadcrumbs = computed(() => [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Error', href: '#' },
]);

const handleRetry = () => {
    window.history.back();
};

const handleGoToOfficials = () => {
    router.visit('/admin/officials');
};
</script>

<template>
    <AppLayout v-if="show_shell" :breadcrumbs="breadcrumbs">
        <div class="flex items-center justify-center px-4 py-16">
            <div class="w-full max-w-md space-y-6">
                <!-- Error Icon -->
                <div class="flex justify-center">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">
                        <AlertCircle class="h-8 w-8 text-red-600 dark:text-red-400" />
                    </div>
                </div>

                <!-- Error Content -->
                <div class="space-y-3 text-center">
                    <div class="space-y-1">
                        <h1 class="text-4xl font-bold text-gray-900 dark:text-white">
                            {{ statusCode }}
                        </h1>
                        <p class="text-lg font-medium text-gray-600 dark:text-gray-300">
                            {{ statusText }}
                        </p>
                    </div>

                    <p class="text-gray-600 dark:text-gray-400">
                        {{ message }}
                    </p>
                </div>

                <!-- Incident ID -->
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800/50">
                    <p class="mb-1 text-xs font-semibold tracking-wide text-gray-600 uppercase dark:text-gray-400">Incident ID for Support</p>
                    <p class="font-mono text-sm font-semibold text-gray-900 dark:text-gray-100">
                        {{ incident_id }}
                    </p>
                    <p class="mt-2 text-xs text-gray-600 dark:text-gray-400">
                        Please provide this ID when contacting support to help us investigate the issue.
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <!-- Try Again Button -->
                    <button
                        @click="handleRetry"
                        class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition-colors hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-offset-gray-900"
                    >
                        <RefreshCw class="h-4 w-4" />
                        Try Again
                    </button>

                    <!-- Go to Officials Button -->
                    <button
                        @click="handleGoToOfficials"
                        class="flex w-full items-center justify-center gap-2 rounded-lg bg-gray-200 px-4 py-2.5 text-sm font-medium text-gray-900 shadow-sm transition-colors hover:bg-gray-300 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 focus:outline-none dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600 dark:focus:ring-offset-gray-900"
                    >
                        <Home class="h-4 w-4" />
                        Go to Officials
                    </button>

                    <!-- Back Button -->
                    <button
                        @click="() => router.visit('/admin')"
                        class="flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700 dark:focus:ring-offset-gray-900"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Dashboard
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>

    <!-- Fallback without app shell (if needed) -->
    <div v-else class="flex min-h-screen items-center justify-center bg-gradient-to-br from-slate-900 to-slate-950 px-4 py-16">
        <div class="w-full max-w-md space-y-6">
            <!-- Error Icon -->
            <div class="flex justify-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">
                    <AlertCircle class="h-8 w-8 text-red-600 dark:text-red-400" />
                </div>
            </div>

            <!-- Error Content -->
            <div class="space-y-3 text-center">
                <div class="space-y-1">
                    <h1 class="text-4xl font-bold text-gray-100">{{ statusCode }}</h1>
                    <p class="text-lg font-medium text-gray-400">{{ statusText }}</p>
                </div>
                <p class="text-gray-400">{{ message }}</p>
            </div>

            <!-- Incident ID -->
            <div class="rounded-lg border border-gray-700 bg-gray-800/50 p-4">
                <p class="mb-1 text-xs font-semibold tracking-wide text-gray-500 uppercase">Incident ID</p>
                <p class="font-mono text-sm font-semibold text-gray-100">{{ incident_id }}</p>
            </div>

            <!-- Back Link -->
            <Link
                href="/admin"
                class="block w-full rounded-lg bg-blue-600 px-4 py-2.5 text-center text-sm font-medium text-white shadow-sm transition-colors hover:bg-blue-700"
            >
                Return to Application
            </Link>
        </div>
    </div>
</template>

<style scoped>
/* Smooth transitions for interactive elements */
button,
a {
    transition-property: color, background-color, border-color, box-shadow, transform;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
}

button:active,
a:active {
    transform: scale(0.98);
}
</style>
