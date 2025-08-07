<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { 
    ArrowLeft, 
    Save, 
    Building2, 
    FileText,
    Mail,
    Phone,
    Image
} from 'lucide-vue-next';
import PhotoInput from '@/components/PhotoInput.vue';

const department = usePage().props.department as any;
const officials = usePage().props.officials as any;

const form = useForm({
    name: department.name || '',
    slug: department.slug || '',
    logo: department.logo || '',
    description: department.description || '',
    head_id: department.head_id || '',
    contact_email: department.contact_email || '',
    contact_phone: department.contact_phone || '',
});

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Department Management', href: '/admin/departments' },
    { title: 'Edit Department', href: '#' },
];

// Auto-generate slug from name
function generateSlug() {
    if (form.name && !form.slug) {
        form.slug = form.name
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }
}
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <div class="flex items-center justify-between py-4">
                <div class="flex items-center gap-4">
                    <Link 
                        href="/admin/departments" 
                        class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Departments
                    </Link>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Department</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Update information for {{ department.name }}</p>
                    </div>
                </div>
            </div>
        </template>

        <form @submit.prevent="form.patch(`/admin/departments/${department.id}`)" class="mx-auto max-w-4xl space-y-6">
            <!-- Basic Information -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-6 flex items-center gap-3">
                    <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900">
                        <Building2 class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Basic Information</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Department name and identification details</p>
                    </div>
                </div>
                
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Department Name <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="e.g., Public Works, Finance, Planning"
                            @input="generateSlug"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                        <div v-if="form.errors.name" class="text-sm text-red-600">
                            {{ form.errors.name }}
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            URL Slug <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="slug"
                            v-model="form.slug"
                            type="text"
                            required
                            placeholder="e.g., public-works, finance"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                        <p class="text-xs text-gray-500 dark:text-gray-400">Auto-generated from name, but can be customized</p>
                        <div v-if="form.errors.slug" class="text-sm text-red-600">
                            {{ form.errors.slug }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Department Logo -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-6 flex items-center gap-3">
                    <div class="rounded-lg bg-purple-100 p-2 dark:bg-purple-900">
                        <Image class="h-5 w-5 text-purple-600 dark:text-purple-400" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Department Logo</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Upload a logo or image for the department</p>
                    </div>
                </div>
                
                <PhotoInput
                    v-model="form.logo"
                    :label="department.logo ? 'Replace Department Logo' : 'Department Logo'"
                    placeholder="Enter logo URL, upload, or paste from clipboard"
                    :error="form.errors.logo"
                    aspect-ratio="1/1"
                    accept="image/png,image/jpeg,image/webp,image/svg+xml"
                    :required="false"
                    help-text="Recommended size: 400x400px (1:1 aspect ratio). SVG, PNG, JPG, or WebP"
                    @error="(message) => { form.errors.logo = message }"
                />
                <p v-if="department.logo" class="mt-1 text-xs text-gray-500 dark:text-gray-400">Upload a new logo to replace the current one</p>
            </div>

            <!-- Department Head Assignment -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-6 flex items-center gap-3">
                    <div class="rounded-lg bg-indigo-100 p-2 dark:bg-indigo-900">
                        <Building2 class="h-5 w-5 text-indigo-600 dark:text-indigo-400" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Department Head</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Assign a department head from existing officials</p>
                    </div>
                </div>
                
                <div class="space-y-2">
                    <label for="head_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Department Head
                    </label>
                    <select
                        id="head_id"
                        v-model="form.head_id"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    >
                        <option value="">No Head Assigned</option>
                        <option
                            v-for="official in officials"
                            :key="official.id"
                            :value="official.id"
                        >
                            {{ official.name }} - {{ official.position }}
                        </option>
                    </select>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Select an official to serve as department head</p>
                    <div v-if="form.errors.head_id" class="text-sm text-red-600">
                        {{ form.errors.head_id }}
                    </div>
                </div>
            </div>

            <!-- Department Details -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-6 flex items-center gap-3">
                    <div class="rounded-lg bg-green-100 p-2 dark:bg-green-900">
                        <FileText class="h-5 w-5 text-green-600 dark:text-green-400" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Department Details</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Description and additional information</p>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div class="space-y-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Description
                        </label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="4"
                            placeholder="Describe the department's responsibilities, services, and mission..."
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        ></textarea>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Provide a brief description of the department's role and responsibilities</p>
                        <div v-if="form.errors.description" class="text-sm text-red-600">
                            {{ form.errors.description }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-6 flex items-center gap-3">
                    <div class="rounded-lg bg-orange-100 p-2 dark:bg-orange-900">
                        <Mail class="h-5 w-5 text-orange-600 dark:text-orange-400" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Contact Information</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Department contact details for public inquiries</p>
                    </div>
                </div>
                
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="contact_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Contact Email
                        </label>
                        <input
                            id="contact_email"
                            v-model="form.contact_email"
                            type="email"
                            placeholder="department@municipality.gov"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                        <div v-if="form.errors.contact_email" class="text-sm text-red-600">
                            {{ form.errors.contact_email }}
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label for="contact_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Contact Phone
                        </label>
                        <input
                            id="contact_phone"
                            v-model="form.contact_phone"
                            type="tel"
                            placeholder="(555) 123-4567"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                        <div v-if="form.errors.contact_phone" class="text-sm text-red-600">
                            {{ form.errors.contact_phone }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Actions -->
            <div class="flex justify-end gap-3">
                <Link
                    href="/admin/departments"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-6 py-3 text-gray-700 transition-all hover:bg-gray-50 hover:shadow-lg dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    Cancel
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-white transition-all hover:bg-blue-700 hover:shadow-lg disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Save class="h-4 w-4" />
                    {{ form.processing ? 'Updating...' : 'Update Department' }}
                </button>
            </div>
        </form>
    </AppLayout>
</template>
