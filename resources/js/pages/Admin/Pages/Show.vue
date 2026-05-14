<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Briefcase, Calendar, Eye, Info, Layout, Target, Undo2, Users } from 'lucide-vue-next';

interface Service {
    icon: string;
    service_name: string;
    description: string;
}

interface Personnel {
    name: string;
    position: string;
}

interface PageData {
    id: number;
    title: string;
    display_title: string;
    slug: string;
    tagline: string;
    description: string;
    mission: string;
    vision: string;
    logo: string;
    status: 'draft' | 'published' | 'archived';
    published_at: string | null;
    services_offered: Service[];
    organization: Personnel[];
    created_at: string;
    updated_at: string;
}

const page = usePage().props.page as PageData;
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Pages', href: '/admin/pages' },
            { title: page.title, href: `/admin/pages/${page.id}` },
        ]"
    >
        <PageHeader :title="page.title" :subtitle="`Details for Page ID: ${page.id}`">
            <template #actions>
                <Link
                    :href="`/admin/pages/${page.id}/edit`"
                    class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none"
                >
                    Edit Page
                </Link>
                <Link
                    href="/admin/pages"
                    class="ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Pages
                </Link>
            </template>
        </PageHeader>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-200">
                        <div class="grid min-w-0 grid-cols-1 gap-8 md:grid-cols-4">
                            <div class="min-w-0 space-y-6">
                                <div>
                                    <h2 class="mb-4 flex items-center border-b pb-2 text-xl font-bold text-gray-700 dark:text-white">
                                        <Layout class="mr-2 h-5 w-5" /> Branding
                                    </h2>
                                    <div
                                        class="flex flex-col items-center justify-center overflow-hidden rounded-lg border-2 border-dashed border-gray-200 p-6 dark:border-gray-700"
                                    >
                                        <img v-if="page.logo" :src="`/storage/${page.logo}`" alt="Logo" class="mb-4 h-32 w-32 object-contain" />
                                        <div v-else class="text-sm text-gray-400 italic">No logo uploaded</div>
                                    </div>
                                    <p class="truncate-text mt-3 max-w-full font-mono text-xs text-gray-500">{{ page.slug }}</p>
                                </div>

                                <div class="min-w-0 space-y-4">
                                    <h2 class="mb-4 flex items-center border-b pb-2 text-xl font-bold text-gray-700 dark:text-white">
                                        <Info class="mr-2 h-5 w-5" /> Status & Metadata
                                    </h2>
                                    <div class="min-w-0 text-sm">
                                        <p class="font-medium text-gray-500 dark:text-gray-400">Title</p>
                                        <p class="text-md text-wrap-anywhere max-w-full break-words">{{ page.title || 'N/A' }}</p>
                                    </div>
                                    <div class="min-w-0 text-sm">
                                        <p class="font-medium text-gray-500 dark:text-gray-400">Display Title</p>
                                        <p class="text-md text-wrap-anywhere max-w-full break-words">{{ page.display_title || 'N/A' }}</p>
                                    </div>
                                    <div class="min-w-0 text-sm">
                                        <p class="font-medium text-gray-500 dark:text-gray-400">Slug</p>
                                        <p class="text-md text-wrap-anywhere max-w-full break-words">{{ page.slug || 'N/A' }}</p>
                                    </div>
                                    <div class="text-sm">
                                        <p class="font-medium text-gray-500 dark:text-gray-400">Publish Status</p>
                                        <span
                                            :class="{
                                                'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300': page.status === 'published',
                                                'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300': page.status === 'draft',
                                                'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300': page.status === 'archived',
                                            }"
                                            class="mt-1 inline-flex items-center rounded-full px-3 py-0.5 text-xs font-medium capitalize"
                                        >
                                            {{ page.status }}
                                        </span>
                                    </div>
                                    <div class="text-sm">
                                        <p class="flex items-center font-medium text-gray-500 dark:text-gray-400">
                                            <Calendar class="mr-1 h-3 w-3" /> Published At
                                        </p>
                                        <p class="text-md text-wrap-anywhere max-w-full break-words">
                                            {{ page.published_at ? new Date(page.published_at).toLocaleString() : 'Not set' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="min-w-0 space-y-8 md:col-span-3">
                                <div>
                                    <h2 class="mb-4 border-b pb-2 text-xl font-bold text-gray-700 dark:text-white">General Information</h2>
                                    <div class="mb-4">
                                        <p class="text-sm font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">Tagline</p>
                                        <p
                                            class="text-wrap-anywhere text-lg break-words whitespace-normal text-indigo-600 italic dark:text-indigo-400"
                                        >
                                            "{{ page.tagline || 'No tagline set' }}"
                                        </p>
                                    </div>
                                    <div class="prose dark:prose-invert max-w-none">
                                        <p class="mb-1 text-sm font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">Description</p>
                                        <p class="text-wrap-anywhere break-words whitespace-pre-wrap">
                                            {{ page.description || 'No description provided.' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <div class="rounded-lg bg-indigo-50 p-4 dark:bg-indigo-900/20">
                                        <h3 class="flex items-center font-bold text-indigo-900 dark:text-indigo-300">
                                            <Target class="mr-2 h-4 w-4" /> Mission
                                        </h3>
                                        <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">{{ page.mission || 'Mission not defined.' }}</p>
                                    </div>
                                    <div class="rounded-lg bg-emerald-50 p-4 dark:bg-emerald-900/20">
                                        <h3 class="flex items-center font-bold text-emerald-900 dark:text-emerald-300">
                                            <Eye class="mr-2 h-4 w-4" /> Vision
                                        </h3>
                                        <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">{{ page.vision || 'Vision not defined.' }}</p>
                                    </div>
                                </div>

                                <div>
                                    <h2 class="mb-4 flex items-center border-b pb-2 text-xl font-bold text-gray-700 dark:text-white">
                                        <Briefcase class="mr-2 h-5 w-5" /> Services Offered
                                    </h2>
                                    <div v-if="page.services_offered?.length" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div
                                            v-for="(service, index) in page.services_offered"
                                            :key="index"
                                            class="flex gap-4 rounded-lg border border-gray-200 p-4 dark:border-gray-700"
                                        >
                                            <div class="flex-shrink-0">
                                                <div class="rounded-bg flex h-10 w-10 items-center justify-center bg-gray-100 dark:bg-gray-700">
                                                    <img v-if="service.icon" :src="service.icon" class="h-6 w-6" alt="Icon" />
                                                    <Briefcase v-else class="h-5 w-5 text-gray-400" />
                                                </div>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-900 dark:text-white">{{ service.service_name }}</h4>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ service.description }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <p v-else class="text-sm text-gray-500 italic">No services listed.</p>
                                </div>

                                <div>
                                    <h2 class="mb-4 flex items-center border-b pb-2 text-xl font-bold text-gray-700 dark:text-white">
                                        <Users class="mr-2 h-5 w-5" /> Organization Structure
                                    </h2>
                                    <div
                                        v-if="page.organization?.length"
                                        class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700"
                                    >
                                        <table class="min-w-full table-fixed divide-y divide-gray-200 dark:divide-gray-700">
                                            <thead class="bg-gray-50 dark:bg-gray-900">
                                                <tr>
                                                    <th
                                                        class="w-1/3 px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400"
                                                    >
                                                        Name
                                                    </th>
                                                    <th
                                                        class="w-2/3 px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400"
                                                    >
                                                        Position
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                                <tr v-for="(person, index) in page.organization" :key="index">
                                                    <td class="w-1/3 px-6 py-4 align-top text-sm font-medium text-gray-900 dark:text-white">
                                                        {{ person.name }}
                                                    </td>
                                                    <td class="w-2/3 px-6 py-4 align-top text-sm whitespace-normal text-gray-500 dark:text-gray-400">
                                                        {{ person.position }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <p v-else class="text-sm text-gray-500 italic">No personnel listed.</p>
                                </div>
                            </div>
                        </div>

                        <div
                            class="mt-12 flex justify-between border-t border-gray-200 pt-4 text-xs text-gray-500 dark:border-gray-700 dark:text-gray-400"
                        >
                            <p>Created: {{ new Date(page.created_at).toLocaleString() }}</p>
                            <p>Last Updated: {{ new Date(page.updated_at).toLocaleString() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
