<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Plus, Save, Trash2 } from 'lucide-vue-next';

const origin = usePage().props.origin as any;

const form = useForm({
    primary_image: {
        title: origin?.primary_image?.title || '',
        excerpt: origin?.primary_image?.excerpt || '',
        image: null as File | null,
        image_preview: origin?.primary_image?.image || '',
    },
    origins: {
        time_period_name: origin?.origins?.time_period_name || '',
        year_span: origin?.origins?.year_span || '',
        image: null as File | null,
        image_preview: origin?.origins?.image || '',
        image_excerpt: origin?.origins?.image_excerpt || '',
        description: origin?.origins?.description || '',
    },
    historical_foundation: {
        year: origin?.historical_foundation?.year || '',
        description: origin?.historical_foundation?.description || '',
    },
    patron_saint: {
        description: origin?.patron_saint?.description || '',
        image: null as File | null,
        image_preview: origin?.patron_saint?.image || '',
        image_excerpt: origin?.patron_saint?.image_excerpt || '',
    },
    traditions_customs: {
        description: origin?.traditions_customs?.description || '',
        image: null as File | null,
        image_preview: origin?.traditions_customs?.image || '',
        image_excerpt: origin?.traditions_customs?.image_excerpt || '',
    },
    religious_info: origin?.religious_info || {
        religious_observances: [],
        spiritual_significance: '',
    },
    modern_celebrations: {
        description: origin?.modern_celebrations?.description || '',
        community_involvement: origin?.modern_celebrations?.community_involvement || '',
    },
    fiesta_gallery: (origin?.fiesta_gallery || []).map((item: any) => ({
        ...item,
        image_file: null as File | null,
        image_preview: item.image || '',
    })),
});

const handleImageChange = (event: Event, path: string) => {
    const target = event.target as HTMLInputElement;
    const files = target.files;
    if (files && files[0]) {
        const pathParts = path.split('.');
        if (pathParts[0] === 'fiesta_gallery') {
            const index = parseInt(pathParts[1]);
            form.fiesta_gallery[index].image_file = files[0];
            form.fiesta_gallery[index].image_preview = URL.createObjectURL(files[0]);
        } else if (pathParts.length === 2) {
            const field = form[pathParts[0] as keyof typeof form] as any;
            field.image = files[0];
            field.image_preview = URL.createObjectURL(files[0]);
        }
    }
};

const clearImage = (path: string) => {
    const pathParts = path.split('.');
    if (pathParts[0] === 'fiesta_gallery') {
        const index = parseInt(pathParts[1]);
        form.fiesta_gallery[index].image_file = null;
        form.fiesta_gallery[index].image_preview = '';
    } else if (pathParts.length === 2) {
        const field = form[pathParts[0] as keyof typeof form] as any;
        field.image = null;
        field.image_preview = '';
    }
};

const addReligiousObservance = () => {
    if (form.religious_info.religious_observances.length < 6) {
        form.religious_info.religious_observances.push('');
    }
};

const removeReligiousObservance = (index: number) => {
    form.religious_info.religious_observances.splice(index, 1);
};

const submitForm = () => {
    // Reconstruct the form data to include files
    const formData = new FormData();

    // Add all form fields
    formData.append('primary_image[title]', form.primary_image.title);
    formData.append('primary_image[excerpt]', form.primary_image.excerpt);
    if (form.primary_image.image) {
        formData.append('primary_image[image]', form.primary_image.image);
    }

    formData.append('origins[time_period_name]', form.origins.time_period_name);
    formData.append('origins[year_span]', form.origins.year_span);
    formData.append('origins[image_excerpt]', form.origins.image_excerpt);
    formData.append('origins[description]', form.origins.description);
    if (form.origins.image) {
        formData.append('origins[image]', form.origins.image);
    }

    formData.append('patron_saint[description]', form.patron_saint.description);
    formData.append('patron_saint[image_excerpt]', form.patron_saint.image_excerpt);
    if (form.patron_saint.image) {
        formData.append('patron_saint[image]', form.patron_saint.image);
    }

    formData.append('traditions_customs[description]', form.traditions_customs.description);
    formData.append('traditions_customs[image_excerpt]', form.traditions_customs.image_excerpt);
    if (form.traditions_customs.image) {
        formData.append('traditions_customs[image]', form.traditions_customs.image);
    }

    formData.append('religious_info[spiritual_significance]', form.religious_info.spiritual_significance);
    form.religious_info.religious_observances.forEach((obs: string, i: number) => {
        formData.append(`religious_info[religious_observances][${i}]`, obs);
    });

    formData.append('modern_celebrations[description]', form.modern_celebrations.description);
    formData.append('modern_celebrations[community_involvement]', form.modern_celebrations.community_involvement);

    form.fiesta_gallery.forEach((item: any, i: number) => {
        formData.append(`fiesta_gallery[${i}][title]`, item.title);
        formData.append(`fiesta_gallery[${i}][image_excerpt]`, item.image_excerpt);
        formData.append(`fiesta_gallery[${i}][category]`, item.category);
        if (item.image_file) {
            formData.append(`fiesta_gallery[${i}][image]`, item.image_file);
        } else if (item.image) {
            formData.append(`fiesta_gallery[${i}][image]`, item.image);
        }
    });

    formData.append('_method', 'patch');

    form.transform(() => formData).post('/admin/about/origin', {
        forceFormData: true,
        onError: (errors) => console.error('Form Errors:', errors),
        onSuccess: () => console.log('Origin updated successfully'),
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
        <PageHeader title="Edit 'Origin of Fiesta' Page" subtitle="Update fiesta origins, traditions, and gallery">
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
                        <form @submit.prevent="submitForm" class="space-y-6">
                            <!-- Primary Image Section -->
                            <div>
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Primary Image Details</label>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="mt-4 space-y-4">
                                        <div>
                                            <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white"
                                                >Displayed Image Title</label
                                            >
                                            <input
                                                v-model="form.primary_image.title"
                                                type="text"
                                                placeholder="Title"
                                                class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white"
                                                >Image Excerpt (appears below title)</label
                                            >
                                            <input
                                                v-model="form.primary_image.excerpt"
                                                type="text"
                                                placeholder="Excerpt"
                                                class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                        </div>
                                        <div>
                                            <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image File</label>
                                            <input
                                                type="file"
                                                accept="image/*"
                                                @change="handleImageChange($event, 'primary_image.image')"
                                                class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                Supported formats: JPEG, PNG, GIF, WebP (Max 2MB)
                                            </p>
                                        </div>
                                    </div>
                                    <div class="mt-4 space-y-4">
                                        <div v-if="form.primary_image.image_preview" class="relative">
                                            <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image Preview</label>
                                            <img :src="form.primary_image.image_preview" alt="Preview" class="h-56 w-full rounded-lg object-cover" />
                                            <!-- <button
                                                v-if="form.primary_image.image"
                                                type="button"
                                                @click="clearImage('primary_image')"
                                                class="absolute top-9 right-2 rounded-lg bg-red-600 p-2 text-white hover:bg-red-700"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button> -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Origin Section -->
                            <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Origins</label>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <div class="mt-4">
                                            <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Time Period Name</label>
                                            <input
                                                v-model="form.origins.time_period_name"
                                                type="text"
                                                placeholder="Time Period Name"
                                                class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                            <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white"
                                                >Time Period Year Span</label
                                            >
                                            <input
                                                v-model="form.origins.year_span"
                                                type="text"
                                                placeholder="Year Span (e.g., 1600s-1800s)"
                                                class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />

                                            <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image File</label>
                                            <textarea
                                                v-model="form.origins.description"
                                                rows="8"
                                                placeholder="Description"
                                                class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image File</label>
                                        <div v-if="form.origins.image_preview" class="relative">
                                            <img :src="form.origins.image_preview" alt="Preview" class="h-53 w-full rounded-lg object-cover" />
                                            <!-- <button
                                                v-if="form.origins.image"
                                                type="button"
                                                @click="clearImage('origins.image')"
                                                class="absolute top-2 right-2 rounded-lg bg-red-600 p-2 text-white hover:bg-red-700"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button> -->
                                        </div>
                                        <input
                                            type="file"
                                            accept="image/*"
                                            @change="handleImageChange($event, 'origins.image')"
                                            class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image Description</label>
                                        <input
                                            v-model="form.origins.image_excerpt"
                                            type="text"
                                            placeholder="Image Excerpt"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Patron Saint Section -->
                            <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Patron Saint</label>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="mt-4">
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Section Description</label>
                                        <textarea
                                            v-model="form.patron_saint.description"
                                            rows="15"
                                            placeholder="Description"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>
                                    <div class="mt-4">
                                        <div v-if="form.patron_saint.image_preview" class="relative">
                                            <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image File</label>
                                            <img :src="form.patron_saint.image_preview" alt="Preview" class="h-48 w-full rounded-lg object-cover" />
                                            <button
                                                v-if="form.patron_saint.image"
                                                type="button"
                                                @click="clearImage('patron_saint.image')"
                                                class="absolute top-2 right-2 rounded-lg bg-red-600 p-2 text-white hover:bg-red-700"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button>
                                        </div>
                                        <input
                                            type="file"
                                            accept="image/*"
                                            @change="handleImageChange($event, 'patron_saint.image')"
                                            class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image Excerpt</label>
                                        <input
                                            v-model="form.patron_saint.image_excerpt"
                                            type="text"
                                            placeholder="Image Excerpt"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Religious Info Section -->
                            <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Religious Information</label>
                                <div class="mt-4 grid gap-6 space-y-4 sm:grid-cols-2">
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <label class="block text-sm font-semibold text-gray-900 dark:text-white"
                                                >Religious Observances (up to 6)</label
                                            >
                                            <button
                                                v-if="form.religious_info.religious_observances.length < 6"
                                                type="button"
                                                @click="addReligiousObservance"
                                                class="inline-flex items-center rounded-md bg-blue-600 px-2 py-1 text-xs font-medium text-white hover:bg-blue-700"
                                            >
                                                <Plus class="h-3 w-3" />
                                                Add
                                            </button>
                                        </div>
                                        <div class="mt-2 space-y-2">
                                            <div
                                                v-for="(observance, index) in form.religious_info.religious_observances"
                                                :key="index"
                                                class="flex gap-2"
                                            >
                                                <input
                                                    v-model="form.religious_info.religious_observances[index]"
                                                    type="text"
                                                    placeholder="e.g., Nine-day novena"
                                                    class="block flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                                />
                                                <button
                                                    type="button"
                                                    @click="removeReligiousObservance(index)"
                                                    class="inline-flex items-center rounded-lg bg-red-50 p-2 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400"
                                                >
                                                    <Trash2 class="h-4 w-4" />
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image Excerpt</label>
                                        <textarea
                                            v-model="form.religious_info.spiritual_significance"
                                            rows="8"
                                            placeholder="Spiritual Significance"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Traditions & Customs Section -->
                            <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Traditions & Customs</label>
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div class="mt-4">
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Section Description</label>
                                        <textarea
                                            v-model="form.traditions_customs.description"
                                            rows="15"
                                            placeholder="Description"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>
                                    <div class="mt-4">
                                        <div v-if="form.traditions_customs.image_preview" class="relative">
                                            <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image File</label>
                                            <img
                                                :src="form.traditions_customs.image_preview"
                                                alt="Preview"
                                                class="h-48 w-full rounded-lg object-cover"
                                            />
                                            <button
                                                v-if="form.traditions_customs.image"
                                                type="button"
                                                @click="clearImage('traditions_customs.image')"
                                                class="absolute top-2 right-2 rounded-lg bg-red-600 p-2 text-white hover:bg-red-700"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button>
                                        </div>
                                        <input
                                            type="file"
                                            accept="image/*"
                                            @change="handleImageChange($event, 'traditions_customs.image')"
                                            class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image Excerpt</label>
                                        <input
                                            v-model="form.traditions_customs.image_excerpt"
                                            type="text"
                                            placeholder="Image Excerpt"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Modern Celebrations Section -->
                            <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Modern Celebrations</label>
                                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Content Description</label>
                                        <textarea
                                            v-model="form.modern_celebrations.description"
                                            rows="4"
                                            placeholder="Description"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white"
                                            >Community Involvement Description</label
                                        >
                                        <textarea
                                            v-model="form.modern_celebrations.community_involvement"
                                            rows="4"
                                            placeholder="Community Involvement"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Fiesta Gallery Section (4 items) -->
                            <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Fiesta Gallery (4 items)</label>
                                <div class="mt-4 grid gap-2 space-y-4 sm:grid-cols-4">
                                    <div
                                        v-for="(item, index) in form.fiesta_gallery"
                                        :key="index"
                                        class="rounded-lg border border-gray-300 p-4 dark:border-gray-600"
                                    >
                                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Item {{ index + 1 }}</span>
                                        <div class="mt-3 space-y-3">
                                            <input
                                                v-model="form.fiesta_gallery[index].title"
                                                type="text"
                                                placeholder="Title"
                                                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                            <input
                                                v-model="form.fiesta_gallery[index].image_excerpt"
                                                type="text"
                                                placeholder="Image Excerpt"
                                                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                            <input
                                                v-model="form.fiesta_gallery[index].category"
                                                type="text"
                                                placeholder="Category"
                                                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                            <div v-if="form.fiesta_gallery[index].image_preview" class="relative">
                                                <img
                                                    :src="form.fiesta_gallery[index].image_preview"
                                                    alt="Preview"
                                                    class="h-32 w-full rounded-lg object-cover"
                                                />
                                                <button
                                                    v-if="form.fiesta_gallery[index].image_file"
                                                    type="button"
                                                    @click="clearImage(`fiesta_gallery.${index}`)"
                                                    class="absolute top-2 right-2 rounded-lg bg-red-600 p-1 text-white hover:bg-red-700"
                                                >
                                                    <Trash2 class="h-3 w-3" />
                                                </button>
                                            </div>
                                            <input
                                                type="file"
                                                accept="image/*"
                                                @change="handleImageChange($event, `fiesta_gallery.${index}`)"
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
