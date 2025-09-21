<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { Undo2, Upload, X } from 'lucide-vue-next';
import { ref } from 'vue';

const department = usePage().props.department as any;
const logoPreview = ref<string | null>(null);

// Initialize logo preview with current logo if it exists
if (department.logo) {
    logoPreview.value = department.logo_url || `/storage/${department.logo}`;
}

const form = useForm({
    name: department.name || '',
    acronym: department.acronym || '',
    description: department.description || '',
    contact_email: department.contact_email || '',
    contact_phone: department.contact_phone || '',
    status: department.status || 'active',
    // logo: null as File | null,
    logo: undefined as File | undefined, // ⬅ use undefined, not null
    remove_logo: false,
    _method: 'PUT' as const,
});

const handleLogoChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        const file = target.files[0];
        form.logo = file;

        // Create preview
        const reader = new FileReader();
        reader.onload = (e) => {
            logoPreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
};

const removeLogo = () => {
    form.logo = null;
    logoPreview.value = null;
    // Set the flag to indicate logo should be removed
    form.remove_logo = true;
    // Clear any existing logo URL
    if (department.logo_url) {
        department.logo_url = null;
    }
    // Clear the file input
    const fileInput = document.querySelector('input[type="file"]') as HTMLInputElement;
    if (fileInput) fileInput.value = '';
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Departments', href: '/admin/departments' },
            { title: 'Edit Department', href: `/admin/departments/${department.id}/edit` },
        ]"
    >
        <div class="mt-5 mb-5 flex items-center justify-between rounded-lg border px-6 py-10 shadow-lg">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold">Edit Department</h1>
                <p>Update department information</p>
            </div>
            <Link
                href="/admin/departments"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
            >
                <Undo2 class="mr-2 -ml-1 h-4 w-4" /> Back to Departments
            </Link>
        </div>

        <div class="w-full rounded-lg border p-6 py-10 shadow-lg">
            <!-- <form @submit.prevent="form.post(`/admin/departments/${department.id}`, {
                onSuccess: () => {
                    // Refresh the page to show updated data
                    window.location.reload();
                }
            })" class="space-y-6" enctype="multipart/form-data"> -->
            <form 
                @submit.prevent="form.transform(data => {
                    if (!data.logo) delete data.logo; // don’t send empty logo
                    return data;
                }).put(`/admin/departments/${department.id}`, {
                    preserveScroll: true,
                    onSuccess: () => {
                        // No reload needed – Inertia will update automatically
                    },
                })"
                class="space-y-6"
                enctype="multipart/form-data"
            >
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Department Name -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Department Name</label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="Enter department name"
                                required
                            />
                            <p v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p>
                        </div>

                        <!-- Acronym -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Acronym</label>
                            <input
                                v-model="form.acronym"
                                type="text"
                                class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="e.g., HR, IT, FIN"
                                required
                            />
                            <p v-if="form.errors.acronym" class="text-sm text-red-600">{{ form.errors.acronym }}</p>
                        </div>

                        <!-- Status -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                            <select
                                v-model="form.status"
                                class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            >
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            <p v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</p>
                        </div>

                        <!-- Contact Email -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Contact Email</label>
                            <input
                                v-model="form.contact_email"
                                type="email"
                                class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="department@example.com"
                            />
                            <p v-if="form.errors.contact_email" class="text-sm text-red-600">{{ form.errors.contact_email }}</p>
                        </div>

                        <!-- Contact Phone -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Contact Phone</label>
                            <input
                                v-model="form.contact_phone"
                                type="tel"
                                class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="+639123456789"
                            />
                            <p v-if="form.errors.contact_phone" class="text-sm text-red-600">{{ form.errors.contact_phone }}</p>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Logo Upload -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Department Logo</label>
                            <div class="mt-1 flex items-center">
                                <div v-if="logoPreview" class="relative">
                                    <img :src="logoPreview" alt="Logo preview" class="h-32 w-32 rounded-full object-cover" />
                                    <button
                                        type="button"
                                        @click="removeLogo"
                                        class="absolute -top-2 -right-2 rounded-full bg-red-500 p-1 text-white hover:bg-red-600"
                                        title="Remove logo"
                                    >
                                        <X class="h-4 w-4" />
                                    </button>
                                </div>
                                <div v-else class="flex flex-col items-center space-y-2">
                                    <div
                                        class="flex h-32 w-32 items-center justify-center rounded-full border-2 border-dashed border-gray-300 dark:border-gray-600"
                                    >
                                        <Upload class="h-8 w-8 text-gray-400" />
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <label
                                        class="cursor-pointer rounded-md bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                                    >
                                        <span>Change Logo</span>
                                        <input type="file" class="sr-only" accept="image/*" @change="handleLogoChange" />
                                    </label>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF up to 2MB</p>
                                </div>
                            </div>
                            <p v-if="form.errors.logo" class="mt-1 text-sm text-red-600">{{ form.errors.logo }}</p>
                        </div>

                        <!-- Description -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                            <textarea
                                v-model="form.description"
                                rows="4"
                                class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                placeholder="Write a short description about the department..."
                            ></textarea>
                            <p v-if="form.errors.description" class="text-sm text-red-600">{{ form.errors.description }}</p>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end space-x-3 pt-4">
                    <Link
                        :href="`/admin/departments/${department.id}`"
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                    >
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none disabled:opacity-50"
                    >
                        <span v-if="form.processing" class="mr-2 h-4 w-4 animate-spin">↻</span>
                        {{ form.processing ? 'Updating...' : 'Update Department' }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
