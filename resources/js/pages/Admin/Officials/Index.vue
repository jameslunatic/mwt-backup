<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { 
    Plus, 
    Search, 
    Filter, 
    Users, 
    Building2, 
    Calendar,
    Edit,
    Eye,
    Trash2,
    User,
    MapPin,
    Phone,
    Mail
} from 'lucide-vue-next';
import { ref } from 'vue';

const officials = usePage().props.officials as any;
const showDeleteModal = ref(false);
const officialToDelete = ref<any>(null);

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'People Management', href: '#' },
];

const confirmDelete = (official: any) => {
    officialToDelete.value = official;
    showDeleteModal.value = true;
};

const deleteOfficial = () => {
    if (officialToDelete.value) {
        router.delete(`/admin/officials/${officialToDelete.value.id}`, {
            onSuccess: () => {
                showDeleteModal.value = false;
                officialToDelete.value = null;
            },
            onError: () => {
                showDeleteModal.value = false;
                officialToDelete.value = null;
            },
        });
    }
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    officialToDelete.value = null;
};




// Group officials by department for better organization
const officialsByDepartment = officials.data.reduce((acc: any, official: any) => {
    const deptName = official.department?.name || 'No Department';
    if (!acc[deptName]) {
        acc[deptName] = [];
    }
    acc[deptName].push(official);
    return acc;
}, {});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <div class="flex items-center justify-between py-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">People Management</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage municipal officials and staff</p>
                </div>
                <Link
                    href="/admin/officials/create"
                    class="inline-flex items-center gap-2 rounded-lg sm:text-sm bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Plus class="h-4 w-4" />
                    Add Person
                </Link>
            </div>
        </template>

        <!-- Stats Overview -->
        <div class="mb-6 grid gap-4 md:grid-cols-4">
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900">
                        <Users class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Officials</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ officials.data.length }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-green-100 p-2 dark:bg-green-900">
                        <Building2 class="h-5 w-5 text-green-600 dark:text-green-400" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Departments</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ Object.keys(officialsByDepartment).length }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-yellow-100 p-2 dark:bg-yellow-900">
                        <Calendar class="h-5 w-5 text-yellow-600 dark:text-yellow-400" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Active Terms</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ officials.data.filter((o: any) => o.status === 'active').length }}</p>
                    </div>
                </div>
            </div>
            
            <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center gap-3">
                    <div class="rounded-lg bg-purple-100 p-2 dark:bg-purple-900">
                        <User class="h-5 w-5 text-purple-600 dark:text-purple-400" />
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Leadership</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ officials.data.filter((o: any) => o.position?.toLowerCase().includes('mayor') || o.position?.toLowerCase().includes('vice mayor')).length }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter Bar -->
        <div class="mb-6 flex flex-col gap-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                <div class="relative flex-1 md:max-w-sm">
                    <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                    <input
                        type="text"
                        placeholder="Search officials..."
                        class="w-full rounded-lg border border-gray-300 bg-white pl-10 pr-4 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                    />
                </div>
                <button class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-all hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600">
                    <Filter class="h-4 w-4" />
                    Filter
                </button>
            </div>
        </div>

        <!-- Officials by Department -->
        <div class="space-y-6">
            <div
                v-for="(departmentOfficials, departmentName) in officialsByDepartment"
                :key="departmentName"
                class="rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
            >
                <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ departmentName }}</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ departmentOfficials.length }} official{{ departmentOfficials.length !== 1 ? 's' : '' }}</p>
                </div>
                
                <div class="grid gap-4 p-6 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="official in departmentOfficials"
                        :key="official.id"
                        class="group relative rounded-lg border border-gray-200 bg-white p-4 transition-all hover:border-blue-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-700 dark:hover:border-blue-600"
                    >
                        <!-- Official Photo -->
                        <div class="mb-4 flex items-center gap-4">
                            <div class="h-16 w-16 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-600">
                                <img
                                    v-if="official.photo"
                                    :src="official.photo"
                                    :alt="official.name"
                                    class="h-full w-full object-cover"
                                />
                                <div v-else class="flex h-full w-full items-center justify-center">
                                    <User class="h-8 w-8 text-gray-400" />
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 dark:text-white">{{ official.name }}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ official.position }}</p>
                                <div class="mt-1 flex items-center gap-2">
                                    <span
                                        :class="[
                                            'inline-flex items-center rounded-full px-2 py-1 text-xs font-medium',
                                            official.status === 'active' 
                                                ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                                                : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'
                                        ]"
                                    >
                                        {{ official.status === 'active' ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Term Information -->
                        <div v-if="official.term_start || official.term_end" class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                            <div class="flex items-center gap-1">
                                <Calendar class="h-4 w-4" />
                                <span>
                                    {{ official.term_start ? new Date(official.term_start).getFullYear() : '' }}
                                    {{ official.term_end ? `- ${new Date(official.term_end).getFullYear()}` : '' }}
                                </span>
                            </div>
                        </div>

                        <!-- Bio Preview -->
                        <div v-if="official.bio" class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                            <p class="line-clamp-2">{{ official.bio }}</p>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2">
                            <Link
                                :href="`/admin/officials/${official.id}`"
                                class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-blue-600 transition-colors hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-900/20"
                            >
                                <Eye class="h-3 w-3" />
                                View
                            </Link>
                            <Link
                                :href="`/admin/officials/${official.id}/edit`"
                                class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-gray-600 transition-colors hover:bg-gray-50 dark:text-gray-400 dark:hover:bg-gray-600"
                            >
                                <Edit class="h-3 w-3" />
                                Edit
                            </Link>
                            <button
                                @click="confirmDelete(official)"
                                class="inline-flex items-center gap-1 rounded px-2 py-1 text-xs text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20"
                            >
                                <Trash2 class="h-3 w-3" />
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div v-if="officials.links" class="mt-6 flex justify-center">
            <nav class="flex items-center gap-1">
                <Link
                    v-for="link in officials.links"
                    :key="link.url"
                    :href="link.url || '#'"
                    :class="[
                        'inline-flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors',
                        link.active
                            ? 'bg-blue-600 text-white'
                            : 'text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700'
                    ]"
                    v-html="link.label"
                />
            </nav>
        </div>

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">
                        <Trash2 class="h-5 w-5 text-red-600 dark:text-red-400" />
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Delete Official</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Are you sure you want to delete "{{ officialToDelete?.name }}"? This action cannot be undone.
                        </p>
                    </div>
                </div>
                <div class="mt-6 flex gap-3">
                    <button
                        @click="cancelDelete"
                        class="flex-1 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        Cancel
                    </button>
                    <button
                        @click="deleteOfficial"
                        class="flex-1 rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700"
                    >
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
