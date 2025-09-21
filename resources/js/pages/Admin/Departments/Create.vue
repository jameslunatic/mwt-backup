<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { Undo2, Upload } from 'lucide-vue-next';
import { ref } from 'vue';

const logoPreview = ref<string | null>(null);

const form = useForm({
    name: '',
    acronym: '',
    description: '',
    contact_email: '',
    contact_phone: '',
    status: 'active', // Default status
    logo: null as File | null,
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
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Departments', href: '/admin/departments' },
            { title: 'Add Department', href: '/admin/departments/create' },
        ]"
    >
        <div
            class="mt-5 mb-5 flex items-center justify-between rounded-lg border border-gray-200 bg-white px-6 py-10 shadow-lg dark:border-gray-700 dark:bg-gray-800"
        >
            <div class="flex flex-col">
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">Create New Department</h1>
                <p class="text-gray-600 dark:text-gray-400">Add a new department to the system</p>
            </div>
            <Link
                href="/admin/departments"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-700 dark:hover:bg-blue-600"
            >
                <Undo2 class="mr-2 -ml-1 h-4 w-4" /> Back to Departments
            </Link>
        </div>

        <div
            class="mx-auto w-full max-w-6xl overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800"
        >
            <form @submit.prevent="form.post('/admin/departments')" class="space-y-6 p-6" enctype="multipart/form-data">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Department Name -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Department Name</label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Enter department name"
                                required
                            />
                            <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                        </div>

                        <!-- Acronym -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Acronym</label>
                            <input
                                v-model="form.acronym"
                                type="text"
                                class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="e.g., HR, IT, FIN"
                                required
                            />
                            <p v-if="form.errors.acronym" class="mt-1 text-sm text-red-600">{{ form.errors.acronym }}</p>
                        </div>

                        <!-- Status -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                            <select
                                v-model="form.status"
                                class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                required
                            >
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            <p v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</p>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Logo Upload -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Department Logo</label>
                            <div class="mt-1 flex items-center">
                                <label
                                    class="flex cursor-pointer items-center rounded-md border border-dashed border-gray-300 px-4 py-6 text-center hover:border-gray-400 dark:border-gray-600 dark:hover:border-gray-500"
                                    :class="logoPreview ? 'w-full' : 'w-full'"
                                >
                                    <div class="w-full space-y-1 text-center">
                                        <Upload class="mx-auto h-8 w-8 text-gray-400" />
                                        <div class="flex text-sm text-gray-600 dark:text-gray-400">
                                            <label
                                                for="logo-upload"
                                                class="relative cursor-pointer rounded-md bg-white font-medium text-blue-600 focus-within:outline-none hover:text-blue-500 dark:bg-gray-800 dark:text-blue-500 dark:hover:text-blue-400"
                                            >
                                                <span>Upload a file</span>
                                                <input
                                                    id="logo-upload"
                                                    name="logo-upload"
                                                    type="file"
                                                    class="sr-only"
                                                    accept="image/*"
                                                    @change="handleLogoChange"
                                                />
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF up to 2MB</p>
                                    </div>
                                </label>
                            </div>

                            <!-- Logo Preview -->
                            <div v-if="logoPreview" class="mt-2">
                                <p class="mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Preview:</p>
                                <div class="relative inline-block">
                                    <img :src="logoPreview" class="h-24 w-24 rounded-md object-cover" alt="Logo preview" />
                                    <button
                                        type="button"
                                        @click="removeLogo"
                                        class="absolute -top-2 -right-2 rounded-full bg-red-500 p-1 text-white hover:bg-red-600"
                                        title="Remove logo"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path
                                                fill-rule="evenodd"
                                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <p v-if="form.errors.logo" class="mt-1 text-sm text-red-600">{{ form.errors.logo }}</p>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                    <textarea
                        v-model="form.description"
                        rows="4"
                        class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        placeholder="Write a short description about the department..."
                    ></textarea>
                    <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Contact Email -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Contact Email</label>
                        <input
                            v-model="form.contact_email"
                            type="email"
                            class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="department@example.com"
                        />
                        <p v-if="form.errors.contact_email" class="mt-1 text-sm text-red-600">{{ form.errors.contact_email }}</p>
                    </div>

                    <!-- Contact Phone -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Contact Phone</label>
                        <input
                            v-model="form.contact_phone"
                            type="tel"
                            class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="+639123456789"
                        />
                        <p v-if="form.errors.contact_phone" class="mt-1 text-sm text-red-600">{{ form.errors.contact_phone }}</p>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end border-t border-gray-200 pt-6 dark:border-gray-700">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none disabled:opacity-50 dark:bg-blue-700 dark:hover:bg-blue-600"
                    >
                        <span v-if="form.processing" class="mr-2 h-4 w-4 animate-spin">↻</span>
                        {{ form.processing ? 'Creating...' : 'Create Department' }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
