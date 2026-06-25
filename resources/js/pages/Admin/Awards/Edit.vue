<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Awards', href: '/admin/awards' },
            { title: 'Edit Award', href: route('admin.awards.edit', props.award.id) },
        ]"
    >
        <PageHeader title="Edit Award" subtitle="Update award details">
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
            <form @submit.prevent class="mx-auto mt-4 rounded-lg bg-white p-8 shadow-lg dark:bg-gray-800">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="space-y-4 rounded-lg border border-dashed border-gray-300 p-4 dark:border-gray-600">
                        <div>
                            <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Award Image</label>
                            <input
                                id="image"
                                type="file"
                                @change="handleImageUpload"
                                accept="image/*"
                                class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:rounded-full file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-gray-700 dark:file:text-gray-300 dark:hover:file:bg-gray-600"
                            />
                            <InputError :message="form.errors.image" class="mt-2" />
                        </div>

                        <div v-if="imagePreview || props.award.image_url" class="flex justify-center pt-2">
                            <img
                                :src="imagePreview || props.award.image_url"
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
                            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                            <input
                                id="title"
                                v-model="form.title"
                                type="text"
                                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                                :class="{ 'border-red-500 dark:border-red-500': form.errors.title }"
                            />
                            <InputError :message="form.errors.title" class="mt-2" />
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                            <textarea
                                id="description"
                                v-model="form.description"
                                rows="3"
                                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                                :class="{ 'border-red-500 dark:border-red-500': form.errors.description }"
                            ></textarea>
                            <InputError :message="form.errors.description" class="mt-2" />
                        </div>

                        <div>
                            <label for="recipient" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Recipient</label>
                            <input
                                id="recipient"
                                v-model="form.recipient"
                                type="text"
                                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                                :class="{ 'border-red-500 dark:border-red-500': form.errors.recipient }"
                            />
                            <InputError :message="form.errors.recipient" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="date_awarded" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date Awarded</label>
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
                                <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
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
                        @click="openEditModal"
                        class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none disabled:opacity-50 dark:bg-indigo-500 dark:hover:bg-indigo-600 dark:focus:ring-indigo-400"
                    >
                        {{ form.processing ? 'Updating...' : 'Update Award' }}
                    </button>
                </div>
            </form>
        </div>

        <div v-if="showEditModal" class="bg-opacity-50 fixed inset-0 z-50 flex items-center justify-center bg-black/30 transition-opacity">
            <div class="animate-fadeIn w-full max-w-md transform rounded-2xl bg-white p-6 shadow-2xl transition-all dark:bg-gray-800">
                <div class="mb-4 flex items-center justify-between border-b border-gray-200 pb-2 dark:border-gray-700">
                    <h3 class="flex items-center text-lg font-semibold text-gray-900 dark:text-white">
                        <AlertCircle class="mr-2 h-5 w-5 text-red-500" />
                        Confirm Update
                    </h3>
                    <button @click="cancelEdit" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <div class="mb-6">
                    <p class="mb-2 text-gray-700 dark:text-gray-300">Are you sure you want to update this award?</p>
                    <p v-if="awardPreview" class="font-medium text-gray-900 dark:text-white">
                        {{ awardPreview.title }} — {{ awardPreview.recipient }}
                    </p>
                    <p v-if="awardPreview" class="text-sm text-gray-600 dark:text-gray-400">Category: {{ awardPreview.category || '—' }}</p>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">This action updates the award record.</p>
                </div>

                <div class="flex justify-end space-x-3">
                    <button
                        @click="cancelEdit"
                        class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        Cancel
                    </button>
                    <button
                        @click="handleEdit"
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
import axios from 'axios';
import { AlertCircle, Undo2, X } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    award: {
        id: number;
        title: string;
        description: string;
        recipient: string;
        date_awarded: string;
        category: string;
        image_url?: string;
    };
}>();

const imagePreview = ref<string | null>(props.award.image_url ?? null);

const form = useForm({
    title: props.award.title || '',
    description: props.award.description || '',
    recipient: props.award.recipient || '',
    date_awarded: props.award.date_awarded ? props.award.date_awarded.split('T')[0] : '',
    category: props.award.category || '',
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
    } else {
        form.image = null;
        imagePreview.value = props.award.image_url ?? null;
    }
};

const showEditModal = ref(false);
const awardPreview = ref<{ title?: string; recipient?: string; category?: string } | null>(null);

const openEditModal = () => {
    awardPreview.value = { title: form.title, recipient: form.recipient, category: form.category };
    showEditModal.value = true;
};

const cancelEdit = () => {
    showEditModal.value = false;
    awardPreview.value = null;
};

const handleEdit = async () => {
    showEditModal.value = false;
    await submit();
};

const submit = async () => {
    try {
        const formData = new FormData();
        formData.append('title', form.title);
        formData.append('description', form.description);
        formData.append('recipient', form.recipient);
        formData.append('date_awarded', form.date_awarded);
        formData.append('category', form.category);

        if (form.image) {
            formData.append('image', form.image);
        }

        formData.append('_method', 'PUT');

        await axios.post(route('admin.awards.update', props.award.id), formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });

        window.location.href = route('admin.awards.index');
    } catch (error: any) {
        if (error.response && error.response.data && error.response.data.errors) {
            form.errors = error.response.data.errors;
        } else {
            console.error(error);
        }
    }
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
