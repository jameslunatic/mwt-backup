<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between py-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit Award</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Update award details</p>
                </div>
            </div>
        </template>

        <div class="mx-auto max-w-2xl">
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                    <input
                        id="title"
                        v-model="form.title"
                        type="text"
                        class="mt-1 block w-full rounded-md border-gray-300 px-2 py-1 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                        :class="{ 'border-red-500 dark:border-red-500': form.errors.title }"
                    />
                    <InputError :message="form.errors.title" class="mt-2" />
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                    <textarea
                        id="description"
                        v-model="form.description"
                        rows="4"
                        class="mt-1 block w-full rounded-md border-gray-300 px-2 py-1 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                        :class="{ 'border-red-500 dark:border-red-500': form.errors.description }"
                    ></textarea>
                    <InputError :message="form.errors.description" class="mt-2" />
                </div>

                <!-- Recipient -->
                <div>
                    <label for="recipient" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Recipient</label>
                    <input
                        id="recipient"
                        v-model="form.recipient"
                        type="text"
                        class="mt-1 block w-full rounded-md border-gray-300 px-2 py-1 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                        :class="{ 'border-red-500 dark:border-red-500': form.errors.recipient }"
                    />
                    <InputError :message="form.errors.recipient" class="mt-2" />
                </div>

                <!-- Date Awarded -->
                <div>
                    <label for="date_awarded" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date Awarded</label>
                    <input
                        id="date_awarded"
                        v-model="form.date_awarded"
                        type="date"
                        class="mt-1 block w-full rounded-md border-gray-300 px-2 py-1 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                        :class="{ 'border-red-500 dark:border-red-500': form.errors.date_awarded }"
                    />
                    <InputError :message="form.errors.date_awarded" class="mt-2" />
                </div>

                <!-- Category -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
                    <select
                        id="category"
                        v-model="form.category"
                        class="mt-1 block w-full rounded-md border-gray-300 px-2 py-1 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                        :class="{ 'border-red-500 dark:border-red-500': form.errors.category }"
                    >
                        <option value="">Select a category</option>
                        <option value="individual">Individual</option>
                        <option value="organization">Organization</option>
                        <option value="department">Department</option>
                    </select>
                    <InputError :message="form.errors.category" class="mt-2" />
                </div>

                <!-- Image -->
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Image</label>
                    <input
                        id="image"
                        type="file"
                        @change="handleImageUpload"
                        accept="image/*"
                        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:rounded-full file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-gray-700 dark:file:text-gray-300 dark:hover:file:bg-gray-600"
                    />
                    <InputError :message="form.errors.image" class="mt-2" />
                </div>

                <!-- Image Preview -->
                <div v-if="imagePreview || props.award.image_url" class="mt-4">
                    <img :src="imagePreview || props.award.image_url" alt="Preview" class="h-32 w-32 rounded-lg object-cover dark:border-gray-600" />
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-3">
                    <Link
                        :href="route('admin.awards.index')"
                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none disabled:opacity-50 dark:bg-indigo-500 dark:hover:bg-indigo-600 dark:focus:ring-indigo-400"
                    >
                        {{ form.processing ? 'Updating...' : 'Update Award' }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import axios from 'axios';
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

// Initialize form with all fields
const form = useForm({
    title: props.award.title || '',
    description: props.award.description || '',
    recipient: props.award.recipient || '',
    // Ensure date is in Y-m-d format
    date_awarded: props.award.date_awarded ? props.award.date_awarded.split('T')[0] : '',
    category: props.award.category || '',
    image: null as File | null,
});

// Handle image selection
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
        form.image = null; // clear if no file selected
        imagePreview.value = props.award.image_url ?? null;
    }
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

        // Optional: redirect back to index
        window.location.href = route('admin.awards.index');
    } catch (error: any) {
        if (error.response && error.response.data && error.response.data.errors) {
            // Map backend errors to your form.errors object
            form.errors = error.response.data.errors;
        } else {
            console.error(error);
        }
    }
};
</script>
