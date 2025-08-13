<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
<<<<<<< HEAD
import { Activity, ArrowUpRight, BarChart3, Building, Calendar, Download, FileText, Settings, Users } from 'lucide-vue-next';
=======
import { 
    Building, 
    Calendar, 
    Download, 
    FileText, 
    Gavel, 
    Image, 
    Plus, 
    Settings, 
    TrendingUp, 
    Users, 
    Bell,
    BarChart3,
    Activity,
    Clock,
    ArrowUpRight,
    Eye,
    Edit,
    Trash2,
    CheckCircle,
    AlertCircle,
    Info
} from 'lucide-vue-next';
import { ref, computed, onMounted, onUnmounted } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import NotificationsButton from '@/components/NotificationsButton.vue';
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7

// Set page title
document.title = 'Dashboard - Admin Panel';

// Reactive time and date
const currentTime = ref(new Date());
let timeInterval: number | null = null;

// Update time every second
const updateTime = () => {
    currentTime.value = new Date();
};

// Start interval on mount
onMounted(() => {
    updateTime();
    timeInterval = window.setInterval(updateTime, 1000);
});

// Clean up interval on unmount
onUnmounted(() => {
    if (timeInterval) {
        clearInterval(timeInterval);
    }
});

// Computed properties for formatted date and time
const formattedDate = computed(() => {
    return currentTime.value.toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
});

const formattedTime = computed(() => {
    return currentTime.value.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true
    });
});

// Dynamic greeting based on time of day
const greeting = computed(() => {
    const hour = currentTime.value.getHours();
    if (hour < 12) {
        return 'Good morning';
    } else if (hour < 17) {
        return 'Good afternoon';
    } else {
        return 'Good evening';
    }
});

// Define props interface for backend data
interface Props {
    stats: {
        events: number;
        news: number;
        officials: number;
        departments: number;
        gallery_items: number;
        downloads: number;
        bids: number;
        transparency_docs: number;
    };
    changes: {
        events: string;
        news: string;
        officials: string;
        departments: string;
        gallery_items: string;
        downloads: string;
        bids: string;
        transparency_docs: string;
    };
}

const props = defineProps<Props>();

const quickActions = [
    { title: 'Create Event', description: 'Add new event', href: '/admin/events/create', icon: Calendar, color: 'bg-blue-100 text-blue-600' },
    { title: 'Add News', description: 'Publish news article', href: '/admin/news/create', icon: FileText, color: 'bg-green-100 text-green-600' },
    { title: 'Manage Officials', description: 'Update officials', href: '/admin/officials', icon: Users, color: 'bg-purple-100 text-purple-600' },
];

const quickStats = {
    page_views: '12,543',
    active_users: '1,234',
    storage_used: '2.4 GB',
    uptime: '99.9%',
};

const analytics = {
    page_views: { value: '45.2K', change: '+12%' },
    active_users: { value: '3.4K', change: '+8%' },
    downloads: { value: '892', change: '+15%' },
};

const recentActivities = [
    { title: 'Event Created', description: 'Annual Town Festival', time: '2 hours ago', type: 'event' },
    { title: 'News Article Published', description: 'Municipal Budget Update', time: '4 hours ago', type: 'news' },
    { title: 'Official Profile Updated', description: 'Mayor John Smith', time: '1 day ago', type: 'official' },
];

const systemAlerts = [
    { message: 'System backup completed successfully', type: 'success' },
    { message: 'New update available', type: 'info' },
];
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Welcome to your municipality administration panel</p>
                </div>
                <div class="flex items-center gap-3">
<<<<<<< HEAD
=======
                    <NotificationsButton />
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
                    <Link
                        href="/admin/settings"
                        class="inline-flex items-center gap-2 rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        <Settings class="h-4 w-4" />
                        Settings
                    </Link>
                </div>
            </div>
        </template>

        <div class="mt-8 space-y-8">
            <!-- Welcome Section -->
            <div class="rounded-2xl bg-gradient-to-r from-blue-600 to-purple-600 p-8 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
<<<<<<< HEAD
                        <h2 class="text-2xl font-bold">Good morning, Administrator!</h2>
                        <p class="mt-2 text-blue-100">
                            You have {{ systemAlerts.length }} new notifications and {{ props.stats.events + props.stats.news }} pending tasks today.
                        </p>
=======
                        <h2 class="text-2xl font-bold">{{ greeting }}, Administrator!</h2>
                       
                        <p class="mt-1 text-blue-100">
                            You have {{ systemAlerts.length }} new notifications and {{ props.stats.events + props.stats.news }} pending tasks today.
                        </p>
                         <p class="mt-1 text-sm text-blue-100">
                            {{ formattedDate }} at {{ formattedTime }}
                        </p>
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
                    </div>
                    <div class="hidden md:block">
                        <div class="flex items-center gap-4">
                            <div class="text-center">
                                <div class="text-3xl font-bold">{{ props.stats.events }}</div>
                                <div class="text-sm text-blue-100">Active Events</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold">{{ props.stats.news }}</div>
                                <div class="text-sm text-blue-100">News Articles</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900/30">
                            <Calendar class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Events</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ props.stats.events }}</p>
                            <p class="text-sm text-green-600 dark:text-green-400">{{ props.changes.events }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900/30">
                            <FileText class="h-6 w-6 text-green-600 dark:text-green-400" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">News</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ props.stats.news }}</p>
                            <p class="text-sm text-green-600 dark:text-green-400">{{ props.changes.news }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900/30">
                            <Users class="h-6 w-6 text-purple-600 dark:text-purple-400" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Officials</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ props.stats.officials }}</p>
                            <p class="text-sm text-green-600 dark:text-green-400">{{ props.changes.officials }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-900/30">
                            <Building class="h-6 w-6 text-orange-600 dark:text-orange-400" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Departments</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ props.stats.departments }}</p>
                            <p class="text-sm text-green-600 dark:text-green-400">{{ props.changes.departments }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h2>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <Link
                        v-for="action in quickActions"
                        :key="action.title"
                        :href="action.href"
                        class="group flex items-center gap-4 rounded-xl border border-gray-200 p-4 transition-all duration-200 hover:border-gray-300 hover:bg-gray-50 hover:shadow-md dark:border-gray-600 dark:hover:bg-gray-700"
                    >
                        <div :class="['flex h-12 w-12 items-center justify-center rounded-xl', action.color]">
                            <component :is="action.icon" class="h-6 w-6" />
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900 group-hover:text-blue-600 dark:text-white dark:group-hover:text-blue-400">
                                {{ action.title }}
                            </p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ action.description }}</p>
                        </div>
                        <ArrowUpRight class="h-4 w-4 text-gray-400 transition-transform group-hover:translate-x-1 group-hover:translate-y-[-1px]" />
                    </Link>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Quick Stats</h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Page Views</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ quickStats.page_views }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Active Users</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ quickStats.active_users }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Storage Used</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ quickStats.storage_used }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Uptime</span>
                        <span class="text-sm font-medium text-green-600 dark:text-green-400">{{ quickStats.uptime }}</span>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Recent Activity</h2>
                <div class="space-y-4">
                    <div
                        v-for="activity in recentActivities"
                        :key="activity.title"
                        class="flex items-center gap-4 rounded-lg border border-gray-100 p-4 dark:border-gray-600"
                    >
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-700">
                            <Activity class="h-5 w-5 text-gray-600 dark:text-gray-400" />
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900 dark:text-white">{{ activity.title }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ activity.description }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ activity.time }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Analytics Preview -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-6 flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Analytics Overview</h2>
                    <Link
                        href="/admin/analytics"
                        class="inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                    >
                        View Full Analytics
                        <BarChart3 class="h-4 w-4" />
                    </Link>
                </div>
                <div class="grid gap-6 md:grid-cols-3">
                    <div class="rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 p-4 dark:from-blue-900/20 dark:to-blue-900/10">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-600">
                                <Activity class="h-5 w-5 text-white" />
                            </div>
                            <div>
                                <p class="text-sm font-medium text-blue-900 dark:text-blue-100">Page Views</p>
                                <p class="text-2xl font-bold text-blue-900 dark:text-blue-100">{{ analytics.page_views.value }}</p>
                                <p class="text-xs text-blue-700 dark:text-blue-200">{{ analytics.page_views.change }} from last month</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-xl bg-gradient-to-br from-green-50 to-green-100 p-4 dark:from-green-900/20 dark:to-green-900/10">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-600">
                                <Users class="h-5 w-5 text-white" />
                            </div>
                            <div>
                                <p class="text-sm font-medium text-green-900 dark:text-green-100">Active Users</p>
                                <p class="text-2xl font-bold text-green-900 dark:text-green-100">{{ analytics.active_users.value }}</p>
                                <p class="text-xs text-green-700 dark:text-green-200">{{ analytics.active_users.change }} from last month</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 p-4 dark:from-purple-900/20 dark:to-purple-900/10">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-600">
                                <Download class="h-5 w-5 text-white" />
                            </div>
                            <div>
                                <p class="text-sm font-medium text-purple-900 dark:text-purple-100">Downloads</p>
                                <p class="text-2xl font-bold text-purple-900 dark:text-purple-100">{{ analytics.downloads.value }}</p>
                                <p class="text-xs text-purple-700 dark:text-purple-200">{{ analytics.downloads.change }} from last month</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
