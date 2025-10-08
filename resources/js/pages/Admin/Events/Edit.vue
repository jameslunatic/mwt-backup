<script setup lang="ts">
import CreatableMultiSelect from '@/components/CreatableMultiSelect.vue';
import PageHeader from '@/components/PageHeader.vue';
import PhotoInput from '@/components/PhotoInput.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import { AlertCircle, ArrowLeft, Calendar, Clock, Eye, EyeOff, FileText, Globe, MapPin, Save, Trash2, Undo2 } from 'lucide-vue-next';
import { computed, onBeforeUnmount, ref } from 'vue';

const props = defineProps<{
    event: {
        id: number;
        title: string;
        slug: string;
        excerpt: string;
        body: string;
        description: string;
        location: string;
        start_date: string;
        end_date: string;
        image: string;
        image_url: string;
        status: string;
        published_at: string;
        categories?: { id: number; name: string }[];
        tags?: { id: number; name: string }[];
    };
    categories: { id: number; name: string }[];
    tags: { id: number; name: string }[];
}>();

let previousUrl: string | undefined;

const form = useForm({
    title: props.event.title,
    slug: props.event.slug,
    excerpt: props.event.excerpt,
    body: props.event.body,
    description: props.event.description,
    location: props.event.location,
    start_date: props.event.start_date ? dayjs(props.event.start_date).format('YYYY-MM-DDTHH:mm') : '',
    end_date: props.event.end_date ? dayjs(props.event.end_date).format('YYYY-MM-DDTHH:mm') : '',
    image: null as File | '' | null,
    published_at: props.event.published_at ? dayjs(props.event.published_at).format('YYYY-MM-DDTHH:mm') : '',
    status: props.event.status,
    category_ids: (props.event.categories || []).map((c) => c.id),
    tag_ids: (props.event.tags || []).map((t) => t.id),
    category_names: [] as string[],
    tag_names: [] as string[],
});

const showExistingImage = computed(() => {
    if (form.image instanceof File) return false;
    if (form.image === '') return false;

    return !!props.event.image_url;
});

onBeforeUnmount(() => {
    previousUrl && URL.revokeObjectURL(previousUrl);
});

const isPreviewMode = ref(false);
const currentStep = ref(1);

const statusOptions = [
    { value: 'draft', label: 'Draft', color: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400' },
    { value: 'published', label: 'Published', color: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' },
    { value: 'archived', label: 'Archived', color: 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400' },
];

const getStatusColor = (status: string) => statusOptions.find((option) => option.value === status)?.color || statusOptions[0].color;

const generateSlug = () => {
    if (form.title) {
        form.slug = form.title
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }
};

const handleSubmit = () => {
    const formData = new FormData();

    const formFields = [
        'title',
        'slug',
        'excerpt',
        'body',
        'description',
        'location',
        'start_date',
        'end_date',
        'published_at',
        'status',
        'category_ids',
        'tag_ids',
        'image',
    ];

    formFields.forEach((field) => {
        const value = (form as Record<string, any>)[field];

        if (value === undefined || value === null) return;

        if (Array.isArray(value)) {
            value.forEach((item) => {
                if (item !== null && item !== undefined) {
                    formData.append(`${field}[]`, item);
                }
            });
        } else if (field === 'image') {
            if (value instanceof File) {
                formData.append(field, value); //New file upload
            } else if (value === '') {
                formData.append(field, ''); //Explicit clear: send empty string
            }
            // else If value is null, skip appending, preserving the existing image
        } else {
            formData.append(field, String(value)); //other values are just converted to string
        }
    });

    // Add _method for Laravel to recognize as PUT
    formData.append('_method', 'PUT');

    // Submit the form with the raw FormData using POST and transform
    form.transform(() => formData).post(`/admin/events/${props.event.id}`, {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => console.log('Updated successfully'),
        onError: (errors) => console.error(errors),
    });
};

// Page title
document.title = `Edit Event: ${props.event.title} - Admin Dashboard`;
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Events', href: '/admin/events' },
            { title: 'Edit Event', href: '/admin/events/' + props.event.id + '/edit' },
        ]"
    >
        <PageHeader title="Edit Event" subtitle="Update event details and settings">
            <template #actions>
                <div class="flex items-center gap-3">
                    <button
                        @click="isPreviewMode = !isPreviewMode"
                        :class="[
                            'inline-flex items-center gap-2 rounded-md px-4 py-2 text-sm font-medium shadow-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white',
                            isPreviewMode
                                ? 'bg-blue-600 text-white'
                                : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600',
                        ]"
                    >
                        <Eye v-if="!isPreviewMode" class="h-4 w-4" />
                        <EyeOff v-else class="h-4 w-4" />
                        {{ isPreviewMode ? 'Edit Mode' : 'Preview' }}
                    </button>

                    <Link
                        href="/admin/events"
                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                    >
                        <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                        Back to Events
                    </Link>
                </div>
            </template>
        </PageHeader>

        <div class="mt-6">
            <!-- Progress Steps -->
            <div class="mb-8">
                <div class="flex items-center justify-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <div
                            :class="[
                                'flex h-8 w-8 items-center justify-center rounded-full text-sm font-medium',
                                currentStep >= 1 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-400',
                            ]"
                        >
                            1
                        </div>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">Basic Info</span>
                    </div>
                    <div class="h-px w-8 bg-gray-300 dark:bg-gray-600"></div>
                    <div class="flex items-center space-x-2">
                        <div
                            :class="[
                                'flex h-8 w-8 items-center justify-center rounded-full text-sm font-medium',
                                currentStep >= 2 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-400',
                            ]"
                        >
                            2
                        </div>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">Details</span>
                    </div>
                    <div class="h-px w-8 bg-gray-300 dark:bg-gray-600"></div>
                    <div class="flex items-center space-x-2">
                        <div
                            :class="[
                                'flex h-8 w-8 items-center justify-center rounded-full text-sm font-medium',
                                currentStep >= 3 ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-400',
                            ]"
                        >
                            3
                        </div>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">Settings</span>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div v-if="!isPreviewMode" class="mx-auto max-w-4xl">
                <div class="grid gap-8 lg:grid-cols-3">
                    <!-- Main Form -->
                    <div class="space-y-6 lg:col-span-2">
                        <!-- Step 1: Basic Information -->
                        <div v-if="currentStep === 1" class="space-y-6">
                            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                <div class="mb-6 flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900/30">
                                        <FileText class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Basic Information</h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Essential event details</p>
                                    </div>

                                    <!-- Categories -->
                                    <div class="min-w-0 flex-1">
                                        <CreatableMultiSelect
                                            :options="props.categories"
                                            label="Categories"
                                            color="blue"
                                            v-model:ids="form.category_ids"
                                            v-model:names="form.category_names"
                                        />
                                        <div v-if="form.errors.category_ids" class="mt-1 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ form.errors.category_ids }}
                                        </div>
                                    </div>

                                    <!-- Tags -->
                                    <div class="min-w-0 flex-1">
                                        <CreatableMultiSelect
                                            :options="props.tags"
                                            label="Tags"
                                            color="purple"
                                            v-model:ids="form.tag_ids"
                                            v-model:names="form.tag_names"
                                        />
                                        <div v-if="form.errors.tag_ids" class="mt-1 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ form.errors.tag_ids }}
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <!-- Title -->
                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Event Title * </label>
                                        <input
                                            v-model="form.title"
                                            @input="generateSlug"
                                            type="text"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-400"
                                            placeholder="Enter event title"
                                            required
                                        />
                                        <div v-if="form.errors.title" class="mt-1 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ form.errors.title }}
                                        </div>
                                    </div>

                                    <!-- Slug -->
                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> URL Slug * </label>
                                        <input
                                            v-model="form.slug"
                                            type="text"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-400"
                                            placeholder="event-url-slug"
                                            required
                                        />
                                        <div v-if="form.errors.slug" class="mt-1 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ form.errors.slug }}
                                        </div>
                                    </div>

                                    <!-- Excerpt -->
                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Short Description </label>
                                        <textarea
                                            v-model="form.excerpt"
                                            rows="3"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-400"
                                            placeholder="Brief description of the event..."
                                        />
                                        <div v-if="form.errors.excerpt" class="mt-1 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ form.errors.excerpt }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Event Details -->
                        <div v-if="currentStep === 2" class="space-y-6">
                            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                <div class="mb-6 flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900/30">
                                        <FileText class="h-5 w-5 text-green-600 dark:text-green-400" />
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Event Details</h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Complete event information</p>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <!-- Body -->
                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Event Details * </label>
                                        <textarea
                                            v-model="form.body"
                                            rows="8"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-400"
                                            placeholder="Detailed description of the event..."
                                            required
                                        />
                                        <div v-if="form.errors.body" class="mt-1 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ form.errors.body }}
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Additional Description
                                        </label>
                                        <textarea
                                            v-model="form.description"
                                            rows="3"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-400"
                                            placeholder="Additional event information..."
                                        />
                                        <div v-if="form.errors.description" class="mt-1 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ form.errors.description }}
                                        </div>
                                    </div>

                                    <!-- Location -->
                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Location </label>
                                        <div class="relative">
                                            <MapPin class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400" />
                                            <input
                                                v-model="form.location"
                                                type="text"
                                                class="w-full rounded-lg border border-gray-300 bg-white py-3 pr-4 pl-10 text-gray-900 placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-400"
                                                placeholder="Event location"
                                            />
                                        </div>
                                        <div v-if="form.errors.location" class="mt-1 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ form.errors.location }}
                                        </div>
                                    </div>

                                    <!-- Dates -->
                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Start Date * </label>
                                            <div class="relative">
                                                <Calendar class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400" />
                                                <input
                                                    v-model="form.start_date"
                                                    type="datetime-local"
                                                    class="w-full rounded-lg border border-gray-300 bg-white py-3 pr-4 pl-10 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:focus:border-blue-400"
                                                    required
                                                />
                                            </div>
                                            <div v-if="form.errors.start_date" class="mt-1 flex items-center gap-1 text-sm text-red-600">
                                                <AlertCircle class="h-4 w-4" />
                                                {{ form.errors.start_date }}
                                            </div>
                                        </div>

                                        <div>
                                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> End Date </label>
                                            <div class="relative">
                                                <Clock class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400" />
                                                <input
                                                    v-model="form.end_date"
                                                    type="datetime-local"
                                                    class="w-full rounded-lg border border-gray-300 bg-white py-3 pr-4 pl-10 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:focus:border-blue-400"
                                                />
                                            </div>
                                            <div v-if="form.errors.end_date" class="mt-1 flex items-center gap-1 text-sm text-red-600">
                                                <AlertCircle class="h-4 w-4" />
                                                {{ form.errors.end_date }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Settings -->
                        <div v-if="currentStep === 3" class="space-y-6">
                            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                                <div class="mb-6 flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900/30">
                                        <Globe class="h-5 w-5 text-purple-600 dark:text-purple-400" />
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Settings</h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Event configuration</p>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <div v-if="showExistingImage" class="relative">
                                        <img
                                            :src="props.event.image_url"
                                            :alt="props.event.title"
                                            class="h-40 w-full rounded-lg border border-gray-200 object-cover"
                                            @error="
                                                (event) => {
                                                    const target = event.target as HTMLImageElement;
                                                    if (target) target.src = '/images/logo.png'; // Fallback image
                                                }
                                            "
                                        />
                                        <button
                                            type="button"
                                            @click="form.image = ''"
                                            class="absolute top-2 right-2 rounded-full bg-red-500 p-1 text-white transition-colors hover:bg-red-600"
                                            title="Remove current image"
                                        >
                                            <Trash2 class="h-4 w-4" />
                                        </button>
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Remove to clear current image</p>
                                    </div>

                                    <!-- Featured Image Upload -->
                                    <div>
                                        <PhotoInput v-model="form.image" label="Featured Image" placeholder="Enter image URL or upload an image" />
                                        <div v-if="form.errors.image" class="mt-1 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ form.errors.image }}
                                        </div>
                                    </div>

                                    <!-- Status -->
                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Status </label>
                                        <select
                                            v-model="form.status"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:focus:border-blue-400"
                                        >
                                            <option v-for="option in statusOptions" :key="option.value" :value="option.value">
                                                {{ option.label }}
                                            </option>
                                        </select>
                                        <div v-if="form.errors.status" class="mt-1 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ form.errors.status }}
                                        </div>
                                    </div>

                                    <!-- Published At -->
                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Publish Date & Time </label>
                                        <div class="relative">
                                            <Calendar class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-gray-400" />
                                            <input
                                                v-model="form.published_at"
                                                type="datetime-local"
                                                class="w-full rounded-lg border border-gray-300 bg-white py-3 pr-4 pl-10 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:focus:border-blue-400"
                                            />
                                        </div>
                                        <div v-if="form.errors.published_at" class="mt-1 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ form.errors.published_at }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Step Navigation -->
                        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                            <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Progress</h3>
                            <div class="space-y-3">
                                <button
                                    @click="currentStep = 1"
                                    :class="[
                                        'flex w-full items-center justify-between rounded-lg px-4 py-3 text-left transition-colors',
                                        currentStep >= 1
                                            ? 'bg-blue-50 text-blue-900 dark:bg-blue-900/20 dark:text-blue-100'
                                            : 'hover:bg-gray-50 dark:hover:bg-gray-700',
                                    ]"
                                >
                                    <span class="text-sm font-medium">Basic Info</span>
                                    <div v-if="currentStep >= 1" class="h-2 w-2 rounded-full bg-blue-600"></div>
                                </button>
                                <button
                                    @click="currentStep = 2"
                                    :class="[
                                        'flex w-full items-center justify-between rounded-lg px-4 py-3 text-left transition-colors',
                                        currentStep >= 2
                                            ? 'bg-blue-50 text-blue-900 dark:bg-blue-900/20 dark:text-blue-100'
                                            : 'hover:bg-gray-50 dark:hover:bg-gray-700',
                                    ]"
                                >
                                    <span class="text-sm font-medium">Details</span>
                                    <div v-if="currentStep >= 2" class="h-2 w-2 rounded-full bg-blue-600"></div>
                                </button>
                                <button
                                    @click="currentStep = 3"
                                    :class="[
                                        'flex w-full items-center justify-between rounded-lg px-4 py-3 text-left transition-colors',
                                        currentStep >= 3
                                            ? 'bg-blue-50 text-blue-900 dark:bg-blue-900/20 dark:text-blue-100'
                                            : 'hover:bg-gray-50 dark:hover:bg-gray-700',
                                    ]"
                                >
                                    <span class="text-sm font-medium">Settings</span>
                                    <div v-if="currentStep >= 3" class="h-2 w-2 rounded-full bg-blue-600"></div>
                                </button>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                            <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h3>
                            <div class="space-y-3">
                                <button
                                    @click="handleSubmit"
                                    :disabled="form.processing"
                                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:opacity-50"
                                >
                                    <Save class="h-4 w-4" />
                                    {{ form.processing ? 'Saving...' : 'Save Changes' }}
                                </button>
                                <Link
                                    href="/admin/events"
                                    class="flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                                >
                                    <ArrowLeft class="h-4 w-4" />
                                    Cancel
                                </Link>
                            </div>
                        </div>

                        <!-- Preview -->
                        <div
                            v-if="form.title || form.excerpt || form.body"
                            class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                        >
                            <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Preview</h3>
                            <div class="space-y-3">
                                <div v-if="form.title" class="rounded-lg bg-gray-50 p-3 dark:bg-gray-700">
                                    <h4 class="font-medium text-gray-900 dark:text-white">{{ form.title }}</h4>
                                </div>
                                <div v-if="form.excerpt" class="rounded-lg bg-gray-50 p-3 dark:bg-gray-700">
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ form.excerpt }}</p>
                                </div>
                                <div v-if="form.status" class="flex items-center gap-2">
                                    <span
                                        :class="['inline-flex items-center rounded-full px-2 py-1 text-xs font-medium', getStatusColor(form.status)]"
                                    >
                                        {{ statusOptions.find((option) => option.value === form.status)?.label }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preview Mode -->
            <div v-else class="mx-auto max-w-2xl">
                <div class="rounded-xl border border-gray-200 bg-white p-8 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="mb-6">
                        <span :class="['inline-flex items-center rounded-full px-3 py-1 text-sm font-medium', getStatusColor(form.status)]">
                            {{ statusOptions.find((option) => option.value === form.status)?.label }}
                        </span>
                    </div>
                    <h2 class="mb-4 text-2xl font-bold text-gray-900 dark:text-white">{{ form.title || 'Event Title' }}</h2>
                    <p v-if="form.excerpt" class="mb-6 text-lg text-gray-600 dark:text-gray-400">{{ form.excerpt }}</p>
                    <div v-if="form.body" class="prose dark:prose-invert max-w-none" v-html="form.body"></div>
                    <!-- <div v-if="form.new_image || form.existing_image" class="mt-6">
                        <img
                            :src="form.new_image ? imageSrc : (form.existing_image ?? undefined)"
                            alt="Event image"
                            class="h-48 w-full rounded-lg object-cover"
                        />
                    </div> -->
                </div>
            </div>
        </div>

        <!-- Floating Save Button -->
        <div class="fixed right-6 bottom-6 z-50">
            <button
                @click="handleSubmit"
                :disabled="form.processing"
                class="flex h-14 w-14 items-center justify-center rounded-full bg-blue-600 text-white shadow-lg transition-all hover:bg-blue-700 hover:shadow-xl focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none disabled:opacity-50 dark:focus:ring-offset-gray-800"
            >
                <Save class="h-6 w-6" />
            </button>
        </div>
    </AppLayout>
</template>
