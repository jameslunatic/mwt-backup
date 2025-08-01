<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { 
    ArrowLeft, 
    Save, 
    User, 
    Building2, 
    Calendar,
    Camera,
    FileText,
    MapPin
} from 'lucide-vue-next';

const official = usePage().props.official as any;
const departments = usePage().props.departments as any;

const form = useForm({
    name: official.name,
    position: official.position,
    department_id: official.department_id || '',
    photo: official.photo || '',
    bio: official.bio || '',
    order: official.order || 0,
});

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'People Management', href: '/admin/officials' },
    { title: 'Edit Person', href: '#' },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <div class="flex items-center justify-between py-4">
                <div class="flex items-center gap-4">
                    <Link 
                        href="/admin/officials" 
                        class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Officials
                    </Link>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Person</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Update information for {{ official.name }}</p>
                    </div>
                </div>
            </div>
        </template>

        <form @submit.prevent="form.patch(`/admin/officials/${official.id}`)" class="mx-auto max-w-4xl space-y-6">
            <!-- Basic Information -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-6 flex items-center gap-3">
                    <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900">
                        <User class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Basic Information</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Personal details and contact information</p>
                    </div>
                </div>
                
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="Enter full name"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                        <div v-if="form.errors.name" class="text-sm text-red-600">
                            {{ form.errors.name }}
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label for="position" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Position <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="position"
                            v-model="form.position"
                            type="text"
                            required
                            placeholder="e.g., Mayor, Councilor, Department Head"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                        <div v-if="form.errors.position" class="text-sm text-red-600">
                            {{ form.errors.position }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Department Assignment -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-6 flex items-center gap-3">
                    <div class="rounded-lg bg-green-100 p-2 dark:bg-green-900">
                        <Building2 class="h-5 w-5 text-green-600 dark:text-green-400" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Department Assignment</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Assign to a specific department or leave unassigned</p>
                    </div>
                </div>
                
                <div class="space-y-2">
                    <label for="department_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Department
                    </label>
                    <select
                        id="department_id"
                        v-model="form.department_id"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    >
                        <option value="">No Department</option>
                        <option
                            v-for="department in departments"
                            :key="department.id"
                            :value="department.id"
                        >
                            {{ department.name }}
                        </option>
                    </select>
                    <div v-if="form.errors.department_id" class="text-sm text-red-600">
                        {{ form.errors.department_id }}
                    </div>
                </div>
            </div>

            <!-- Photo and Bio -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-6 flex items-center gap-3">
                    <div class="rounded-lg bg-purple-100 p-2 dark:bg-purple-900">
                        <Camera class="h-5 w-5 text-purple-600 dark:text-purple-400" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Photo & Biography</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Add a photo and brief biography</p>
                    </div>
                </div>
                
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="photo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Photo URL
                        </label>
                        <input
                            id="photo"
                            v-model="form.photo"
                            type="url"
                            placeholder="https://example.com/photo.jpg"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                        <p class="text-xs text-gray-500 dark:text-gray-400">Enter a URL to the person's photo</p>
                        <div v-if="form.errors.photo" class="text-sm text-red-600">
                            {{ form.errors.photo }}
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label for="order" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Display Order
                        </label>
                        <input
                            id="order"
                            v-model="form.order"
                            type="number"
                            min="0"
                            placeholder="0"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                        <p class="text-xs text-gray-500 dark:text-gray-400">Lower numbers appear first</p>
                        <div v-if="form.errors.order" class="text-sm text-red-600">
                            {{ form.errors.order }}
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 space-y-2">
                    <label for="bio" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Biography
                    </label>
                    <textarea
                        id="bio"
                        v-model="form.bio"
                        rows="4"
                        placeholder="Enter a brief biography or description of the person's role and responsibilities..."
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                    ></textarea>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Provide a brief description of the person's role, experience, or achievements</p>
                    <div v-if="form.errors.bio" class="text-sm text-red-600">
                        {{ form.errors.bio }}
                    </div>
                </div>
            </div>

            <!-- Submit Actions -->
            <div class="flex justify-end gap-3">
                <Link
                    href="/admin/officials"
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
                    {{ form.processing ? 'Updating...' : 'Update Person' }}
                </button>
            </div>
        </form>
    </AppLayout>
</template>
