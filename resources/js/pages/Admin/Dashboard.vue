<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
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
    Info,
    User,
    Sun,
    Moon,
    Coffee
} from 'lucide-vue-next';
import { computed } from 'vue';

// Set page title
document.title = 'Dashboard - Admin Panel';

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
    recentActivities: Array<{
        title: string;
        description: string;
        time: string;
        type: string;
        status: string;
        icon: string;
        color: string;
    }>;
    systemAlerts: Array<{
        type: string;
        title: string;
        description: string;
        time: string;
    }>;
    quickStats: {
        page_views: string;
        active_users: string;
        storage_used: string;
        uptime: string;
    };
    analytics: {
        page_views: { value: string; change: string; change_type: string };
        active_users: { value: string; change: string; change_type: string };
        downloads: { value: string; change: string; change_type: string };
    };
    user?: {
        name: string;
        email: string;
    };
}

const props = defineProps<Props>();

// Computed properties for dynamic greeting
const currentTime = computed(() => {
    const now = new Date();
    const hour = now.getHours();
    
    if (hour < 12) return { greeting: 'Good morning', icon: Sun, color: 'from-yellow-400 to-orange-500' };
    if (hour < 17) return { greeting: 'Good afternoon', icon: Sun, color: 'from-orange-500 to-red-500' };
    if (hour < 21) return { greeting: 'Good evening', icon: Coffee, color: 'from-purple-500 to-pink-500' };
    return { greeting: 'Good night', icon: Moon, color: 'from-indigo-600 to-purple-700' };
});

const adminName = computed(() => {
    return props.user?.name || 'Administrator';
});

const totalPendingTasks = computed(() => {
    return props.stats.events + props.stats.news + props.stats.bids + props.stats.transparency_docs;
});

const greetingMessage = computed(() => {
    const pending = totalPendingTasks.value;
    let message = '';
    
    if (pending === 0) {
        message = 'All caught up! No pending tasks today.';
    } else if (pending <= 5) {
        message = `You have ${pending} items to review today.`;
    } else if (pending <= 15) {
        message = `You have ${pending} pending tasks. Let's tackle them!`;
    } else {
        message = `${pending} items need your attention. Prioritize wisely!`;
    }
    
    return message;
});

const currentDate = computed(() => {
    const now = new Date();
    return now.toLocaleDateString('en-US', { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
});

const dashboardStats = [
    { 
        name: 'Total Events', 
        value: props.stats.events.toString(), 
        change: props.changes.events,
        changeType: props.changes.events.startsWith('+') ? 'positive' : props.changes.events.startsWith('-') ? 'negative' : 'neutral',
        icon: Calendar, 
        color: 'bg-gradient-to-br from-blue-500 to-blue-600', 
        href: '/admin/events' 
    },
    { 
        name: 'News Articles', 
        value: props.stats.news.toString(), 
        change: props.changes.news,
        changeType: props.changes.news.startsWith('+') ? 'positive' : props.changes.news.startsWith('-') ? 'negative' : 'neutral',
        icon: FileText, 
        color: 'bg-gradient-to-br from-green-500 to-green-600', 
        href: '/admin/news' 
    },
    { 
        name: 'Officials', 
        value: props.stats.officials.toString(), 
        change: props.changes.officials,
        changeType: props.changes.officials.startsWith('+') ? 'positive' : props.changes.officials.startsWith('-') ? 'negative' : 'neutral',
        icon: Users, 
        color: 'bg-gradient-to-br from-purple-500 to-purple-600', 
        href: '/admin/officials' 
    },
    { 
        name: 'Departments', 
        value: props.stats.departments.toString(), 
        change: props.changes.departments,
        changeType: props.changes.departments.startsWith('+') ? 'positive' : props.changes.departments.startsWith('-') ? 'negative' : 'neutral',
        icon: Building, 
        color: 'bg-gradient-to-br from-orange-500 to-orange-600', 
        href: '/admin/departments' 
    },
    { 
        name: 'Gallery Items', 
        value: props.stats.gallery_items.toString(), 
        change: props.changes.gallery_items,
        changeType: props.changes.gallery_items.startsWith('+') ? 'positive' : props.changes.gallery_items.startsWith('-') ? 'negative' : 'neutral',
        icon: Image, 
        color: 'bg-gradient-to-br from-pink-500 to-pink-600', 
        href: '/admin/gallery' 
    },
    { 
        name: 'Downloads', 
        value: props.stats.downloads.toString(), 
        change: props.changes.downloads,
        changeType: props.changes.downloads.startsWith('+') ? 'positive' : props.changes.downloads.startsWith('-') ? 'negative' : 'neutral',
        icon: Download, 
        color: 'bg-gradient-to-br from-indigo-500 to-indigo-600', 
        href: '/admin/downloads' 
    },
    { 
        name: 'Bids', 
        value: props.stats.bids.toString(), 
        change: props.changes.bids,
        changeType: props.changes.bids.startsWith('+') ? 'positive' : props.changes.bids.startsWith('-') ? 'negative' : 'neutral',
        icon: Gavel, 
        color: 'bg-gradient-to-br from-red-500 to-red-600', 
        href: '/admin/bids' 
    },
    { 
        name: 'Transparency Docs', 
        value: props.stats.transparency_docs.toString(), 
        change: props.changes.transparency_docs,
        changeType: props.changes.transparency_docs.startsWith('+') ? 'positive' : props.changes.transparency_docs.startsWith('-') ? 'negative' : 'neutral',
        icon: FileText, 
        color: 'bg-gradient-to-br from-teal-500 to-teal-600', 
        href: '/admin/transparency' 
    },
];

const quickActions = [
    {
        title: 'Create Event',
        description: 'Add new event',
        href: '/admin/events/create',
        icon: Plus,
        color: 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400'
    },
    {
        title: 'Add News',
        description: 'Publish article',
        href: '/admin/news/create',
        icon: Plus,
        color: 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400'
    },
    {
        title: 'Add Official',
        description: 'Create profile',
        href: '/admin/officials/create',
        icon: Plus,
        color: 'bg-purple-100 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400'
    },
    {
        title: 'Upload Media',
        description: 'Add to gallery',
        href: '/admin/gallery/create',
        icon: Plus,
        color: 'bg-pink-100 text-pink-600 dark:bg-pink-900/30 dark:text-pink-400'
    },
    {
        title: 'Add Department',
        description: 'Create department',
        href: '/admin/departments/create',
        icon: Plus,
        color: 'bg-orange-100 text-orange-600 dark:bg-orange-900/30 dark:text-orange-400'
    },
    {
        title: 'Upload Document',
        description: 'Add transparency doc',
        href: '/admin/transparency/create',
        icon: Plus,
        color: 'bg-teal-100 text-teal-600 dark:bg-teal-900/30 dark:text-teal-400'
    }
];

const getStatusIcon = (status: string) => {
    switch (status) {
        case 'success': return CheckCircle;
        case 'warning': return AlertCircle;
        case 'info': return Info;
        default: return Info;
    }
};

const getStatusColor = (status: string) => {
    switch (status) {
        case 'success': return 'text-green-600 dark:text-green-400';
        case 'warning': return 'text-yellow-600 dark:text-yellow-400';
        case 'info': return 'text-blue-600 dark:text-blue-400';
        default: return 'text-gray-600 dark:text-gray-400';
    }
};

const getAlertColor = (type: string) => {
    switch (type) {
        case 'success': return 'border-green-200 bg-green-50 dark:border-green-800 dark:bg-green-900/20';
        case 'warning': return 'border-yellow-200 bg-yellow-50 dark:border-yellow-800 dark:bg-yellow-900/20';
        case 'info': return 'border-blue-200 bg-blue-50 dark:border-blue-800 dark:bg-blue-900/20';
        default: return 'border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800';
    }
};

const getIconComponent = (iconName: string) => {
    switch (iconName) {
        case 'Calendar': return Calendar;
        case 'FileText': return FileText;
        case 'Users': return Users;
        case 'Building': return Building;
        case 'Image': return Image;
        case 'Download': return Download;
        case 'Gavel': return Gavel;
        default: return Info;
    }
};
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Welcome back! Here's what's happening with your municipality today.</p>
                </div>
                <div class="flex items-center gap-3">
                    <button class="relative inline-flex items-center gap-2 rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                        <Bell class="h-4 w-4" />
                        Notifications
                        <span class="absolute -top-1 -right-1 h-3 w-3 rounded-full bg-red-500"></span>
                    </button>
                    <Link
                        href="/admin/settings"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600"
                    >
                        <Settings class="h-4 w-4" />
                        Settings
                    </Link>
                </div>
            </div>
        </template>

        <div class="mt-8 space-y-8">
            <!-- Welcome Section -->
            <div :class="['rounded-2xl bg-gradient-to-r p-8 text-white shadow-lg', currentTime.color]">
                <div class="flex items-center justify-between">
                    <!-- Welcome Admin Section -->
                    <div>
                        <div class="flex items-center gap-3">
                            <component :is="currentTime.icon" class="h-8 w-8" />
                            <h2 class="text-2xl font-bold">{{ currentTime.greeting }}, {{ adminName }}!</h2>
                        </div>
                        <p class="mt-2 text-white/90">{{ greetingMessage }}</p>
                        <p class="mt-1 text-sm text-white/80">{{ currentDate }}</p>
                    </div>
                    <div class="hidden md:block">
                        <div class="flex items-center gap-6">
                            <div class="text-center">
                                <div class="text-3xl font-bold">{{ stats.events }}</div>
                                <div class="text-sm text-white/80">Active Events</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold">{{ quickStats.active_users }}</div>
                                <div class="text-sm text-white/80">Total Visitors</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold">{{ totalPendingTasks }}</div>
                                <div class="text-sm text-white/80">Pending Tasks</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div
v-for="stat in dashboardStats"
                    :key="stat.name"
                    class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-300 hover:shadow-lg hover:scale-105 dark:border-gray-700 dark:bg-gray-800"
                >
                    <Link :href="stat.href" class="block">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ stat.name }}</p>
                                <div class="mt-2 flex items-baseline gap-2">
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ stat.value }}</p>
                                    <span 
                                        :class="[
                                            'text-sm font-medium',
                                            stat.changeType === 'positive' ? 'text-green-600 dark:text-green-400' : 
                                            stat.changeType === 'negative' ? 'text-red-600 dark:text-red-400' : 
                                            'text-gray-600 dark:text-gray-400'
                                        ]"
                                    >
                                        {{ stat.change }}
                                    </span>
                                </div>
                            </div>
                            <div :class="['flex h-14 w-14 items-center justify-center rounded-xl shadow-lg', stat.color]">
                                <component :is="stat.icon" class="h-7 w-7 text-white" />
                            </div>
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                                <TrendingUp class="h-4 w-4" />
                                <span>View Details</span>
                            </div>
                            <ArrowUpRight class="h-4 w-4 text-gray-400 transition-transform group-hover:translate-x-1 group-hover:translate-y-[-1px]" />
                        </div>
                    </Link>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid gap-8 lg:grid-cols-3">
                <!-- Quick Actions -->
                <div class="lg:col-span-2">
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="mb-6 flex items-center justify-between">
                            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Quick Actions</h2>
                            <Link 
                                href="/admin"
                                class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                            >
                                View All
                            </Link>
                        </div>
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
                                    <p class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">{{ action.title }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ action.description }}</p>
                                </div>
                                <ArrowUpRight class="h-4 w-4 text-gray-400 transition-transform group-hover:translate-x-1 group-hover:translate-y-[-1px]" />
                            </Link>
                        </div>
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
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-6 flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Recent Activity</h2>
                    <Link 
                        href="/admin/activity"
                        class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                    >
                        View All Activity
                    </Link>
                </div>
                <div class="space-y-4">
                    <div
                        v-for="activity in recentActivities"
                        :key="activity.title"
                        class="group flex items-center gap-4 rounded-xl border border-gray-100 p-4 transition-all duration-200 hover:border-gray-200 hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700"
                    >
                        <div :class="['flex h-12 w-12 items-center justify-center rounded-xl', activity.color]">
                            <component :is="getIconComponent(activity.icon)" class="h-6 w-6 text-white" />
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <p class="font-medium text-gray-900 dark:text-white">{{ activity.title }}</p>
                                <component 
                                    :is="getStatusIcon(activity.status)" 
                                    :class="['h-4 w-4', getStatusColor(activity.status)]" 
                                />
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ activity.description }}</p>
                            <div class="mt-1 flex items-center gap-2 text-xs text-gray-500 dark:text-gray-500">
                                <Clock class="h-3 w-3" />
                                {{ activity.time }}
                            </div>
                        </div>
                        <div class="flex items-center gap-2 opacity-0 transition-opacity group-hover:opacity-100">
                            <button class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300">
                                <Eye class="h-4 w-4" />
                            </button>
                            <button class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300">
                                <Edit class="h-4 w-4" />
                            </button>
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
    </AppLayout>
</template>
