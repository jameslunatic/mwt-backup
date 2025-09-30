```vue
<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { AlertCircle, Undo2, X } from 'lucide-vue-next';
import { ref } from 'vue';

const form = useForm({
    title: '',
    slug: '',
    description: '',
    file: '',
    published_at: '',
    status: 'open',
});

const showCreateModal = ref(false);
const bid = ref<any>(null);

function openCreateModal() {
    bid.value = { title: form.title, slug: form.slug };
    showCreateModal.value = true;
}

function cancelCreate() {
    showCreateModal.value = false;
    bid.value = null;
}

function handleCreate() {
    form.post('/admin/bids', {
        onSuccess: () => {
            showCreateModal.value = false;
            bid.value = null;
        },
    });
}
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Bids', href: '/admin/bids' },
            { title: 'Add Bid', href: '/admin/bids/create' },
        ]"
    >
        <PageHeader title="Add Bid" subtitle="Add a new bid">
            <template #actions>
                <Link
                    href="/admin/bids"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Bids
                </Link>
            </template>
        </PageHeader>

        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <form @submit.prevent="form.post('/admin/bids')" class="mx-auto mt-4 space-y-6 rounded-lg bg-white p-8 shadow-lg dark:bg-gray-800">
                <!-- Title -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Title</label>
                    <input
                        v-model="form.title"
                        type="text"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Enter bid title"
                        required
                    />
                    <p v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</p>
                </div>

                <!-- Slug -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Slug</label>
                    <input
                        v-model="form.slug"
                        type="text"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Unique slug for URL"
                        required
                    />
                    <p v-if="form.errors.slug" class="text-sm text-red-600">{{ form.errors.slug }}</p>
                </div>

                <!-- Description -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Description</label>
                    <textarea
                        v-model="form.description"
                        rows="4"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Enter description"
                    ></textarea>
                    <p v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</p>
                </div>

                <!-- File URL -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">File URL</label>
                    <input
                        v-model="form.file"
                        type="text"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Enter file URL"
                    />
                    <p v-if="form.errors.file" class="text-sm text-red-600">{{ form.errors.file }}</p>
                </div>

                <!-- Published At -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Published At</label>
                    <input
                        v-model="form.published_at"
                        type="datetime-local"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                    />
                    <p v-if="form.errors.published_at" class="text-sm text-red-600">{{ form.errors.published_at }}</p>
                </div>

                <!-- Status -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Status</label>
                    <select
                        v-model="form.status"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                    >
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                        <option value="awarded">Awarded</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <p v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</p>
                </div>

                <!-- Submit -->
                <div class="flex justify-end">
                    <button
                        type="button"
                        :disabled="form.processing"
                        @click="openCreateModal"
                        class="rounded-md bg-blue-600 px-6 py-2 font-medium text-white shadow hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:outline-none disabled:opacity-50"
                    >
                        Create
                    </button>
                </div>
            </form>
        </div>

        <!-- Confirmation Modal -->
        <div v-if="showCreateModal" class="bg-opacity-50 fixed inset-0 z-50 flex items-center justify-center bg-black/30 transition-opacity">
            <div class="animate-fadeIn w-full max-w-md transform rounded-2xl bg-white p-6 shadow-2xl transition-all dark:bg-gray-800">
                <div class="mb-4 flex items-center justify-between border-b border-gray-200 pb-2 dark:border-gray-700">
                    <h3 class="flex items-center text-lg font-semibold text-gray-900 dark:text-white">
                        <AlertCircle class="mr-2 h-5 w-5 text-red-500" />
                        Confirm Create
                    </h3>
                    <button @click="cancelCreate" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <div class="mb-6">
                    <p class="mb-2 text-gray-700 dark:text-gray-300">Are you sure you want to create this bid?</p>
                    <p v-if="bid" class="font-medium text-gray-900 dark:text-white">{{ bid.title }}</p>
                    <p v-if="bid" class="text-sm text-gray-600 dark:text-gray-400">Slug: {{ bid.slug }}</p>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">This action creates a new bid.</p>
                </div>

                <div class="flex justify-end space-x-3">
                    <button
                        @click="cancelCreate"
                        class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        Cancel
                    </button>
                    <button
                        @click="handleCreate"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-800"
                    >
                        Save
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
.animate-fadeIn {
    animation: fadeIn 0.2s ease-out;
}
</style>
```
