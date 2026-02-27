<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import PhotoInput from '@/components/PhotoInput.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Save } from 'lucide-vue-next';

const municipality = usePage().props.municipality as any;

const form = useForm({
    description: municipality?.description || '',
    image: municipality?.image || '',
    motto: municipality?.motto || '',
    municipality_gallery: municipality?.municipality_gallery || [
        { name: '', excerpt: '', category: '', image: '' },
        { name: '', excerpt: '', category: '', image: '' },
        { name: '', excerpt: '', category: '', image: '' },
        { name: '', excerpt: '', category: '', image: '' },
    ],
});

const handleSubmit = () => {
    form.patch(`/admin/about/municipality`, {
        preserveScroll: true,
        onSuccess: () => console.log('Updated successfully'),
        onError: (errors) => console.error(errors),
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
        <PageHeader title="Edit Municipality Information" subtitle="Update municipality details and gallery images">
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

        <form @submit.prevent="handleSubmit" class="mx-auto max-w-4xl space-y-6">
            <!-- Description Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Description</h2>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Municipality Description </label>
                    <textarea
                        id="description"
                        v-model="form.description"
                        rows="6"
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-400"
                    />
                    <span v-if="form.errors.description" class="mt-1 text-sm text-red-600">
                        {{ form.errors.description }}
                    </span>
                </div>
            </div>

            <!-- Motto Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Motto</h2>
                <div>
                    <label for="motto" class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Municipality Motto </label>
                    <textarea
                        id="motto"
                        v-model="form.motto"
                        rows="4"
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-400"
                    />
                    <span v-if="form.errors.motto" class="mt-1 text-sm text-red-600">
                        {{ form.errors.motto }}
                    </span>
                </div>
            </div>

            <!-- Primary Image Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Primary Image</h2>
                <div>
                    <PhotoInput v-model="form.image" label="Municipality Image" accept="image/*" />
                    <span v-if="form.errors.image" class="mt-1 text-sm text-red-600">
                        {{ form.errors.image }}
                    </span>
                </div>
            </div>

            <!-- Gallery Section (4 items max) -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Municipality Gallery (4 items)</h2>
                <div class="space-y-4">
                    <div
                        v-for="(item, index) in form.municipality_gallery"
                        :key="index"
                        class="rounded-lg border border-gray-200 p-4 dark:border-gray-700"
                    >
                        <div class="mb-3 text-sm font-medium text-gray-600 dark:text-gray-400">Item {{ index + 1 }}</div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Name </label>
                                <input
                                    v-model="form.municipality_gallery[index].name"
                                    type="text"
                                    placeholder="e.g., Municipal Hall"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                                <span v-if="form.errors[`municipality_gallery.${index}.name`]" class="mt-1 text-sm text-red-600">
                                    {{ form.errors[`municipality_gallery.${index}.name`] }}
                                </span>
                            </div>

                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Excerpt </label>
                                <textarea
                                    v-model="form.municipality_gallery[index].excerpt"
                                    rows="3"
                                    placeholder="Brief description..."
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                                <span v-if="form.errors[`municipality_gallery.${index}.excerpt`]" class="mt-1 text-sm text-red-600">
                                    {{ form.errors[`municipality_gallery.${index}.excerpt`] }}
                                </span>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Category </label>
                                <input
                                    v-model="form.municipality_gallery[index].category"
                                    type="text"
                                    placeholder="e.g., Government"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                                <span v-if="form.errors[`municipality_gallery.${index}.category`]" class="mt-1 text-sm text-red-600">
                                    {{ form.errors[`municipality_gallery.${index}.category`] }}
                                </span>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image URL </label>
                                <input
                                    v-model="form.municipality_gallery[index].image"
                                    type="text"
                                    placeholder="/images/..."
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                                <span v-if="form.errors[`municipality_gallery.${index}.image`]" class="mt-1 text-sm text-red-600">
                                    {{ form.errors[`municipality_gallery.${index}.image`] }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end gap-2 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <Link
                    href="/admin/sitesettings"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Cancel
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Save class="mr-2 h-4 w-4" />
                    {{ form.processing ? 'Saving...' : 'Save Changes' }}
                </button>
            </div>
        </form>
    </AppLayout>
</template>
