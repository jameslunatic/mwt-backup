<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { Undo2 } from 'lucide-vue-next';

const departments = usePage().props.departments as Array<{ id: number; name: string }>;

const form = useForm({
    name: '',
    position: '',
    department_id: departments?.[0]?.id ?? null,
    start_of_term: '',
    end_of_term: '',
    status: 'active',
    photo: null,
    bio: '',
});

function handlePhotoUpload(event) {
    const file = event.target.files[0]
    if (file) {
        form.photo = file // Store the file for form submission

        // Preview
        const reader = new FileReader()
        reader.onload = (e) => {
            photoPreview.value = e.target.result
        }
        reader.readAsDataURL(file)
    }
}
</script>

<template>
    <AppLayout :breadcrumbs="[{ title: 'Dashboard', href: '/admin' }, { title: 'Officials', href: '/admin/officials' }, { title: 'Create', href: '/admin/officials/create' }]">
        <div class="flex items-center justify-between px-6 py-10 border shadow-lg rounded-lg mt-5 mb-5">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold">Create New Officials</h1>
                <p class="">Add new officials.</p>
            </div>
            <Link
                href="/admin/officials"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                Back to Officials
            </Link>
        </div>

        <div class="w-full">
            <form
                @submit.prevent="form.post('/admin/officials/')"
                class="mx-auto mt-4 rounded-lg bg-white p-8 shadow-lg space-y-6"
            >
                <!-- Name -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input
                        v-model="form.name"
                        type="text"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2"
                        placeholder="Enter full name"
                        required
                    />
                    <p v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p>
                </div>

                <!-- Position -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Position</label>
                    <input
                        v-model="form.position"
                        type="text"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2"
                        placeholder="Enter position"
                        required
                    />
                    <p v-if="form.errors.position" class="text-sm text-red-600">{{ form.errors.position }}</p>
                </div>

                <!-- Department -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Department</label>
                    <select
                        v-model="form.department_id"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2"
                        required
                    >
                        <option disabled value="">Select department</option>
                        <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
                    </select>
                    <p v-if="form.errors.department_id" class="text-sm text-red-600">{{ form.errors.department_id }}</p>
                </div>

                <!-- Term Dates -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Start of Term</label>
                        <input
                            v-model="form.start_of_term"
                            type="date"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2"
                            required
                        />
                        <p v-if="form.errors.start_of_term" class="text-sm text-red-600">{{ form.errors.start_of_term }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">End of Term</label>
                        <input
                            v-model="form.end_of_term"
                            type="date"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2"
                            required
                        />
                        <p v-if="form.errors.end_of_term" class="text-sm text-red-600">{{ form.errors.end_of_term }}</p>
                    </div>
                </div>

                <!-- Status -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select
                        v-model="form.status"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2"
                    >
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="former">Former</option>
                    </select>
                    <p v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</p>
                </div>

                <!-- Photo -->
                <!-- <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Photo URL</label>
                    <input
                        v-model="form.photo"
                        type="text"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2"
                        placeholder="https://example.com/photo.jpg"
                    />
                    <p v-if="form.errors.photo" class="text-sm text-red-600">{{ form.errors.photo }}</p>
                </div> -->
                <!-- Photo Upload -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Upload Photo</label>
                    <input
                        type="file"
                        accept="image/*"
                        @change="handlePhotoUpload"
                        class="block w-full text-sm text-gray-700 border border-gray-300 rounded-md shadow-sm cursor-pointer focus:border-blue-500 focus:ring focus:ring-blue-200"
                    />
                    <p v-if="form.errors.photo" class="text-sm text-red-600">{{ form.errors.photo }}</p>

                    <!-- Preview -->
                    <div v-if="photoPreview" class="mt-2">
                        <img :src="photoPreview" alt="Photo preview" class="h-24 w-24 object-cover rounded-md border" />
                    </div>
                </div>


                <!-- Bio -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Bio</label>
                    <textarea
                        v-model="form.bio"
                        rows="4"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2"
                        placeholder="Write a short biography..."
                    ></textarea>
                    <p v-if="form.errors.bio" class="text-sm text-red-600">{{ form.errors.bio }}</p>
                </div>

                <!-- Submit -->
                <div class="flex justify-end">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-md bg-blue-600 px-6 py-2 text-white font-medium shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50"
                    >
                        Create
                    </button>
                </div>
            </form>
        </div>



    </AppLayout>
</template>
