<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Plus, Save, Trash2 } from 'lucide-vue-next';

const origin = usePage().props.origin as any;

const form = useForm({
    primary_image: origin?.primary_image || { title: '', excerpt: '', image: '' },
    origins: origin?.origins || [],
    historical_foundation: origin?.historical_foundation || [],
    patron_saint: origin?.patron_saint || { description: '', image: '', image_excerpt: '' },
    religious_info: origin?.religious_info || {
        religious_observances: [],
        spiritual_significance: '',
    },
    traditions_customs: origin?.traditions_customs || { description: '', image: '', image_excerpt: '' },
    modern_celebrations: origin?.modern_celebrations || { description: '', community_involvement: '' },
    fiesta_gallery: origin?.fiesta_gallery || [
        { title: '', image: '', image_excerpt: '', category: '' },
        { title: '', image: '', image_excerpt: '', category: '' },
        { title: '', image: '', image_excerpt: '', category: '' },
        { title: '', image: '', image_excerpt: '', category: '' },
    ],
});

const addReligiousObservance = () => {
    if (form.religious_info.religious_observances.length < 6) {
        form.religious_info.religious_observances.push('');
    }
};

const removeReligiousObservance = (index: number) => {
    form.religious_info.religious_observances.splice(index, 1);
};

const handleSubmit = () => {
    form.patch(`/admin/about/origin`, {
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
            { title: 'Edit Origin & Fiesta Information', href: route('admin.about.origin.edit') },
        ]"
    >
        <PageHeader title="Edit Origin & Fiesta Information" subtitle="Update fiesta origins, traditions, and gallery">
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
            <!-- Primary Image Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Primary Image</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Title </label>
                        <input
                            v-model="form.primary_image.title"
                            type="text"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Excerpt </label>
                        <textarea
                            v-model="form.primary_image.excerpt"
                            rows="2"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image URL </label>
                        <input
                            v-model="form.primary_image.image"
                            type="text"
                            placeholder="/images/..."
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                </div>
            </div>

            <!-- Patron Saint Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Patron Saint</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Description </label>
                        <textarea
                            v-model="form.patron_saint.description"
                            rows="4"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image URL </label>
                        <input
                            v-model="form.patron_saint.image"
                            type="text"
                            placeholder="/images/..."
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image Excerpt </label>
                        <input
                            v-model="form.patron_saint.image_excerpt"
                            type="text"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                </div>
            </div>

            <!-- Religious Info Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Religious Information</h2>
                <div class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Religious Observances (up to 6) </label>
                            <button
                                v-if="form.religious_info.religious_observances.length < 6"
                                type="button"
                                @click="addReligiousObservance"
                                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-2 py-1 text-xs font-medium text-white shadow-sm hover:bg-blue-700"
                            >
                                <Plus class="h-3 w-3" />
                                Add
                            </button>
                        </div>
                        <div class="mt-2 space-y-2">
                            <div v-for="(observance, index) in form.religious_info.religious_observances" :key="index" class="flex gap-2">
                                <input
                                    v-model="form.religious_info.religious_observances[index]"
                                    type="text"
                                    placeholder="e.g., Nine-day novena"
                                    class="block flex-1 rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                                <button
                                    type="button"
                                    @click="removeReligiousObservance(index)"
                                    class="inline-flex items-center rounded-md border border-red-300 bg-red-50 p-2 text-red-600 hover:bg-red-100 dark:border-red-700 dark:bg-red-900/20 dark:text-red-400"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Spiritual Significance </label>
                        <textarea
                            v-model="form.religious_info.spiritual_significance"
                            rows="3"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                </div>
            </div>

            <!-- Traditions & Customs Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Traditions & Customs</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Description </label>
                        <textarea
                            v-model="form.traditions_customs.description"
                            rows="4"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image URL </label>
                        <input
                            v-model="form.traditions_customs.image"
                            type="text"
                            placeholder="/images/..."
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image Excerpt </label>
                        <input
                            v-model="form.traditions_customs.image_excerpt"
                            type="text"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                </div>
            </div>

            <!-- Modern Celebrations Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Modern Celebrations</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Description </label>
                        <textarea
                            v-model="form.modern_celebrations.description"
                            rows="3"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Community Involvement </label>
                        <textarea
                            v-model="form.modern_celebrations.community_involvement"
                            rows="3"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                </div>
            </div>

            <!-- Fiesta Gallery Section (4 items max) -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Fiesta Gallery (4 items)</h2>
                <div class="space-y-4">
                    <div v-for="(item, index) in form.fiesta_gallery" :key="index" class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <div class="mb-3 text-sm font-medium text-gray-600 dark:text-gray-400">Item {{ index + 1 }}</div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Title </label>
                                <input
                                    v-model="form.fiesta_gallery[index].title"
                                    type="text"
                                    placeholder="e.g., Traditional Dance Performance"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                            </div>

                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image URL </label>
                                <input
                                    v-model="form.fiesta_gallery[index].image"
                                    type="text"
                                    placeholder="/images/..."
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                            </div>

                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image Excerpt </label>
                                <input
                                    v-model="form.fiesta_gallery[index].image_excerpt"
                                    type="text"
                                    placeholder="Brief description..."
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                            </div>

                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Category </label>
                                <input
                                    v-model="form.fiesta_gallery[index].category"
                                    type="text"
                                    placeholder="e.g., Cultural"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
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
