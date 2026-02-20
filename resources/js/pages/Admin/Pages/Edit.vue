<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ImageIcon, Plus, Search, Trash2, Undo2, XCircle } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

const page = usePage();
const pageData = page.props.page as any;
const availableIcons = (page.props.availableIcons || []) as string[];

const form = useForm({
    title: pageData.title || '',
    display_title: pageData.display_title || '',
    slug: pageData.slug || '',
    tagline: pageData.tagline || '',
    description: pageData.description || '',
    mission: pageData.mission || '',
    vision: pageData.vision || '',
    logo: null as File | null,
    status: pageData.status || 'draft',
    published_at: pageData.published_at ? pageData.published_at.split('T')[0] : '',

    //services_offered: pageData.services_offered ? JSON.parse(pageData.services_offered) : [],
    //organization: pageData.organization ? JSON.parse(pageData.organization) : [],
    services_offered: pageData.services_offered || [],
    organization: pageData.organization || [],
});

// Track if slug has been manually edited
const slugManuallyEdited = ref(false);

// Helper function to ensure slug starts with 'NGA-' prefix and contains no spaces
const ensurePrefix = (slug: string): string => {
    // Remove any existing 'NGA-' prefix first
    let cleanSlug = slug.replace(/^NGA-/i, '');
    // Replace spaces with hyphens and remove invalid characters
    cleanSlug = cleanSlug
        .toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/[^\w-]/g, '');
    // Return with 'NGA-' prefix
    return 'NGA-' + cleanSlug;
};

// Watch title and auto-generate slug if not manually edited
watch(
    () => form.display_title,
    (newTitle) => {
        if (!slugManuallyEdited.value && newTitle) {
            const generatedSlug = newTitle
                .toLowerCase()
                .replace(/\s+/g, '-')
                .replace(/[^\w-]/g, '');
            form.slug = ensurePrefix(generatedSlug);
        }
    },
);

// Icon Modal State
const showIconModal = ref(false);
const iconSearch = ref('');
const currentServiceIndex = ref<number | null>(null);
const logoPreview = ref<string>(pageData.logo ? `/storage/${pageData.logo}` : '');

const filteredIcons = computed(() => {
    if (!iconSearch.value) {
        return availableIcons;
    }
    const searchTerm = iconSearch.value.toLowerCase();
    return availableIcons.filter((icon) => icon.toLowerCase().includes(searchTerm));
});

const openIconModal = (index: number) => {
    currentServiceIndex.value = index;
    showIconModal.value = true;
    iconSearch.value = '';
};

const selectIcon = (iconPath: string) => {
    if (currentServiceIndex.value !== null) {
        form.services_offered[currentServiceIndex.value].icon = iconPath;
    }
    showIconModal.value = false;
    currentServiceIndex.value = null;
};

const clearIcon = (index: number) => {
    form.services_offered[index].icon = '';
};

const addService = () => {
    form.services_offered.push({ icon: '', service_name: '', description: '' });
};

const removeService = (index: number) => {
    form.services_offered.splice(index, 1);
};

const addOrganization = () => {
    form.organization.push({ name: '', position: '' });
};

const removeOrganization = (index: number) => {
    form.organization.splice(index, 1);
};

const handleLogoUpload = (event: Event) => {
    const input = event.target as HTMLInputElement;
    if (input.files?.length) {
        form.logo = input.files[0];
        const reader = new FileReader();
        reader.onload = (e) => {
            logoPreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(input.files[0]);
    }
};

const handleSlugChange = () => {
    slugManuallyEdited.value = true;
    // Ensure the slug always maintains 'NGA-' prefix
    form.slug = ensurePrefix(form.slug);
};

const submitForm = () => {
    // 1. Handle slug regeneration logic if empty
    if (!form.slug || form.slug.toLowerCase() === 'nga-') {
        if (form.display_title) {
            const generatedSlug = form.display_title
                .toLowerCase()
                .replace(/\s+/g, '-')
                .replace(/[^\w-]/g, '');
            form.slug = ensurePrefix(generatedSlug);
        }
    }

    // 2. Perform Method Spoofing
    // We use .post() because PHP cannot read files via .patch()
    form.transform((data) => ({
        ...data,
        _method: 'patch', // Tells Laravel to treat this as a PATCH request
    })).post(`/admin/pages/${pageData.id}`, {
        // forceFormData is automatically true when files are present,
        // but explicitly setting it ensures consistency.
        forceFormData: true,
        onError: (errors) => {
            console.error('Form Errors:', errors);
        },
        onSuccess: () => {
            console.log('Page updated successfully');
        },
    });
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Pages', href: '/admin/pages' },
            { title: `Edit: ${pageData.title}`, href: `/admin/pages/${pageData.id}/edit` },
        ]"
    >
        <PageHeader title="Edit NGA Page" subtitle="Modify an existing NGA page for the municipality website">
            <template #actions>
                <Link
                    href="/admin/pages"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Pages
                </Link>
            </template>
        </PageHeader>
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-white">
                        <form @submit.prevent="submitForm">
                            <!-- Basic Information Section -->
                            <h2 class="mb-6 text-2xl font-bold text-gray-700 dark:text-white">Basic Information</h2>
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <!-- Title -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-white">Title *</label>
                                        <input
                                            v-model="form.title"
                                            type="text"
                                            required
                                            class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            placeholder="Displayed on page"
                                        />
                                        <div v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</div>
                                    </div>

                                    <!-- Display Title -->
                                    <div class="pt-4">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-white">Display Title *</label>
                                        <input
                                            v-model="form.display_title"
                                            type="text"
                                            required
                                            class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            placeholder="Displays as button name in TopBar"
                                        />
                                        <div v-if="form.errors.display_title" class="mt-1 text-sm text-red-600">{{ form.errors.display_title }}</div>
                                    </div>

                                    <!-- Slug -->
                                    <div class="pt-4">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-white">Slug *</label>
                                        <input
                                            v-model="form.slug"
                                            type="text"
                                            @change="handleSlugChange"
                                            class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            placeholder="auto-generated from title"
                                        />
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Auto-generated from title. Edit to customize.</p>
                                        <div v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</div>
                                    </div>
                                </div>

                                <!-- Logo Upload -->
                                <div class="md:col-span-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Logo</label>
                                    <div class="mt-1 flex items-center gap-4">
                                        <div v-if="logoPreview" class="flex-shrink-0">
                                            <img :src="logoPreview" :alt="pageData.title" class="h-20 w-20 rounded-lg object-cover" />
                                        </div>
                                        <div class="flex-1 rounded-lg border-2 border-dashed border-gray-300 px-6 py-10 dark:border-gray-600">
                                            <div class="text-center">
                                                <ImageIcon class="mx-auto h-8 w-8 text-gray-400" />
                                                <div class="mt-2">
                                                    <label
                                                        for="logo-upload"
                                                        class="cursor-pointer rounded-md bg-white px-3 py-2 text-sm font-semibold text-indigo-600 hover:text-indigo-500 dark:bg-gray-700 dark:text-indigo-400"
                                                    >
                                                        Upload Logo
                                                    </label>
                                                    <input id="logo-upload" type="file" accept="image/*" class="hidden" @change="handleLogoUpload" />
                                                </div>
                                                <p v-if="form.logo" class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                                                    Selected: {{ form.logo.name }}
                                                </p>
                                                <p v-else class="mt-2 text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF up to 2MB</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="form.errors.logo" class="mt-1 text-sm text-red-600">{{ form.errors.logo }}</div>
                                </div>
                            </div>
                            <!-- Tagline -->
                            <div class="pt-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-white">Tagline</label>
                                <input
                                    v-model="form.tagline"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                />
                                <div v-if="form.errors.tagline" class="mt-1 text-sm text-red-600">{{ form.errors.tagline }}</div>
                            </div>

                            <!-- Description -->
                            <div class="pt-4 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-white">Description</label>
                                <textarea
                                    v-model="form.description"
                                    rows="4"
                                    class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                ></textarea>
                                <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
                            </div>

                            <!-- Mission & Vision Section -->
                            <div class="mt-8 border-t border-gray-200 pt-8 dark:border-gray-700">
                                <h2 class="mb-6 text-2xl font-bold text-gray-700 dark:text-white">Mission & Vision</h2>
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <!-- Mission -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-white">Mission</label>
                                        <textarea
                                            v-model="form.mission"
                                            rows="3"
                                            class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        ></textarea>
                                        <div v-if="form.errors.mission" class="mt-1 text-sm text-red-600">{{ form.errors.mission }}</div>
                                    </div>

                                    <!-- Vision -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-white">Vision</label>
                                        <textarea
                                            v-model="form.vision"
                                            rows="3"
                                            class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        ></textarea>
                                        <div v-if="form.errors.vision" class="mt-1 text-sm text-red-600">{{ form.errors.vision }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Services Offered Section -->
                            <div class="mt-8 border-t border-gray-200 pt-8 dark:border-gray-700">
                                <div class="mb-6 flex items-center justify-between">
                                    <h2 class="text-2xl font-bold text-gray-700 dark:text-white">Services Offered</h2>
                                    <button
                                        type="button"
                                        @click="addService"
                                        class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none dark:hover:bg-indigo-500"
                                    >
                                        <Plus class="mr-2 -ml-1 h-4 w-4" />
                                        Add Service
                                    </button>
                                </div>

                                <div
                                    v-if="form.services_offered.length === 0"
                                    class="rounded-lg border border-dashed border-gray-300 p-6 text-center text-gray-500 dark:border-gray-600"
                                >
                                    No services added yet. Click "Add Service" to get started.
                                </div>

                                <div v-else class="space-y-4">
                                    <div
                                        v-for="(service, index) in form.services_offered"
                                        :key="`service-${index}`"
                                        class="rounded-lg border border-gray-300 bg-gray-50 p-3 dark:border-gray-600 dark:bg-gray-700"
                                    >
                                        <div class="mb-2 flex items-center justify-between">
                                            <h3 class="text-xs font-semibold text-gray-700 dark:text-white">Service #{{ index + 1 }}</h3>
                                            <button
                                                type="button"
                                                @click="removeService(index)"
                                                class="text-red-600 hover:text-red-700 dark:text-red-400"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button>
                                        </div>

                                        <div class="grid grid-cols-1 gap-4 md:grid-cols-5">
                                            <!-- Icon Selector -->
                                            <div class="col-span-1">
                                                <label class="block text-xs font-medium text-gray-700 dark:text-white">Icon</label>
                                                <div class="mt-0.5 flex items-center gap-1">
                                                    <button
                                                        type="button"
                                                        @click="openIconModal(index)"
                                                        class="flex-1 rounded-md border border-gray-300 bg-white px-2 py-1 text-xs text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700"
                                                    >
                                                        <span v-if="service.icon" class="line-clamp-1 truncate text-xs">{{
                                                            service.icon.split('/').pop()
                                                        }}</span>
                                                        <span v-else>Select Icon</span>
                                                    </button>
                                                    <button
                                                        v-if="service.icon"
                                                        type="button"
                                                        @click="clearIcon(index)"
                                                        class="rounded-md bg-red-100 px-2 py-1 text-red-700 hover:bg-red-200 dark:bg-red-900 dark:text-red-300"
                                                    >
                                                        <XCircle class="h-4 w-4" />
                                                    </button>
                                                </div>
                                                <div v-if="form.errors[`services_offered.${index}.icon`]" class="mt-1 text-sm text-red-600">
                                                    {{ form.errors[`services_offered.${index}.icon`] }}
                                                </div>
                                            </div>

                                            <!-- Service Name -->
                                            <div class="md:col-span-2">
                                                <label class="block text-xs font-medium text-gray-700 dark:text-white">Service Name</label>
                                                <input
                                                    v-model="service.service_name"
                                                    type="text"
                                                    class="mt-0.5 block w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-xs text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                                                />
                                                <div v-if="form.errors[`services_offered.${index}.service_name`]" class="mt-1 text-sm text-red-600">
                                                    {{ form.errors[`services_offered.${index}.service_name`] }}
                                                </div>
                                            </div>

                                            <!-- Description -->
                                            <div class="md:col-span-2">
                                                <label class="block text-xs font-medium text-gray-700 dark:text-white">Description</label>
                                                <input
                                                    v-model="service.description"
                                                    type="text"
                                                    class="mt-0.5 block w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-xs text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                                                />
                                                <div v-if="form.errors[`services_offered.${index}.description`]" class="mt-1 text-sm text-red-600">
                                                    {{ form.errors[`services_offered.${index}.description`] }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Organization Section -->
                            <div class="mt-8 border-t border-gray-200 pt-8 dark:border-gray-700">
                                <div class="mb-6 flex items-center justify-between">
                                    <h2 class="text-2xl font-bold text-gray-700 dark:text-white">Organization</h2>
                                    <button
                                        type="button"
                                        @click="addOrganization"
                                        class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none dark:hover:bg-indigo-500"
                                    >
                                        <Plus class="mr-2 -ml-1 h-4 w-4" />
                                        Add Personnel
                                    </button>
                                </div>

                                <div
                                    v-if="form.organization.length === 0"
                                    class="rounded-lg border border-dashed border-gray-300 p-6 text-center text-gray-500 dark:border-gray-600"
                                >
                                    No personnel added yet. Click "Add Personnel" to get started.
                                </div>

                                <div v-else class="space-y-4">
                                    <div
                                        v-for="(org, index) in form.organization"
                                        :key="`org-${index}`"
                                        class="rounded-lg border border-gray-300 bg-gray-50 p-3 dark:border-gray-600 dark:bg-gray-700"
                                    >
                                        <div class="mb-2 flex items-center justify-between">
                                            <h3 class="text-xs font-semibold text-gray-700 dark:text-white">Personnel #{{ index + 1 }}</h3>
                                            <button
                                                type="button"
                                                @click="removeOrganization(index)"
                                                class="text-red-600 hover:text-red-700 dark:text-red-400"
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </button>
                                        </div>

                                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                            <!-- Name -->
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 dark:text-white">Name</label>
                                                <input
                                                    v-model="org.name"
                                                    type="text"
                                                    class="mt-0.5 block w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-xs text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                                                />
                                                <div v-if="form.errors[`organization.${index}.name`]" class="mt-1 text-sm text-red-600">
                                                    {{ form.errors[`organization.${index}.name`] }}
                                                </div>
                                            </div>

                                            <!-- Position -->
                                            <div class="md:col-span-2">
                                                <label class="block text-xs font-medium text-gray-700 dark:text-white">Position</label>
                                                <input
                                                    v-model="org.position"
                                                    type="text"
                                                    class="mt-0.5 block w-full rounded-md border border-gray-300 bg-white px-2 py-1 text-xs text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                                                />
                                                <div v-if="form.errors[`organization.${index}.position`]" class="mt-1 text-sm text-red-600">
                                                    {{ form.errors[`organization.${index}.position`] }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Publishing Section -->
                            <div class="mt-8 border-t border-gray-200 pt-8 dark:border-gray-700">
                                <h2 class="mb-6 text-2xl font-bold text-gray-700 dark:text-white">Publishing</h2>
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <!-- Status -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-white">Status *</label>
                                        <select
                                            v-model="form.status"
                                            required
                                            class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                                        >
                                            <option value="draft">Draft</option>
                                            <option value="published">Published</option>
                                            <option value="archived">Archived</option>
                                        </select>
                                        <div v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</div>
                                    </div>

                                    <!-- Published At -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-white">Published Date</label>
                                        <input
                                            v-model="form.published_at"
                                            type="datetime-local"
                                            class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                                        />
                                        <div v-if="form.errors.published_at" class="mt-1 text-sm text-red-600">{{ form.errors.published_at }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="mt-8 flex justify-end space-x-3 border-t border-gray-200 pt-8 dark:border-gray-700">
                                <Link
                                    href="/admin/pages"
                                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                                >
                                    Cancel
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none disabled:opacity-50 dark:hover:bg-indigo-500"
                                >
                                    Update Page
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Icon Selection Modal -->
        <div v-if="showIconModal" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-black/30 backdrop-blur-sm transition-opacity"></div>

            <div class="fixed inset-0 z-50 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div
                        class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-xl dark:bg-gray-800"
                    >
                        <!-- Modal Header -->
                        <div class="border-b border-gray-200 bg-white px-4 py-3 sm:px-6 dark:border-gray-700 dark:bg-gray-900">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white" id="modal-title">Select Icon</h3>
                            <button
                                type="button"
                                class="absolute top-0 right-0 mt-4 mr-4 text-gray-400 hover:text-gray-500 dark:text-gray-500 dark:hover:text-gray-400"
                                @click="showIconModal = false"
                            >
                                <XCircle class="h-6 w-6" />
                            </button>
                        </div>

                        <!-- Modal Body -->
                        <div class="bg-white p-4 sm:p-6 sm:pb-4 dark:bg-gray-800">
                            <!-- Search Bar -->
                            <div
                                class="mb-4 flex items-center rounded-md border border-gray-300 bg-white p-2 shadow-sm dark:border-gray-600 dark:bg-gray-700"
                            >
                                <Search class="h-5 w-5 text-gray-400 dark:text-gray-500" />
                                <input
                                    v-model="iconSearch"
                                    type="text"
                                    placeholder="Search icons..."
                                    class="w-full border-none p-0 focus:ring-0 dark:bg-gray-700 dark:text-white"
                                />
                            </div>

                            <!-- Icon List (Scrollable) -->
                            <div
                                v-if="filteredIcons.length > 0"
                                class="grid max-h-96 grid-cols-5 gap-4 overflow-y-auto rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900"
                            >
                                <div
                                    v-for="icon in filteredIcons"
                                    :key="icon"
                                    @click="selectIcon(icon)"
                                    class="flex cursor-pointer flex-col items-center justify-center rounded-md border border-gray-300 bg-white p-3 shadow-sm transition-shadow hover:shadow-lg dark:border-gray-600 dark:bg-gray-600"
                                >
                                    <img :src="icon" :alt="icon" class="h-8 w-8" />
                                    <span class="mt-1 truncate text-xs text-gray-600 dark:text-gray-300">
                                        {{ icon.split('/').pop() }}
                                    </span>
                                </div>
                            </div>
                            <div v-else class="py-10 text-center text-gray-500">
                                No icons found in your `public/icons` directory, or no search results.
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 dark:bg-gray-900">
                            <button
                                type="button"
                                class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                                @click="showIconModal = false"
                            >
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
