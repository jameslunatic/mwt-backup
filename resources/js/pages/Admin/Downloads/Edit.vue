<script setup lang="ts">
import CreatableMultiSelect from '@/components/CreatableMultiSelect.vue';
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ImageIcon, Trash2, Undo2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const page = usePage();
const download = page.props.download as any;
const categories = (page.props.categories || []) as { id: number; name: string }[];
const tags = (page.props.tags || []) as { id: number; name: string }[];
const availableIcons = (page.props.availableIcons || []) as string[];

const hasExistingFile = download.file && download.file.original_name && download.file.path;

// Utility to format ISO date string for datetime-local input
const formatForInput = (isoString: string | null): string => {
    if (!isoString) {
        return '';
    }
    return isoString?.substring(0, 16);
};

const form = useForm({
    title: download.title,
    slug: download.slug,
    description: download.description,
    excerpt: download.excerpt,
    attached_file: null as File | null,
    file: download.file,
    published_at: formatForInput(download.published_at),
    status: download.status,
    icon_path: download.icon_path || '',
    // taxonomy
    category_ids: (download.categories || []).map((c: any) => c.id) as number[],
    tag_ids: (download.tags || []).map((t: any) => t.id) as number[],
    category_names: [] as string[],
    tag_names: [] as string[],
});

// Icon Modal State and Logic
const showIconModal = ref(false);
const iconSearch = ref('');

const filteredIcons = computed(() => {
    if (!iconSearch.value) {
        return availableIcons;
    }
    const searchTerm = iconSearch.value.toLowerCase();
    return availableIcons.filter((icon) => icon.toLowerCase().includes(searchTerm));
});

const selectIcon = (iconPath: string) => {
    form.icon_path = iconPath;
    showIconModal.value = false;
};

const clearIcon = () => {
    form.icon_path = '';
};

const submitForm = () => {
    console.log('Form Data before POST:', form.data());

    form.transform((data) => ({
        ...data,
        _method: 'patch',
        //slug: data.slug || download.slug,
    })).post(`/admin/downloads/${download.id}`, {
        onError: (errors) => {
            console.error('Inertia Form Submission Errors:', errors);
        },
        onSuccess: () => {
            console.log('Form submission successful!');
        },
        onFinish: () => {
            console.log('Form submission finished.');
        },
    });
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Downloads', href: '/admin/downloads' },
            { title: 'Edit download', href: `/admin/downloads/${download.id}/edit` },
        ]"
    >
        <PageHeader title="Edit Download" subtitle="Update download entry details">
            <template #actions>
                <Link
                    href="/admin/downloads"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Downloads
                </Link>
            </template>
        </PageHeader>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submitForm">
                            <h1 class="pb-6 text-3xl font-bold text-gray-700 dark:text-white">Download Details</h1>
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-white">Title</label>
                                    <input
                                        v-model="form.title"
                                        type="text"
                                        id="title"
                                        placeholder="Name of service on form"
                                        class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                        required
                                    />
                                    <div v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</div>
                                </div>
                                <div>
                                    <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-white">Published At</label>
                                    <input
                                        v-model="form.published_at"
                                        type="datetime-local"
                                        id="published_at"
                                        class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    />
                                    <div v-if="form.errors.published_at" class="mt-1 text-sm text-red-600">{{ form.errors.published_at }}</div>
                                </div>

                                <!-- Icon Path  -->
                                <div>
                                    <label for="icon_path" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300"
                                        >Icon (Optional)</label
                                    >
                                    <div class="flex">
                                        <div
                                            class="flex h-10 flex-1 items-center rounded-l-md border border-gray-300 bg-white p-2 text-sm text-gray-900 shadow-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        >
                                            <template v-if="form.icon_path">
                                                <img
                                                    :src="form.icon_path"
                                                    class="mr-2 h-6 w-6 flex-shrink-0"
                                                    :alt="form.icon_path.split('/').pop()"
                                                    onerror="this.onerror=null;this.src='https://placehold.co/24x24/ef4444/ffffff?text=X';"
                                                />
                                                <span class="truncate">{{ form.icon_path.split('/').pop() }}</span>
                                            </template>
                                            <span v-else class="text-gray-500 dark:text-gray-400">No icon selected</span>
                                        </div>

                                        <button
                                            type="button"
                                            @click="showIconModal = true"
                                            class="rounded-r-md border border-l-0 border-gray-300 bg-gray-50 px-4 py-2 text-gray-700 transition-colors hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:hover:bg-gray-500"
                                            title="Select Icon"
                                        >
                                            <ImageIcon class="h-5 w-5" />
                                        </button>
                                        <button
                                            v-if="form.icon_path"
                                            type="button"
                                            @click="clearIcon"
                                            class="rounded-r-md border border-l-0 border-gray-300 bg-red-100 px-4 py-2 text-red-600 transition-colors hover:bg-red-200 dark:border-gray-600 dark:bg-red-700 dark:text-white dark:hover:bg-red-600"
                                            title="Clear Icon"
                                        >
                                            <Trash2 class="h-5 w-5" />
                                        </button>
                                    </div>
                                    <input type="hidden" v-model="form.icon_path" />
                                    <div v-if="form.errors.icon_path" class="mt-1 text-sm text-red-600">{{ form.errors.icon_path }}</div>
                                </div>

                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-white">Status</label>
                                    <select
                                        v-model="form.status"
                                        id="status"
                                        class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    >
                                        <option value="draft">Draft</option>
                                        <option value="published">Published</option>
                                        <option value="archived">Archived</option>
                                    </select>
                                    <div v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</div>
                                </div>
                                <div>
                                    <label for="attached_file" class="block text-sm font-medium text-gray-700 dark:text-white">Attached File</label>

                                    <input
                                        type="file"
                                        @input="form.attached_file = ($event.target as HTMLInputElement).files?.[0]"
                                        id="attached_file"
                                        class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    />
                                    <p v-if="hasExistingFile && !form.attached_file" class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        Upload a new file above to replace the current one.
                                    </p>
                                    <div v-if="hasExistingFile && !form.attached_file" class="mt-1 mb-2 text-sm text-gray-500 dark:text-gray-400">
                                        Current File:
                                        <a :href="`/storage/${download.file.path}`" target="_blank" class="text-blue-600 hover:underline">
                                            {{ download.file.original_name }}
                                            ({{ (download.file.size / 1024 / 1024)?.toFixed(2) }} MB)
                                        </a>
                                    </div>
                                    <div v-else-if="form.errors.attached_file" class="mt-1 text-sm text-red-600">{{ form.errors.attached_file }}</div>
                                </div>

                                <!-- Excerpt -->
                                <div>
                                    <label for="excerpt" class="block text-sm font-medium text-gray-700 dark:text-white">Excerpt</label>
                                    <input
                                        v-model="form.excerpt"
                                        type="text"
                                        id="excerpt"
                                        placeholder="Short description that displays on home page"
                                        class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                        required
                                    />
                                    <div v-if="form.errors.excerpt" class="mt-1 text-sm text-red-600">{{ form.errors.excerpt }}</div>
                                </div>
                            </div>

                            <div class="mt-6">
                                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-white">Description</label>
                                <textarea
                                    v-model="form.description"
                                    id="description"
                                    class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    rows="3"
                                ></textarea>
                                <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
                            </div>

                            <span class="mx-auto my-10 block h-[1px] w-full max-w-[100%] bg-gray-200 text-center dark:bg-gray-700"></span>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <CreatableMultiSelect
                                        :options="categories"
                                        label="Categories"
                                        placeholder="Search or create categories..."
                                        color="blue"
                                        v-model:ids="form.category_ids"
                                        v-model:names="form.category_names"
                                    />
                                    <div v-if="form.errors.category_ids" class="mt-1 text-sm text-red-600">{{ form.errors.category_ids }}</div>
                                    <div v-if="form.errors.category_names" class="mt-1 text-sm text-red-600">{{ form.errors.category_names }}</div>
                                </div>
                                <div>
                                    <CreatableMultiSelect
                                        :options="tags"
                                        label="Tags"
                                        placeholder="Search or create tags..."
                                        color="purple"
                                        v-model:ids="form.tag_ids"
                                        v-model:names="form.tag_names"
                                    />
                                    <div v-if="form.errors.tag_ids" class="mt-1 text-sm text-red-600">{{ form.errors.tag_ids }}</div>
                                    <div v-if="form.errors.tag_names" class="mt-1 text-sm text-red-600">{{ form.errors.tag_names }}</div>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center justify-end space-x-3">
                                <Link
                                    href="/admin/downloads"
                                    class="inline-flex items-center rounded-md border border-transparent bg-gray-300 px-4 py-2 text-xs font-semibold tracking-widest text-gray-700 uppercase transition duration-150 ease-in-out hover:bg-gray-400 focus:bg-gray-400 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 focus:outline-none active:bg-gray-500"
                                >
                                    Cancel
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out hover:bg-blue-700 focus:bg-blue-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none active:bg-blue-900"
                                >
                                    Update Download
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>

    <!-- Icon Modal -->
    <div v-if="showIconModal" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-black/30 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div
                    class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-xl dark:bg-gray-800"
                >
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

                    <div class="bg-white p-4 sm:p-6 sm:pb-4 dark:bg-gray-800">
                        <div
                            class="mb-4 flex items-center rounded-md border border-gray-300 bg-white p-2 shadow-sm dark:border-gray-600 dark:bg-gray-700"
                        >
                            <Search class="h-5 w-5 text-gray-400 dark:text-gray-500" />
                            <input
                                type="text"
                                v-model="iconSearch"
                                placeholder="Search icons..."
                                class="w-full border-none p-0 focus:ring-0 dark:bg-gray-700 dark:text-white"
                            />
                        </div>

                        <div
                            v-if="filteredIcons.length > 0"
                            class="grid max-h-96 grid-cols-5 gap-4 overflow-y-auto rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900"
                        >
                            <div
                                v-for="(iconPath, index) in filteredIcons"
                                :key="index"
                                @click="selectIcon(iconPath)"
                                class="flex cursor-pointer flex-col items-center justify-center rounded-md border border-gray-300 bg-white p-3 shadow-sm transition-shadow hover:shadow-lg dark:border-gray-600 dark:bg-gray-600"
                            >
                                <img
                                    :src="iconPath"
                                    :alt="iconPath.split('/').pop()"
                                    class="h-10 w-10 object-contain"
                                    onerror="this.onerror=null; this.src='https://placehold.co/40x40/DDDDDD/333333?text=N/A';"
                                />
                                <span class="mt-2 h-8 text-[10px] leading-tight text-gray-700 dark:text-gray-300">{{
                                    iconPath.split('/').pop()
                                }}</span>
                            </div>
                        </div>
                        <div v-else class="py-10 text-center text-gray-500">
                            No icons found in your `public/icons` directory, or no search results.
                        </div>
                    </div>

                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 dark:bg-gray-900">
                        <button
                            type="button"
                            class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                            @click="showIconModal = false"
                        >
                            Close
                        </button>
                        <button
                            v-if="form.icon_path"
                            type="button"
                            class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-red-100 px-4 py-2 text-base font-medium text-red-700 shadow-sm transition-colors hover:bg-red-200 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                            @click="
                                clearIcon();
                                showIconModal = false;
                            "
                        >
                            Clear Selection
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
