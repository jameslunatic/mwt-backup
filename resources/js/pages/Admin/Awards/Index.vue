<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Awards', href: '/admin/awards' },
        ]"
    >
        <div class="mt-5 mb-5 flex items-center justify-between rounded-lg bg-gradient-to-r from-sky-600 to-sky-200 px-6 py-10 shadow-lg">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold text-white">Awards</h1>
                <p class="text-white">Manage all awards and recognitions</p>
            </div>
            <Link
                href="/admin/awards/create"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Plus class="mr-2 -ml-1 h-4 w-4" />
                Add New Award
            </Link>
        </div>

        <!-- Display Board -->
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

        <!-- Filters -->
        <div class="mb-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-1 items-center gap-4">
                    <!-- Search -->
                    <div class="relative max-w-md flex-1">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <Icon name="search" class="h-5 w-5 text-gray-400" />
                        </div>
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Search awards..."
                            class="block w-full rounded-md border border-gray-300 bg-white py-2 pr-3 pl-10 leading-5 text-gray-400 placeholder-gray-500 focus:border-indigo-500 focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                    </div>

                    <!-- Category Filter -->
                    <select
                        v-model="categoryFilter"
                        class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    >
                        <option value="all">All Categories</option>
                        <option value="individual">Individual</option>
                        <option value="organization">Organization</option>
                        <option value="department">Department</option>
                    </select>

                    <!-- Sort Filter -->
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
            </div>
        </div>

        <!-- Awards List -->
        <div class="overflow-hidden bg-white shadow sm:rounded-md dark:bg-gray-950">
            <div v-if="awards.data.length === 0" class="py-12 text-center">
                <Icon name="award" class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" />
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

            <div v-else class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="award in awards.data"
                    :key="award.id"
                    class="group overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="mb-3 flex items-center justify-between">
                        <span
                            class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold"
                            :class="{
                                'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100': award.category === 'individual',
                                'bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100': award.category === 'organization',
                                'bg-purple-100 text-purple-800 dark:bg-purple-800 dark:text-purple-100': award.category === 'department',
                            }"
                        >
                            {{ award.category }}
                        </span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            {{ formatDate(award.date_awarded) }}
                        </span>
                    </div>
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="h-12 w-12 flex-shrink-0 overflow-hidden rounded-2xl bg-gray-100 dark:bg-gray-700">
                                <img v-if="award.image_url" :src="award.image_url" :alt="award.title" class="h-full w-full object-cover" />
                                <div v-else class="flex h-full w-full items-center justify-center text-gray-400 dark:text-gray-500">
                                    <Icon name="award" class="h-5 w-5" />
                                </div>
                            </div>
                            <div class="min-w-0">
                                <h3 class="line-clamp-2 text-lg font-semibold text-gray-900 dark:text-white">{{ award.title }}</h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ award.recipient }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 grid gap-3 text-sm text-gray-500 sm:grid-cols-2 dark:text-gray-400">
                        <p class="flex items-center gap-2">
                            <Icon name="calendar" class="h-4 w-4 text-gray-400 dark:text-gray-500" />
                            {{ formatDate(award.created_at) }}
                        </p>
                        <p class="flex items-center gap-2">
                            <Icon name="clock" class="h-4 w-4 text-gray-400 dark:text-gray-500" />
                            {{ formatRelativeDate(award.updated_at) }}
                        </p>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-2">
                        <Link
                            :href="route('admin.awards.show', award.id)"
                            class="text-sm font-medium text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300"
                        >
                            View
                        </Link>
                        <Link
                            :href="route('admin.awards.edit', award.id)"
                            class="text-sm font-medium text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300"
                        >
                            Edit
                        </Link>
                        <button
                            @click="deleteAward(award)"
                            type="button"
                            class="text-sm font-medium text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                        >
                            Delete
                        </button>
                    </div>
                </div>
            </div>

            <div v-if="awards.data.length > 0" class="mt-4 border-t border-gray-200 bg-white px-4 py-3 sm:px-6 dark:border-gray-700 dark:bg-gray-800">
                <Pagination :links="awards" />
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import Icon from '@/components/Icon.vue';
import Pagination from '@/components/ui/pagination/Pagination.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';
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
    updated_at: string;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface PaginationMeta {
    current_page: number;
    from: number | null;
    last_page: number;
    per_page: number;
    to: number | null;
    total: number;
    first_page_url: string | null;
    last_page_url: string | null;
    next_page_url: string | null;
    prev_page_url: string | null;
    path: string;
    links: PaginationLink[];
}

interface AwardsData extends PaginationMeta {
    data: Award[];
}

const props = defineProps<{
    awards: AwardsData;
    filters: {
        search?: string;
        category?: string;
        sort?: string;
    };
    categories: string[];
}>();

const breadcrumbs = [
    { title: 'Dashboard', href: route('admin.dashboard') },
    { title: 'Awards', href: route('admin.awards.index') },
];

const search = ref(props.filters.search || '');
const categoryFilter = ref(props.filters.category || 'all');
const sortBy = ref(props.filters.sort || 'latest');

// Stats counts
const individualAwardsCount = computed(() => props.awards.data.filter((a) => a.category === 'individual').length);
const organizationAwardsCount = computed(() => props.awards.data.filter((a) => a.category === 'organization').length);
const departmentAwardsCount = computed(() => props.awards.data.filter((a) => a.category === 'department').length);

// Watch filters and send Inertia request
watch([search, categoryFilter, sortBy], ([searchValue, categoryValue, sortValue]) => {
    const params: any = {};
    if (searchValue.trim()) params.search = searchValue.trim();
    if (categoryValue && categoryValue !== 'all') params.category = categoryValue;
    if (sortValue && sortValue !== 'latest') params.sort = sortValue;

    router.get(route('admin.awards.index'), params, { preserveState: true, preserveScroll: true });
});

const formatDate = (date: string) => new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });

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

<style scoped>
.line-clamp-2 {
    display: -webkit-box;

    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;

    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
