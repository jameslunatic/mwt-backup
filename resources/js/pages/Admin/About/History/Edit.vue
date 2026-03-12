<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Plus, Save, Trash2 } from 'lucide-vue-next';

const history = usePage().props.history as any;

const form = useForm({
    primary_image: {
        title: history?.primary_image?.title || '',
        excerpt: history?.primary_image?.excerpt || '',
        image: null as File | null,
        image_preview: history?.primary_image?.image,
    },
    spanish_period: {
        time_period: history?.spanish_period?.time_period || '',
        description: history?.spanish_period?.description || '',
        image: null as File | null,
        image_preview: history?.spanish_period?.image,
        image_excerpt: history?.spanish_period?.image_excerpt || '',
        key_developments: history?.spanish_period?.key_developments || [],
        cultural_impact: history?.spanish_period?.cultural_impact || '',
    },
    early_beginnings: {
        time_period: history?.early_beginnings?.time_period || '',
        description: history?.early_beginnings?.description || '',
        image: null as File | null,
        image_preview: history?.early_beginnings?.image,
        image_excerpt: history?.early_beginnings?.image_excerpt || '',
    },
    american_period: {
        time_period: history?.american_period?.time_period || '',
        description: history?.american_period?.description || '',
        image: null as File | null,
        image_preview: history?.american_period?.image,
        image_excerpt: history?.american_period?.image_excerpt || '',
    },
    post_independence: history?.post_independence || {
        time_period: '',
        description: '',
        highlights: [
            {
                year: '',
                feat: '',
                excerpt: '',
            },
            {
                year: '',
                feat: '',
                excerpt: '',
            },
            {
                year: '',
                feat: '',
                excerpt: '',
            },
        ],
    },
    modern_developments: {
        time_period: history?.modern_developments?.time_period || '',
        description: history?.modern_developments?.description || '',
        image: null as File | null,
        image_preview: history?.modern_developments?.image,
        image_excerpt: history?.modern_developments?.image_excerpt || '',
        highlights: history?.modern_developments?.highlights.map((h: any) => ({
            year: h.year || '',
            feat: h.feat || '',
        })) || [
            { year: '', feat: '' },
            { year: '', feat: '' },
            { year: '', feat: '' },
            { year: '', feat: '' },
        ],
    },
    heritage_traditions: {
        heritage_description: history?.heritage_traditions?.heritage_description || '',
        highlights: history?.heritage_traditions?.highlights.map((h: any) => ({
            image: null as File | null,
            image_preview: h.image || '',
            title: h.title || '',
            description: h.description || '',
        })) || [
            { image: null, image_preview: '', title: '', description: '' },
            { image: null, image_preview: '', title: '', description: '' },
            { image: null, image_preview: '', title: '', description: '' },
        ],
    },
    historical_timeline:
        history?.historical_timeline && history.historical_timeline.length && Array.isArray(history.historical_timeline[0])
            ? history.historical_timeline[0]
            : history?.historical_timeline || [],
});

const handleImageChange = (event: Event, path: string) => {
    const input = event.target as HTMLInputElement;
    const files = input.files;
    if (!files || files.length === 0) return;

    const pathParts = path.split('.');
    const file = files[0];
    const formData = form as any;

    if (pathParts.length === 1) {
        // Top-level field like 'primary_image'
        formData[pathParts[0]].image = file;
        formData[pathParts[0]].image_preview = URL.createObjectURL(file);
    } else if (pathParts.length === 2) {
        // Could be numeric index like 'early_beginnings.0' or nested key like 'section.key'
        const second = pathParts[1];
        if (!isNaN(Number(second))) {
            const index = parseInt(second);
            formData[pathParts[0]][index].image = file;
            formData[pathParts[0]][index].image_preview = URL.createObjectURL(file);
        } else {
            // fallback: set nested property and preview
            formData[pathParts[0]][second] = file;
            formData[pathParts[0]][second + '_preview'] = URL.createObjectURL(file);
        }
    } else if (pathParts[1] === 'highlights') {
        // Array access like 'heritage_traditions.highlights.0'
        const index = parseInt(pathParts[2]);
        formData[pathParts[0]][pathParts[1]][index].image = file;
        formData[pathParts[0]][pathParts[1]][index].image_preview = URL.createObjectURL(file);
    }
};

const clearImage = (path: string) => {
    const pathParts = path.split('.');
    const formData = form as any;

    if (pathParts.length === 1) {
        formData[pathParts[0]].image = null;
        formData[pathParts[0]].image_preview = '';
    } else if (pathParts.length === 2) {
        const second = pathParts[1];
        if (!isNaN(Number(second))) {
            const index = parseInt(second);
            formData[pathParts[0]][index].image = null;
            formData[pathParts[0]][index].image_preview = '';
        } else {
            formData[pathParts[0]][second] = null;
            formData[pathParts[0]][second + '_preview'] = '';
        }
    } else if (pathParts[1] === 'highlights') {
        const index = parseInt(pathParts[2]);
        formData[pathParts[0]][pathParts[1]][index].image = null;
        formData[pathParts[0]][pathParts[1]][index].image_preview = '';
    }
};

const addKeyDevelopment = () => {
    if (form.spanish_period.key_developments.length < 6) {
        form.spanish_period.key_developments.push({ year: '', description: '' });
    }
};

const removeKeyDevelopment = (index: number) => {
    form.spanish_period.key_developments.splice(index, 1);
};

const addTimelineEvent = () => {
    form.historical_timeline.push({ year: '', event: '' });
};

const removeTimelineEvent = (index: number) => {
    form.historical_timeline.splice(index, 1);
};

const submitForm = () => {
    form.transform((data) => {
        const formData = new FormData();

        // Add all text fields and nested structures
        formData.append('primary_image[title]', data.primary_image.title);
        formData.append('primary_image[excerpt]', data.primary_image.excerpt);
        if (data.primary_image.image && data.primary_image.image instanceof File) {
            formData.append('primary_image[image]', data.primary_image.image);
        }

        formData.append('early_beginnings[time_period]', data.early_beginnings.time_period);
        formData.append('early_beginnings[description]', data.early_beginnings.description);
        formData.append('early_beginnings[image_excerpt]', data.early_beginnings.image_excerpt);
        if (data.early_beginnings.image instanceof File) {
            formData.append('early_beginnings[image]', data.early_beginnings.image);
        }

        formData.append('spanish_period[time_period]', data.spanish_period.time_period);
        formData.append('spanish_period[description]', data.spanish_period.description);
        formData.append('spanish_period[image_excerpt]', data.spanish_period.image_excerpt);
        formData.append('spanish_period[cultural_impact]', data.spanish_period.cultural_impact);
        if (data.spanish_period.image && data.spanish_period.image instanceof File) {
            formData.append('spanish_period[image]', data.spanish_period.image);
        }

        data.spanish_period.key_developments.forEach((dev: any, index: number) => {
            formData.append(`spanish_period[key_developments][${index}][year]`, dev.year);
            formData.append(`spanish_period[key_developments][${index}][description]`, dev.description);
        });

        formData.append('american_period[time_period]', data.american_period.time_period);
        formData.append('american_period[description]', data.american_period.description);
        formData.append('american_period[image_excerpt]', data.american_period.image_excerpt);
        if (data.american_period.image && data.american_period.image instanceof File) {
            formData.append('american_period[image]', data.american_period.image);
        }

        formData.append('post_independence[time_period]', data.post_independence.time_period);
        formData.append('post_independence[description]', data.post_independence.description);
        data.post_independence.highlights.forEach((highlight: any, index: number) => {
            formData.append(`post_independence[highlights][${index}][year]`, highlight.year);
            formData.append(`post_independence[highlights][${index}][feat]`, highlight.feat);
            formData.append(`post_independence[highlights][${index}][excerpt]`, highlight.excerpt);
        });

        formData.append('modern_developments[time_period]', data.modern_developments.time_period);
        formData.append('modern_developments[description]', data.modern_developments.description);
        formData.append('modern_developments[image_excerpt]', data.modern_developments.image_excerpt);
        if (data.modern_developments.image && data.modern_developments.image instanceof File) {
            formData.append('modern_developments[image]', data.modern_developments.image);
        }

        data.modern_developments.highlights.forEach((highlight: any, index: number) => {
            formData.append(`modern_developments[highlights][${index}][year]`, highlight.year);
            formData.append(`modern_developments[highlights][${index}][feat]`, highlight.feat);
        });

        formData.append('heritage_traditions[heritage_description]', data.heritage_traditions.heritage_description);
        data.heritage_traditions.highlights.forEach((highlight: any, index: number) => {
            formData.append(`heritage_traditions[highlights][${index}][title]`, highlight.title);
            formData.append(`heritage_traditions[highlights][${index}][description]`, highlight.description);
            if (highlight.image && highlight.image instanceof File) {
                formData.append(`heritage_traditions[highlights][${index}][image]`, highlight.image);
            }
        });

        data.historical_timeline.forEach((event: any, index: number) => {
            formData.append(`historical_timeline[${index}][year]`, event.year);
            formData.append(`historical_timeline[${index}][event]`, event.event);
        });

        formData.append('_method', 'patch');
        return formData;
    }).post(`/admin/about/history`, { forceFormData: true });
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: route('admin.dashboard') },
            { title: 'Site Settings', href: route('admin.sitesettings.index') },
            { title: 'Edit History Information', href: route('admin.about.history.edit') },
        ]"
    >
        <PageHeader title="Edit 'History of Municipality' Page" subtitle="Update municipality historical milestones and heritage">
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
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Primary Image</label>
                                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Displayed Image Title</label>
                                        <input
                                            v-model="form.primary_image.title"
                                            type="text"
                                            placeholder="Title"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white"
                                            >Image Excerpt (appears below title)</label
                                        >
                                        <input
                                            v-model="form.primary_image.excerpt"
                                            type="text"
                                            placeholder="Excerpt"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image File</label>
                                        <input
                                            type="file"
                                            accept="image/*"
                                            @change="handleImageChange($event, 'primary_image')"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Supported formats: JPEG, PNG, GIF, WebP (Max 2MB)</p>
                                    </div>
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image Preview</label>
                                        <div v-if="form.primary_image.image_preview" class="relative">
                                            <img :src="form.primary_image.image_preview" alt="Preview" class="h-56 w-full rounded-lg object-cover" />
                                            <button
                                                v-if="form.primary_image.image"
                                                type="button"
                                                @click="clearImage('primary_image')"
                                                class="absolute top-2 right-2 rounded-lg bg-red-600 p-2 text-white hover:bg-red-700"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Early Beginnings Section -->
                            <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Early Beginnings</label>
                                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Time Period (Years)</label>
                                        <input
                                            v-model="form.early_beginnings.time_period"
                                            type="text"
                                            placeholder="Time period"
                                            class="block w-full rounded-lg border px-3 py-2 text-sm dark:bg-gray-700"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Section Description</label>
                                        <textarea
                                            v-model="form.early_beginnings.description"
                                            rows="12"
                                            placeholder="Description"
                                            class="block w-full rounded-lg border px-3 py-2 text-sm dark:bg-gray-700"
                                        />
                                    </div>
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image Preview</label>
                                        <div v-if="form.early_beginnings.image_preview" class="relative">
                                            <img :src="form.early_beginnings.image_preview" class="h-53 w-full rounded-lg object-cover" />
                                            <!-- <button
                                                type="button"
                                                @click="clearImage('early_beginnings')"
                                                class="absolute top-2 right-2 rounded-lg bg-red-600 p-2 text-white"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button> -->
                                        </div>
                                        <input
                                            type="file"
                                            accept="image/*"
                                            @change="handleImageChange($event, 'early_beginnings')"
                                            class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image Excerpt</label>
                                        <input
                                            v-model="form.early_beginnings.image_excerpt"
                                            type="text"
                                            placeholder="Time period"
                                            class="block w-full rounded-lg border px-3 py-2 text-sm dark:bg-gray-700"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Spanish Period Section -->
                            <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Spanish Period</label>
                                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Time Period (Years)</label>
                                        <input
                                            v-model="form.spanish_period.time_period"
                                            type="text"
                                            placeholder="e.g., 1847 - 1898"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Section Description</label>
                                        <textarea
                                            v-model="form.spanish_period.description"
                                            rows="8"
                                            placeholder="Description"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Cultural Impact</label>
                                        <textarea
                                            v-model="form.spanish_period.cultural_impact"
                                            rows="4"
                                            placeholder="Cultural Impact"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Time Period (Years)</label>
                                        <div v-if="form.spanish_period.image_preview" class="relative">
                                            <img :src="form.spanish_period.image_preview" alt="Preview" class="h-69 w-full rounded-lg object-cover" />
                                            <button
                                                v-if="form.spanish_period.image"
                                                type="button"
                                                @click="clearImage('spanish_period')"
                                                class="absolute top-2 right-2 rounded-lg bg-red-600 p-2 text-white hover:bg-red-700"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button>
                                        </div>
                                        <input
                                            type="file"
                                            accept="image/*"
                                            @change="handleImageChange($event, 'spanish_period')"
                                            class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image Excerpt </label>
                                        <input
                                            v-model="form.spanish_period.image_excerpt"
                                            type="text"
                                            placeholder="Image Excerpt"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>
                                </div>

                                <!-- Key Developments -->
                                <div class="mt-6">
                                    <div class="flex items-center justify-between">
                                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Key Developments (up to 6)</label>
                                        <button
                                            v-if="form.spanish_period.key_developments.length < 6"
                                            type="button"
                                            @click="addKeyDevelopment"
                                            class="inline-flex items-center rounded-md bg-blue-600 px-2 py-1 text-xs font-medium text-white hover:bg-blue-700"
                                        >
                                            <Plus class="h-3 w-3" />
                                            Add
                                        </button>
                                    </div>
                                    <div class="mt-2 space-y-2">
                                        <div v-for="(dev, index) in form.spanish_period.key_developments" :key="index" class="flex gap-2">
                                            <input
                                                v-model="form.spanish_period.key_developments[index].year"
                                                type="text"
                                                placeholder="Year"
                                                class="w-24 rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                            <input
                                                v-model="form.spanish_period.key_developments[index].description"
                                                type="text"
                                                placeholder="Description"
                                                class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                            <button
                                                type="button"
                                                @click="removeKeyDevelopment(index)"
                                                class="inline-flex items-center rounded-lg bg-red-50 p-2 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- American Period Section -->
                            <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">American Period</label>
                                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Time Period (Years)</label>
                                        <input
                                            v-model="form.american_period.time_period"
                                            type="text"
                                            placeholder="e.g., 1898 - 1946"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Section Description</label>
                                        <textarea
                                            v-model="form.american_period.description"
                                            rows="12"
                                            placeholder="Description"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image Preview</label>
                                        <div v-if="form.american_period.image_preview" class="relative">
                                            <img
                                                :src="form.american_period.image_preview"
                                                alt="Preview"
                                                class="h-53 w-full rounded-lg object-cover"
                                            />
                                            <button
                                                v-if="form.american_period.image"
                                                type="button"
                                                @click="clearImage('american_period')"
                                                class="absolute top-2 right-2 rounded-lg bg-red-600 p-2 text-white hover:bg-red-700"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button>
                                        </div>
                                        <input
                                            type="file"
                                            accept="image/*"
                                            @change="handleImageChange($event, 'american_period')"
                                            class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image Excerpt</label>
                                        <input
                                            v-model="form.american_period.image_excerpt"
                                            type="text"
                                            placeholder="Image Excerpt"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Post Independence Section -->
                            <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Post Independence (3 highlights)</label>
                                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Time Period (Years)</label>
                                        <input
                                            v-model="form.post_independence.time_period"
                                            type="text"
                                            placeholder="e.g., 1946 - 1980s"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Section Description</label>
                                        <textarea
                                            v-model="form.post_independence.description"
                                            rows="15"
                                            placeholder="Description"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>

                                    <div>
                                        <label class="text-sm font-bold text-gray-700 dark:text-gray-300">Highlights (3 items)</label>
                                        <div class="mt-2 space-y-2">
                                            <div
                                                v-for="(highlight, index) in form.post_independence.highlights"
                                                :key="index"
                                                class="rounded-lg border border-gray-300 bg-white p-2 dark:border-gray-600 dark:bg-gray-800"
                                            >
                                                <div class="grid grid-cols-[80px_1fr] gap-4">
                                                    <div class="flex flex-col gap-1.5">
                                                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400">Year</label>
                                                        <input
                                                            v-model="form.post_independence.highlights[index].year"
                                                            type="text"
                                                            placeholder="1952"
                                                            maxlength="4"
                                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                                        />
                                                    </div>

                                                    <div class="flex flex-col gap-1.5">
                                                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400">Feature</label>
                                                        <input
                                                            v-model="form.post_independence.highlights[index].feat"
                                                            type="text"
                                                            placeholder="e.g. Municipal Hall"
                                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                                        />
                                                    </div>

                                                    <div class="col-span-2 flex flex-col gap-1.5">
                                                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400">Excerpt</label>
                                                        <input
                                                            v-model="form.post_independence.highlights[index].excerpt"
                                                            type="text"
                                                            placeholder="Describe the highlight..."
                                                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modern Developments Section -->
                            <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Modern Developments (4 highlights)</label>
                                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Time Period (Years)</label>
                                        <input
                                            v-model="form.modern_developments.time_period"
                                            type="text"
                                            placeholder="e.g., 1990s - Present"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image Preview</label>
                                        <div v-if="form.modern_developments.image_preview" class="relative">
                                            <img
                                                :src="form.modern_developments.image_preview"
                                                alt="Preview"
                                                class="h-78 w-full rounded-lg object-cover"
                                            />
                                            <button
                                                v-if="form.modern_developments.image"
                                                type="button"
                                                @click="clearImage('modern_developments')"
                                                class="absolute top-2 right-2 rounded-lg bg-red-600 p-2 text-white hover:bg-red-700"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button>
                                        </div>
                                        <input
                                            type="file"
                                            accept="image/*"
                                            @change="handleImageChange($event, 'modern_developments')"
                                            class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                        <label class="mt-4 mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Image Excerpt</label>
                                        <input
                                            v-model="form.modern_developments.image_excerpt"
                                            type="text"
                                            placeholder="Image Excerpt"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />
                                    </div>
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Section Description</label>
                                        <textarea
                                            v-model="form.modern_developments.description"
                                            rows="10"
                                            placeholder="Description"
                                            class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        />

                                        <div class="mt-4">
                                            <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Highlights (4 items)</label>
                                            <div class="mt-2 space-y-2">
                                                <div
                                                    v-for="(highlight, index) in form.modern_developments.highlights"
                                                    :key="index"
                                                    class="rounded-lg border border-gray-300 p-3 dark:border-gray-600"
                                                >
                                                    <div class="grid grid-cols-2 gap-2">
                                                        <input
                                                            v-model="form.modern_developments.highlights[index].year"
                                                            type="text"
                                                            placeholder="Year"
                                                            class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                                        />
                                                        <input
                                                            v-model="form.modern_developments.highlights[index].feat"
                                                            type="text"
                                                            placeholder="Feature/Highlight"
                                                            class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Heritage Traditions Section -->
                            <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Heritage Traditions</label>
                                <div class="mt-4 space-y-4">
                                    <label class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">Living Heritage Description</label>
                                    <textarea
                                        v-model="form.heritage_traditions.heritage_description"
                                        rows="4"
                                        placeholder="Heritage Description"
                                        class="block w-full rounded-lg border border-gray-300 px-4 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    />

                                    <div>
                                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Highlights (3 items)</label>
                                        <div class="mt-2 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                            <div
                                                v-for="(highlight, index) in form.heritage_traditions.highlights"
                                                :key="index"
                                                class="rounded-lg border border-gray-300 p-4 dark:border-gray-600"
                                            >
                                                <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Item {{ index + 1 }}</span>
                                                <div class="mt-3 space-y-3">
                                                    <div v-if="form.heritage_traditions.highlights[index].image_preview" class="relative">
                                                        <img
                                                            :src="form.heritage_traditions.highlights[index].image_preview"
                                                            alt="Preview"
                                                            class="h-40 w-full rounded-lg object-cover"
                                                        />
                                                        <button
                                                            v-if="form.heritage_traditions.highlights[index].image"
                                                            type="button"
                                                            @click="clearImage(`heritage_traditions.highlights.${index}`)"
                                                            class="absolute top-2 right-2 rounded-lg bg-red-600 p-1 text-white hover:bg-red-700"
                                                        >
                                                            <Trash2 class="h-3 w-3" />
                                                        </button>
                                                    </div>
                                                    <input
                                                        type="file"
                                                        accept="image/*"
                                                        @change="handleImageChange($event, `heritage_traditions.highlights.${index}`)"
                                                        class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                                    />
                                                    <input
                                                        v-model="form.heritage_traditions.highlights[index].title"
                                                        type="text"
                                                        placeholder="Title"
                                                        class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                                    />
                                                    <textarea
                                                        v-model="form.heritage_traditions.highlights[index].description"
                                                        rows="3"
                                                        placeholder="Description"
                                                        class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Historical Timeline Section -->
                            <div class="border-t border-gray-200 pt-6 dark:border-gray-700">
                                <label class="block text-lg font-semibold text-gray-900 dark:text-white">Historical Timeline</label>
                                <div class="mt-4 space-y-4">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Add or remove timeline events</p>
                                        <button
                                            type="button"
                                            @click="addTimelineEvent"
                                            class="inline-flex items-center rounded-md bg-blue-600 px-3 py-1 text-sm font-medium text-white hover:bg-blue-700"
                                        >
                                            <Plus class="mr-1 h-4 w-4" />
                                            Add Event
                                        </button>
                                    </div>
                                    <div class="space-y-2">
                                        <div
                                            v-for="(event, index) in form.historical_timeline"
                                            :key="index"
                                            class="flex gap-2 rounded-lg border border-gray-300 p-3 dark:border-gray-600"
                                        >
                                            <input
                                                v-model="form.historical_timeline[index].year"
                                                type="text"
                                                placeholder="Year"
                                                class="w-24 rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                            <input
                                                v-model="form.historical_timeline[index].event"
                                                type="text"
                                                placeholder="Event description"
                                                class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            />
                                            <button
                                                type="button"
                                                @click="removeTimelineEvent(index)"
                                                class="inline-flex items-center rounded-lg bg-red-50 p-2 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button>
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
