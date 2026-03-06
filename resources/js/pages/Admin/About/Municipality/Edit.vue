<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Save, Trash2 } from 'lucide-vue-next';

const municipality = usePage().props.municipality as any;

const form = useForm({
    description: municipality?.description || '',
    image: null as File | null,
    image_preview: municipality?.image || '',
    motto: municipality?.motto || '',
    municipality_gallery: (municipality?.municipality_gallery || [{}, {}, {}, {}]).map((item: any) => ({
        name: item.name || '',
        excerpt: item.excerpt || '',
        category: item.category || '',
        image_file: null as File | null,
        image_preview: item.image || '',
        image: item.image || '',
    })),
});

const handleImageChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const files = target.files;
    if (files && files[0]) {
        form.image = files[0];
        form.image_preview = URL.createObjectURL(files[0]);
    }
};

const clearImage = () => {
    form.image = null;
    form.image_preview = municipality?.image || '';
};

const handleGalleryImageChange = (event: Event, index: number) => {
    const target = event.target as HTMLInputElement;
    const files = target.files;
    if (files && files[0]) {
        form.municipality_gallery[index].image_file = files[0];
        form.municipality_gallery[index].image_preview = URL.createObjectURL(files[0]);
    }
};

const clearGalleryImage = (index: number) => {
    form.municipality_gallery[index].image_file = null;
    form.municipality_gallery[index].image_preview = '';
    form.municipality_gallery[index].image = '';
};

const submitForm = () => {
    const formData = new FormData();

    formData.append('description', form.description);
    formData.append('motto', form.motto);
    formData.append('_method', 'patch');

    if (form.image) {
        formData.append('image', form.image);
    }

    form.municipality_gallery.forEach((item: any, i: number) => {
        formData.append(`municipality_gallery[${i}][name]`, item.name);
        formData.append(`municipality_gallery[${i}][excerpt]`, item.excerpt);
        formData.append(`municipality_gallery[${i}][category]`, item.category);

        // Check if a new file is uploaded
        if (item.image_file) {
            // New file upload
            formData.append(`municipality_gallery[${i}][image]`, item.image_file);
        } else if (item.image) {
            // Append the existing image path string
            formData.append(`municipality_gallery[${i}][image]`, item.image);
        }
    });

    form.transform(() => formData).post(`/admin/about/municipality`, {
        forceFormData: true,
        onSuccess: () => console.log('Municipality updated successfully'),
    });
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: route('admin.dashboard') },
            { title: 'Site Settings', href: route('admin.sitesettings.index') },
            { title: 'Edit Municipality Information', href: route('admin.about.municipality.edit') },
        ]"
    >
        <PageHeader title="Edit 'The Municipality (About Us)' Page" subtitle="Update municipality details and gallery images">
            <template #actions>
                <Link
                    href="/admin/sitesettings"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    <ArrowLeft class="mr-2 h-4 w-4" />
                    Back
                </Link>
            </template>
        </PageHeader>

        <div class="py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <form @submit.prevent="submitForm">
                            <h1 class="mt-2 mb-4 text-2xl font-bold text-gray-900 dark:text-white">Contents</h1>
                            <div class="grid gap-6 sm:grid-cols-1 md:grid-cols-2">
                                <div class="space-y-6">
                                    <!-- Description Section -->
                                    <div>
                                        <label for="description" class="block text-sm font-semibold text-gray-900 dark:text-white">
                                            Description
                                        </label>
                                        <textarea
                                            id="description"
                                            v-model="form.description"
                                            rows="12"
                                            class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-400"
                                        />
                                        <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">
                                            {{ form.errors.description }}
                                        </p>
                                    </div>

                                    <!-- Motto Section -->
                                    <div>
                                        <label for="motto" class="block text-sm font-semibold text-gray-900 dark:text-white"> Motto </label>
                                        <textarea
                                            id="motto"
                                            v-model="form.motto"
                                            rows="4"
                                            class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-400"
                                        />
                                        <p v-if="form.errors.motto" class="mt-1 text-sm text-red-600">
                                            {{ form.errors.motto }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Primary Image Section -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-900 dark:text-white"> Primary Image </label>
                                    <div class="mt-2 space-y-4">
                                        <!-- Image Preview -->
                                        <div v-if="form.image_preview" class="relative">
                                            <img :src="form.image_preview" alt="Preview" class="h-97 w-full rounded-lg object-cover" />
                                            <button
                                                v-if="form.image"
                                                type="button"
                                                @click="clearImage"
                                                class="absolute top-2 right-2 rounded-lg bg-red-600 p-2 text-white hover:bg-red-700"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button>
                                        </div>

                                        <!-- File Input -->
                                        <input
                                            type="file"
                                            accept="image/*"
                                            @change="handleImageChange"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Supported formats: JPEG, PNG, GIF, WebP (Max 2MB)</p>
                                        <p v-if="form.errors.image" class="text-sm text-red-600">
                                            {{ form.errors.image }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Gallery Section (4 items max) -->
                            <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                                <h3 class="block text-sm font-semibold text-gray-900 dark:text-white">Municipality Gallery (4 items)</h3>
                                <div class="mt-4 grid items-stretch gap-2 sm:grid-cols-4">
                                    <div
                                        v-for="(item, index) in form.municipality_gallery"
                                        :key="index"
                                        class="rounded-lg border border-gray-300 p-4 dark:border-gray-600"
                                    >
                                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400"> Item {{ index + 1 }} </span>

                                        <div class="mt-3 space-y-4">
                                            <input
                                                v-model="item.name"
                                                type="text"
                                                placeholder="Name"
                                                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                            <textarea
                                                v-model="item.excerpt"
                                                rows="2"
                                                placeholder="Excerpt"
                                                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                            <input
                                                v-model="item.category"
                                                type="text"
                                                placeholder="Category"
                                                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />

                                            <div v-if="item.image_preview" class="relative">
                                                <img :src="item.image_preview" alt="Preview" class="h-57 w-full rounded-lg object-cover" />
                                                <button
                                                    type="button"
                                                    @click="clearGalleryImage(index)"
                                                    class="absolute top-2 right-2 rounded-lg bg-red-600 p-1 text-white hover:bg-red-700"
                                                >
                                                    <Trash2 class="h-4 w-4" />
                                                </button>
                                            </div>

                                            <input
                                                type="file"
                                                accept="image/*"
                                                @change="handleGalleryImageChange($event, index)"
                                                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="flex justify-end gap-3 border-t border-gray-200 pt-6 dark:border-gray-700">
                                <Link
                                    href="/admin/sitesettings"
                                    class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                                >
                                    Cancel
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                                >
                                    <Save class="mr-2 h-4 w-4" />
                                    {{ form.processing ? 'Saving...' : 'Save Changes' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
