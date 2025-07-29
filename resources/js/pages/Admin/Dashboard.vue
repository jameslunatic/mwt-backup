<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Building, Calendar, Download, FileText, Gavel, Image, Plus, Settings, TrendingUp, Users } from 'lucide-vue-next';

// Set page title
document.title = 'Dashboard - Admin Panel';

// Mock data - replace with actual data from your backend
const stats = [
    { name: 'Total Events', value: '24', icon: Calendar, color: 'bg-blue-500', href: '/admin/events' },
    { name: 'News Articles', value: '18', icon: FileText, color: 'bg-green-500', href: '/admin/news' },
    { name: 'Officials', value: '12', icon: Users, color: 'bg-purple-500', href: '/admin/officials' },
    { name: 'Departments', value: '8', icon: Building, color: 'bg-orange-500', href: '/admin/departments' },
    { name: 'Gallery Items', value: '45', icon: Image, color: 'bg-pink-500', href: '/admin/gallery' },
    { name: 'Downloads', value: '32', icon: Download, color: 'bg-indigo-500', href: '/admin/downloads' },
    { name: 'Bids', value: '15', icon: Gavel, color: 'bg-red-500', href: '/admin/bids' },
    { name: 'Transparency Docs', value: '28', icon: FileText, color: 'bg-teal-500', href: '/admin/transparency-docs' },
];

const recentActivities = [
    { title: 'New Event Created', description: 'Summer Festival 2024', time: '2 hours ago', type: 'event' },
    { title: 'News Article Published', description: 'Municipal Budget Update', time: '4 hours ago', type: 'news' },
    { title: 'Official Profile Updated', description: 'Mayor John Smith', time: '1 day ago', type: 'official' },
    { title: 'New Department Added', description: 'Digital Services', time: '2 days ago', type: 'department' },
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

        <div class="mt-6 space-y-6">
            <!-- Stats Grid -->
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="stat in stats"
                    :key="stat.name"
                    class="group relative overflow-hidden rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                >
                    <Link :href="stat.href" class="block">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ stat.name }}</p>
                                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ stat.value }}</p>
                            </div>
                            <div :class="['flex h-12 w-12 items-center justify-center rounded-lg', stat.color]">
                                <component :is="stat.icon" class="h-6 w-6 text-white" />
                            </div>
                        </div>
                        <div class="mt-4 flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                            <TrendingUp class="h-4 w-4" />
                            <span>View Details</span>
                        </div>
                    </Link>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h2>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <Link
                        href="/admin/events/create"
                        class="flex items-center gap-3 rounded-lg border border-gray-200 p-4 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700"
                    >
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900/30">
                            <Plus class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">Create Event</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Add new event</p>
                        </div>
                    </Link>
                    <Link
                        href="/admin/news/create"
                        class="flex items-center gap-3 rounded-lg border border-gray-200 p-4 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700"
                    >
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900/30">
                            <Plus class="h-5 w-5 text-green-600 dark:text-green-400" />
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">Add News</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Publish article</p>
                        </div>
                    </Link>
                    <Link
                        href="/admin/officials/create"
                        class="flex items-center gap-3 rounded-lg border border-gray-200 p-4 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700"
                    >
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900/30">
                            <Plus class="h-5 w-5 text-purple-600 dark:text-purple-400" />
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">Add Official</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Create profile</p>
                        </div>
                    </Link>
                    <Link
                        href="/admin/gallery/create"
                        class="flex items-center gap-3 rounded-lg border border-gray-200 p-4 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700"
                    >
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-pink-100 dark:bg-pink-900/30">
                            <Plus class="h-5 w-5 text-pink-600 dark:text-pink-400" />
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">Upload Media</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Add to gallery</p>
                        </div>
                    </Link>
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
                            <component
                                :is="
                                    activity.type === 'event'
                                        ? Calendar
                                        : activity.type === 'news'
                                          ? FileText
                                          : activity.type === 'official'
                                            ? Users
                                            : Building
                                "
                                class="h-5 w-5 text-gray-600 dark:text-gray-400"
                            />
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900 dark:text-white">{{ activity.title }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ activity.description }}</p>
                        </div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ activity.time }}</div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
