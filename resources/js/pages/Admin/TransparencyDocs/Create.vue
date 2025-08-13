<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

interface Breadcrumb {
    title: string;
    href: string;
}

interface FormData {
    title: string;
    slug: string;
    description: string;
    file: File | null;
    category: string;
    published_at: string;
    status: string;
    tags: string[];
    [key: string]: any; // Index signature for dynamic access
}

// Define breadcrumbs
const breadcrumbs: Breadcrumb[] = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Transparency', href: route('admin.transparencydocs.index') },
    { title: 'Documents', href: route('admin.transparencydocs.index') },
    { title: 'Create', href: '#' },
];

// Form handling with proper typing
const form = useForm({
    title: '',
    slug: '',
    description: '',
    file: null as File | null,
    category: '',
    published_at: new Date().toISOString().split('T')[0],
    status: 'draft',
    tags: [] as string[],
}) as unknown as {
    [K in keyof FormData]: any;
} & { post: (url: string, options?: any) => void } & { errors: Record<string, string> };

const newTag = ref('');

const addTag = (): void => {
    if (newTag.value.trim() === '') return;
    
    const tag = newTag.value.trim();
    if (!form.tags) {
        form.tags = [];
    }
    
    if (!form.tags.includes(tag)) {
        form.tags = [...form.tags, tag];
    }
    
    newTag.value = '';
};

const removeTag = (index: number): void => {
    if (!form.tags) return;
    form.tags = form.tags.filter((_item: string, i: number) => i !== index);
};

const handleFileChange = (event: Event): void => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        form.file = target.files[0];
    }
};

const getFileExtension = (filename: string): string => {
    return filename.split('.').pop()?.toLowerCase() || '';
};

const getFileType = (filename: string): string => {
    const ext = getFileExtension(filename);
    const docTypes = ['doc', 'docx', 'odt'];
    const pdfTypes = ['pdf'];
    const sheetTypes = ['xls', 'xlsx', 'csv', 'ods'];
    const imageTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (pdfTypes.includes(ext)) return 'pdf';
    if (docTypes.includes(ext)) return 'document';
    if (sheetTypes.includes(ext)) return 'spreadsheet';
    if (imageTypes.includes(ext)) return 'image';
    return 'file';
};

// Helper function to safely access form data
const formData = form as unknown as FormData;

// Auto-generate slug from title
watch(() => formData.title, (newTitle: string) => {
    if (newTitle && !formData.slug) {
        formData.slug = newTitle
            .toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }
});
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <div class="flex items-center justify-between">
<<<<<<< HEAD:resources/js/pages/Admin/TransparencyDocs/Create.vue
                <h1 class="text-xl font-bold">Add Transparency Document</h1>
                <Link href="/admin/transparencydocs" class="text-blue-600 hover:underline">Back to Transparency Docs</Link>
            </div>
        </template>
        <form @submit.prevent="form.post('/admin/transparencydocs')" class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow">
            <div>
                <label class="mb-1 block font-semibold">Title</label>
                <input v-model="form.title" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Slug</label>
                <input v-model="form.slug" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.slug" class="text-sm text-red-600">{{ form.errors.slug }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Description</label>
                <textarea v-model="form.description" class="w-full rounded border px-3 py-2" rows="3"></textarea>
                <div v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">File URL</label>
                <input v-model="form.file" type="text" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.file" class="text-sm text-red-600">{{ form.errors.file }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Published At</label>
                <input v-model="form.published_at" type="datetime-local" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.published_at" class="text-sm text-red-600">{{ form.errors.published_at }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Status</label>
                <select v-model="form.status" class="w-full rounded border px-3 py-2">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="archived">Archived</option>
                </select>
                <div v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</div>
            </div>
            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                >
                    Create
                </button>
            </div>
        </form>
=======
                <div>
                    <h2 class="text-2xl font-semibold text-gray-900">Add New Document</h2>
                    <p class="mt-1 text-sm text-gray-600">Create a new transparency document</p>
                </div>
                <Link 
                    :href="route('admin.transparencydocs.index')" 
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Back to Documents
                </Link>
            </div>
        </template>

        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <form @submit.prevent="form.post(route('admin.transparencydocs.store'))" class="space-y-6">
                <div class="bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <!-- Title -->
                        <div class="mb-6">
                            <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                            <input
                                id="title"
                                v-model="formData.title"
                                type="text"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                            />
                            <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</p>
                        </div>

                        <!-- Slug -->
                        <div class="mb-6">
                            <label for="slug" class="block text-sm font-medium text-gray-700">Slug</label>
                            <input
                                id="slug"
                                v-model="formData.slug"
                                type="text"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                            />
                            <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</p>
                        </div>

                        <!-- Description -->
                        <div class="mb-6">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea
                                id="description"
                                v-model="formData.description"
                                rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                            ></textarea>
                            <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p>
                        </div>

                        <!-- File Upload -->
                        <div class="mb-6">
                            <label for="file" class="block text-sm font-medium text-gray-700">Document File</label>
                            <div class="mt-1">
                                <div class="flex items-center">
                                    <input
                                        id="file"
                                        type="file"
                                        @change="handleFileChange"
                                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.odt,.ods,.odp"
                                    />
                                </div>
                                <p class="mt-2 text-sm text-gray-500">
                                    Upload a document (PDF, Word, Excel, etc.) up to 10MB
                                </p>
                                <p v-if="form.errors.file" class="mt-1 text-sm text-red-600">{{ form.errors.file }}</p>
                                
                                <!-- File Preview -->
                                <div v-if="formData.file" class="mt-4 p-3 border rounded-md bg-gray-50">
                                    <p class="text-sm font-medium text-gray-700">Selected File:</p>
                                    <div class="mt-2 flex items-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                            :class="{
                                                'bg-red-100 text-red-800': getFileType(formData.file.name) === 'pdf',
                                                'bg-blue-100 text-blue-800': getFileType(formData.file.name) === 'document',
                                                'bg-green-100 text-green-800': getFileType(formData.file.name) === 'image',
                                                'bg-purple-100 text-purple-800': getFileType(formData.file.name) === 'spreadsheet',
                                                'bg-gray-100 text-gray-800': getFileType(formData.file.name) === 'file'
                                            }"
                                        >
                                            {{ getFileType(formData.file.name) }}
                                        </span>
                                        <span class="ml-2 text-sm text-gray-600 truncate">
                                            {{ formData.file.name }}
                                        </span>
                                        <span class="ml-2 text-xs text-gray-500">
                                            ({{ Math.round(formData.file.size / 1024) }} KB)
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tags -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tags</label>
                            <div class="flex gap-2">
                                <input
                                    v-model="newTag"
                                    type="text"
                                    @keydown.enter.prevent="addTag"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    placeholder="Add a tag and press Enter"
                                />
                                <button
                                    type="button"
                                    @click="addTag"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                >
                                    Add
                                </button>
                            </div>
                            
                            <div v-if="formData.tags && formData.tags.length > 0" class="mt-2 flex flex-wrap gap-2">
                                <span 
                                    v-for="(tag, index) in formData.tags" 
                                    :key="index" 
                                    class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-sm text-blue-700"
                                >
                                    {{ tag }}
                                    <button 
                                        type="button" 
                                        @click="removeTag(index)" 
                                        class="ml-1.5 text-blue-500 hover:text-blue-800"
                                    >
                                        &times;
                                    </button>
                                </span>
                            </div>
                            <p v-if="form.errors.tags" class="mt-1 text-sm text-red-600">{{ form.errors.tags }}</p>
                        </div>

                        <!-- Publish Date -->
                        <div class="mb-6">
                            <label for="published_at" class="block text-sm font-medium text-gray-700">Publish Date</label>
                            <input
                                id="published_at"
                                v-model="formData.published_at"
                                type="date"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                            />
                            <p v-if="form.errors.published_at" class="mt-1 text-sm text-red-600">{{ form.errors.published_at }}</p>
                        </div>

                        <!-- Status -->
                        <div class="mb-6">
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select
                                id="status"
                                v-model="formData.status"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                            >
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                            <p v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</p>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-end space-x-3 pt-4">
                            <Link 
                                :href="route('admin.transparencydocs.index')" 
                                class="rounded-md border border-gray-300 bg-white py-2 px-4 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                            >
                                Cancel
                            </Link>
                            <button
                                type="submit"
                                class="inline-flex justify-center rounded-md border border-transparent bg-blue-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50"
                                :disabled="form.processing"
                            >
                                {{ form.processing ? 'Saving...' : 'Save Document' }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7:resources/js/pages/Admin/Transparency/Create.vue
    </AppLayout>
</template>
