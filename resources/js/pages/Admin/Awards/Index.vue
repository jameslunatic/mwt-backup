<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <div class="flex items-center justify-between pt-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Awards Management</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage all awards and recognitions</p>
                </div>
                <Link
                    :href="route('admin.awards.create')"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg sm:text-sm dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Icon name="plus" class="h-4 w-4" />
                    Add Award
                </Link>
            </div>
        </template>

        <!-- Display Board with Stats -->
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900">
                        <Icon name="award" class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Awards</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ awards.data.length }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-green-100 p-2 dark:bg-green-900">
                        <Icon name="user" class="h-5 w-5 text-green-600 dark:text-green-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Individual</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ individualAwardsCount }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-purple-100 p-2 dark:bg-purple-900">
                        <Icon name="building" class="h-5 w-5 text-purple-600 dark:text-purple-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Organization</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ organizationAwardsCount }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center">
                    <div class="rounded-lg bg-indigo-100 p-2 dark:bg-indigo-900">
                        <Icon name="office-building" class="h-5 w-5 text-indigo-600 dark:text-indigo-400" />
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Department</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ departmentAwardsCount }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="mb-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-1 items-center gap-4">
                    <div class="relative max-w-md flex-1">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <Icon name="search" class="h-5 w-5 text-gray-400" />
                        </div>
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search awards..."
                            class="block w-full rounded-md border border-gray-300 bg-white py-2 pr-3 pl-10 leading-5 text-gray-400 placeholder-gray-500 focus:border-indigo-500 focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm"
                        />
                    </div>

                    <div class="flex items-center gap-2">
                        <select
                            v-model="categoryFilter"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        >
                            <option value="all">All Categories</option>
                            <option value="individual">Individual</option>
                            <option value="organization">Organization</option>
                            <option value="department">Department</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <select
                            v-model="sortBy"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        >
                            <option value="latest">Latest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="title">Title A-Z</option>
                            <option value="date">Date Awarded</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <Link
                            :href="route('admin.awards.create')"
                            class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700"
                        >
                            <Icon name="plus" class="mr-2 h-4 w-4" />
                            New Award
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-hidden bg-white shadow sm:rounded-md">
            <div v-if="awards.data.length === 0" class="py-12 text-center">
                <Icon name="award" class="mx-auto h-12 w-12 text-gray-400" />
                <h3 class="mt-2 text-sm font-medium text-gray-900">No awards</h3>
                <p class="mt-1 text-sm text-gray-500">Get started by creating a new award.</p>
                <div class="mt-6">
                    <Link
                        :href="route('admin.awards.create')"
                        class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700"
                    >
                        <Icon name="plus" class="mr-2 h-4 w-4" />
                        New Award
                    </Link>
                </div>
            </div>

            <ul v-else class="divide-y divide-gray-200">
                <li v-for="award in awards.data" :key="award.id">
                    <div class="px-4 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="h-10 w-10 flex-shrink-0">
                                    <img
                                        v-if="award.image_url"
                                        :src="award.image_url"
                                        :alt="award.title"
                                        class="h-10 w-10 rounded-full object-cover"
                                    />
                                    <div v-else class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-200">
                                        <Icon name="award" class="h-5 w-5 text-gray-400" />
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="truncate text-sm font-medium text-indigo-600">
                                        {{ award.title }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ award.recipient }}
                                    </div>
                                </div>
                            </div>
                            <div class="ml-2 flex flex-shrink-0">
                                <span
                                    class="inline-flex rounded-full px-2 text-xs leading-5 font-semibold"
                                    :class="{
                                        'bg-green-100 text-green-800': award.category === 'individual',
                                        'bg-blue-100 text-blue-800': award.category === 'organization',
                                        'bg-purple-100 text-purple-800': award.category === 'department',
                                    }"
                                >
                                    {{ award.category }}
                                </span>
                            </div>
                        </div>
                        <div class="mt-2 sm:flex sm:justify-between">
                            <div class="sm:flex">
                                <p class="flex items-center text-sm text-gray-500">
                                    <Icon name="calendar" class="mr-1.5 h-4 w-4 flex-shrink-0 text-gray-400" />
                                    {{ formatDate(award.date_awarded) }}
                                </p>
                            </div>
                            <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                <p>Created {{ formatRelativeDate(award.created_at) }}</p>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end space-x-2">
                            <Link :href="route('admin.awards.show', award.id)" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">
                                View
                            </Link>
                            <Link :href="route('admin.awards.edit', award.id)" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">
                                Edit
                            </Link>
                            <button @click="deleteAward(award)" type="button" class="text-sm font-medium text-red-600 hover:text-red-900">
                                Delete
                            </button>
                        </div>
                    </div>
                </li>
            </ul>

            <div v-if="awards.data.length > 0" class="border-t border-gray-200 bg-white px-4 py-3 sm:px-6">
                <Pagination :links="awards.links" />
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import Icon from '@/components/Icon.vue';
import Pagination from '@/components/Pagination.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

interface Award {
    id: number;
    title: string;
    description: string;
    recipient: string;
    date_awarded: string;
    category: string;
    image_url: string;
    created_at: string;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface AwardsData {
    data: Award[];
    links: PaginationLink[];
}

const props = defineProps<{
    awards: AwardsData;
    filters: {
        search: string;
    };
}>();

const breadcrumbs = [
    { title: 'Dashboard', href: route('admin.dashboard') },
    { title: 'Awards', href: route('admin.awards.index') },
];

const search = ref(props.filters.search || '');
const categoryFilter = ref('all');
const sortBy = ref('latest');

// Computed properties for display board stats
const individualAwardsCount = computed(() => props.awards.data.filter((award: Award) => award.category === 'individual').length);

const organizationAwardsCount = computed(() => props.awards.data.filter((award: Award) => award.category === 'organization').length);

const departmentAwardsCount = computed(() => props.awards.data.filter((award: Award) => award.category === 'department').length);

// Filtered and sorted awards
const filteredAwards = computed(() => {
    let filtered = props.awards.data;

    // Apply category filter
    if (categoryFilter.value !== 'all') {
        filtered = filtered.filter((award: Award) => award.category === categoryFilter.value);
    }

    // Apply search filter
    if (search.value) {
        filtered = filtered.filter(
            (award: Award) =>
                award.title.toLowerCase().includes(search.value.toLowerCase()) || award.recipient.toLowerCase().includes(search.value.toLowerCase()),
        );
    }

    // Apply sorting
    filtered.sort((a: Award, b: Award) => {
        switch (sortBy.value) {
            case 'latest':
                return new Date(b.created_at).getTime() - new Date(a.created_at).getTime();
            case 'oldest':
                return new Date(a.created_at).getTime() - new Date(b.created_at).getTime();
            case 'title':
                return a.title.localeCompare(b.title);
            case 'date':
                return new Date(b.date_awarded).getTime() - new Date(a.date_awarded).getTime();
            default:
                return 0;
        }
    });

    return filtered;
});

watch([search, categoryFilter, sortBy], ([searchValue, categoryValue, sortValue]) => {
    const params: any = {};
    if (searchValue) params.search = searchValue;
    if (categoryValue !== 'all') params.category = categoryValue;
    if (sortValue !== 'latest') params.sort = sortValue;

    router.get(route('admin.awards.index'), params, { preserveState: true, preserveScroll: true });
});

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};

const formatRelativeDate = (date: string) => {
    const now = new Date();
    const past = new Date(date);
    const diffInDays = Math.floor((now.getTime() - past.getTime()) / (1000 * 60 * 60 * 24));

    if (diffInDays === 0) return 'today';
    if (diffInDays === 1) return 'yesterday';
    if (diffInDays < 7) return `${diffInDays} days ago`;
    if (diffInDays < 30) return `${Math.floor(diffInDays / 7)} weeks ago`;
    return `${Math.floor(diffInDays / 30)} months ago`;
};

const deleteAward = (award: Award) => {
    if (confirm(`Are you sure you want to delete "${award.title}"?`)) {
        router.delete(route('admin.awards.destroy', award.id));
    }
};
</script>
