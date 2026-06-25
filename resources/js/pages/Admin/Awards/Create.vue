<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Awards', href: '/admin/awards' },
            { title: 'Create Award', href: '/admin/awards/create' },
        ]"
    >
        <PageHeader title="Create Award" subtitle="Add a new award or recognition">
            <template #actions>
                <Link
                    href="/admin/awards"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Awards
                </Link>
            </template>
        </PageHeader>

        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <form @submit.prevent="submit" class="mx-auto mt-4 rounded-lg bg-white p-8 shadow-lg dark:bg-gray-800">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="space-y-4 rounded-lg border border-dashed border-gray-300 p-4 dark:border-gray-600">
                        <div>
                            <label for="image" class="block text-sm font-medium text-gray-700 dark:text-white">Award Image</label>
                            <input
                                id="image"
                                type="file"
                                @change="handleImageUpload"
                                accept="image/*"
                                class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:rounded-full file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-gray-700 dark:file:text-gray-300 dark:hover:file:bg-gray-600"
                            />
                            <InputError :message="form.errors.image" class="mt-2" />
                        </div>

                        <div v-if="imagePreview" class="flex justify-center pt-2">
                            <img
                                :src="imagePreview"
                                alt="Preview"
                                class="h-50 w-50 rounded-lg border border-gray-200 object-cover dark:border-gray-600"
                            />
                        </div>
                        <div
                            v-else
                            class="flex h-40 w-full items-center justify-center rounded-lg bg-gray-50 text-sm text-gray-400 dark:bg-gray-700/50"
                        >
                            No image selected
                        </div>
                    </div>

                    <div class="space-y-5 md:col-span-2">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-white">Title</label>
                            <input
                                id="title"
                                v-model="form.title"
                                type="text"
                                placeholder="Enter award title"
                                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                                :class="{ 'border-red-500 dark:border-red-500': form.errors.title }"
                            />
                            <InputError :message="form.errors.title" class="mt-2" />
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-white">Description</label>
                            <textarea
                                id="description"
                                v-model="form.description"
                                rows="3"
                                placeholder="Enter award description"
                                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                                :class="{ 'border-red-500 dark:border-red-500': form.errors.description }"
                            ></textarea>
                            <InputError :message="form.errors.description" class="mt-2" />
                        </div>

                        <div>
                            <label for="recipient" class="block text-sm font-medium text-gray-700 dark:text-white">Recipient</label>
                            <input
                                id="recipient"
                                v-model="form.recipient"
                                type="text"
                                placeholder="Enter recipient name"
                                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                                :class="{ 'border-red-500 dark:border-red-500': form.errors.recipient }"
                            />
                            <InputError :message="form.errors.recipient" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="date_awarded" class="block text-sm font-medium text-gray-700 dark:text-white">Date Awarded</label>
                                <input
                                    id="date_awarded"
                                    v-model="form.date_awarded"
                                    type="date"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                                    :class="{ 'border-red-500 dark:border-red-500': form.errors.date_awarded }"
                                />
                                <InputError :message="form.errors.date_awarded" class="mt-2" />
                            </div>

                            <div>
                                <label for="category" class="block text-sm font-medium text-gray-700 dark:text-white">Category</label>
                                <select
                                    id="category"
                                    v-model="form.category"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                                    :class="{ 'border-red-500 dark:border-red-500': form.errors.category }"
                                >
                                    <option value="">Select a category</option>
                                    <option value="individual">Individual</option>
                                    <option value="organization">Organization</option>
                                    <option value="department">Department</option>
                                </select>
                                <InputError :message="form.errors.category" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3 border-t border-gray-100 pt-4 dark:border-gray-700">
                    <Link
                        :href="route('admin.awards.index')"
                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        Cancel
                    </Link>
                    <button
                        type="button"
                        :disabled="form.processing"
                        @click="openCreateModal"
                        class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none disabled:opacity-50 dark:bg-indigo-500 dark:hover:bg-indigo-600 dark:focus:ring-indigo-400"
                    >
                        {{ form.processing ? 'Creating...' : 'Create Award' }}
                    </button>
                </div>
            </form>
        </div>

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
                    <p class="mb-2 text-gray-700 dark:text-gray-300">Are you sure you want to create this award?</p>
                    <p v-if="awardPreview" class="font-medium text-gray-900 dark:text-white">
                        {{ awardPreview.title }} — {{ awardPreview.recipient }}
                    </p>
                    <p v-if="awardPreview" class="text-sm text-gray-600 dark:text-gray-400">Category: {{ awardPreview.category || '—' }}</p>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">This action creates a new award record.</p>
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

<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { AlertCircle, Undo2, X } from 'lucide-vue-next';
import { ref } from 'vue';

const imagePreview = ref<string | null>(null);

const form = useForm({
    title: '',
    description: '',
    recipient: '',
    date_awarded: '',
    category: '',
    image: null as File | null,
});

const handleImageUpload = (event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0];
    if (file) {
        form.image = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
};

const showCreateModal = ref(false);
const awardPreview = ref<{ title?: string; recipient?: string; category?: string } | null>(null);

const openCreateModal = () => {
    awardPreview.value = { title: form.title, recipient: form.recipient, category: form.category };
    showCreateModal.value = true;
};

const cancelCreate = () => {
    showCreateModal.value = false;
    awardPreview.value = null;
};

const handleCreate = () => {
    showCreateModal.value = false;
    submit();
};

const submit = () => {
    form.post(route('admin.awards.store'), {
        forceFormData: true,
        onSuccess: () => {
            form.reset();
            imagePreview.value = null;
        },
    });
};
</script>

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
