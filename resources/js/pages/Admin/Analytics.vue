<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { BarChart3, AlertTriangle, ArrowUpRight, Clock, FileText } from 'lucide-vue-next';

interface Props {
    stats: {
        total_errors: number;
        errors_last_24h: number;
        unique_error_types: number;
        slowest_response_ms: number;
    };
    recentErrors: Array<{
        id: number;
        exception: string;
        message: string;
        url: string;
        method: string;
        status: number;
        created_at: string;
        response_time_ms: number;
        user: { email?: string | null; name?: string | null } | null;
    }>;
    dailyTrend: Array<{ day: string; count: number }>;
}

const props = defineProps<Props>();

const formatDate = (value: string) => new Date(value).toLocaleString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
});
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Analytics', href: '/admin/analytics' },
        ]"
    >
        <div class="mt-8 space-y-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Analytics</h1>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Monitoring overview for application errors and system health.</p>
                </div>
                <Link
                    href="/admin"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200"
                >
                    <ArrowUpRight class="h-4 w-4" />
                    Back to Dashboard
                </Link>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Errors</p>
                            <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">{{ props.stats.total_errors }}</p>
                        </div>
                        <AlertTriangle class="h-7 w-7 text-red-500" />
                    </div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Last 24h</p>
                            <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">{{ props.stats.errors_last_24h }}</p>
                        </div>
                        <Clock class="h-7 w-7 text-sky-500" />
                    </div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Unique Types</p>
                            <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">{{ props.stats.unique_error_types }}</p>
                        </div>
                        <FileText class="h-7 w-7 text-emerald-500" />
                    </div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Max Response</p>
                            <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">{{ props.stats.slowest_response_ms }} ms</p>
                        </div>
                        <BarChart3 class="h-7 w-7 text-indigo-500" />
                    </div>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-3">
                <div class="xl:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Error Trend</h2>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Errors created each day for the last 7 days.</p>
                        </div>
                    </div>
                    <div class="mt-6 grid gap-3">
                        <div v-for="item in props.dailyTrend" :key="item.day" class="rounded-xl bg-slate-50 p-4 dark:bg-slate-900">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-700 dark:text-gray-300">{{ item.day }}</span>
                                <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ item.count }}</span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                <div
                                    class="h-full rounded-full bg-blue-600"
                                    :style="{ width: Math.min(100, item.count * 10) + '%' }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Errors</h2>
                    <div class="mt-4 space-y-4">
                        <div v-for="error in props.recentErrors" :key="error.id" class="rounded-2xl border border-gray-100 bg-slate-50 p-4 dark:border-gray-700 dark:bg-slate-900">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ error.exception }}</p>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ error.message }}</p>
                                </div>
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700 dark:bg-red-900/40 dark:text-red-300">{{ error.status }}</span>
                            </div>
                            <div class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                                <p><strong>URL:</strong> {{ error.url }}</p>
                                <p><strong>Time:</strong> {{ formatDate(error.created_at) }}</p>
                                <p><strong>User:</strong> {{ error.user?.email || 'guest' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
