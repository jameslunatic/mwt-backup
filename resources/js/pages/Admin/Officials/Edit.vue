<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { AlertCircle, CircleX, Loader2, Undo2, X } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const official = usePage().props.official as any;
const departments = usePage().props.departments as Array<{ id: number; name: string }>;

// Helper to format ISO datetime -> YYYY-MM-DD
const formatDate = (dateString: string | null) => {
    if (!dateString) return null;
    return dateString.split('T')[0];
};

// Initialize form with existing values
const form = useForm({
    name: official.name || '',
    position: official.position || '',
    official_type: official.official_type || 'appointive',
    department_id: official.department_id || '',
    start_of_term: formatDate(official.start_of_term) || '',
    end_of_term: formatDate(official.end_of_term) || '',
    status: official.status || 'active',
    photo: null,
    bio: official.bio || '',
});

// Debug log the initial form values
console.log('Initial form values:', {
    name: form.name,
    position: form.position,
    department_id: form.department_id,
    start_of_term: form.start_of_term,
    end_of_term: form.end_of_term,
    status: form.status,
    bio: form.bio,
});

// Reactive photo preview
const photoPreview = ref<string | null>(null);
const fileInputRef = ref<HTMLInputElement | null>(null);

// Watch for manual reset of photo
watch(
    () => form.photo,
    (newVal) => {
        if (!newVal) photoPreview.value = null;
    },
);

// Handle file upload
const handlePhotoUpload = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        form.photo = target.files[0];
        photoPreview.value = URL.createObjectURL(target.files[0]);
    } else {
        form.photo = null;
        photoPreview.value = null;
    }
};

// Remove photo
const removePhoto = () => {
    form.photo = null;
    photoPreview.value = null;
    if (fileInputRef.value) fileInputRef.value.value = '';
};

// Submit handler
const submit = () => {
    // Create FormData object manually
    const formData = new FormData();
    formData.append('name', form.name);
    formData.append('position', form.position);
    formData.append('official_type', form.official_type);
    formData.append('department_id', form.department_id);
    formData.append('start_of_term', form.start_of_term);
    formData.append('end_of_term', form.end_of_term);
    formData.append('status', form.status);
    formData.append('bio', form.bio || '');

    // Only append photo if it exists
    if (form.photo) {
        formData.append('photo', form.photo);
    }

    // Add _method field for PUT request
    formData.append('_method', 'PUT');

    console.log('Form data being submitted:', {
        name: form.name,
        position: form.position,
        department_id: form.department_id,
        start_of_term: form.start_of_term,
        end_of_term: form.end_of_term,
        status: form.status,
        bio: form.bio,
        photo: form.photo ? 'Photo file present' : 'No photo',
    });

    // Use axios directly instead of Inertia form
    axios
        .post(`/admin/officials/${official.id}`, formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
        })
        .then((response) => {
            console.log('Updated successfully');
            // Redirect to index page
            window.location.href = '/admin/officials';
        })
        .catch((error) => {
            console.log('Validation errors', error.response?.data?.errors);
            // Map errors back to form
            if (error.response?.data?.errors) {
                form.clearErrors();
                Object.keys(error.response.data.errors).forEach((key) => {
                    form.setError(key, error.response.data.errors[key][0]);
                });
            }
        });
};

const showEditConfirmationModal = ref(false);

// Open modal instead of submitting directly
const openEditModal = () => {
    showEditConfirmationModal.value = true;
};

// Close modal
const cancelEdit = () => {
    showEditConfirmationModal.value = false;
};

// Confirm update
const handleEdit = () => {
    showEditConfirmationModal.value = false;
    submit();
};
</script>

<template>
    <AppLayout :breadcrumbs="[{ title: 'Dashboard', href: '/admin' }, { title: 'Officials', href: '/admin/officials' }, { title: 'Edit' }]">
        <div class="mt-5 mb-5 flex items-center justify-between rounded-lg border px-6 py-10 shadow-lg">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold">Edit Official</h1>
                <p>Manage municipal officials, positions, and bio.</p>
            </div>
            <Link
                href="/admin/officials"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Undo2 class="mr-2 -ml-1 h-4 w-4" /> Back to Officials
            </Link>
        </div>

        <div class="mx-auto w-full max-w-4xl rounded-lg border p-6 py-10 shadow-lg">
            <form @submit.prevent="submit" enctype="multipart/form-data">
                <!-- Name -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input
                        v-model="form.name"
                        type="text"
                        class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        placeholder="Enter full name"
                        required
                    />
                    <p v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p>
                </div>

                <!-- Position -->
                <div class="mt-5 space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Position</label>
                    <input
                        v-model="form.position"
                        type="text"
                        class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        placeholder="Enter position"
                        required
                    />
                    <p v-if="form.errors.position" class="text-sm text-red-600">{{ form.errors.position }}</p>
                </div>

                <!-- Official Type -->
                <div class="mt-5 space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Official Type</label>
                    <select
                        v-model="form.official_type"
                        class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        required
                    >
                        <option value="appointive">Appointive</option>
                        <option value="elective">Elective</option>
                    </select>
                    <p v-if="form.errors.official_type" class="text-sm text-red-600">{{ form.errors.official_type }}</p>
                </div>

                <!-- Department -->
                <div v-if="form.official_type === 'appointive'" class="mt-5 space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Department <span class="text-red-500">*</span></label>
                    <select
                        v-model="form.department_id"
                        class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        required
                    >
                        <option disabled value="">Select department</option>
                        <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
                    </select>
                    <p v-if="form.errors.department_id" class="text-sm text-red-600">{{ form.errors.department_id }}</p>
                </div>

                <!-- Department (Optional for Elective) -->
                <div v-else class="mt-5 space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Department (Optional)</label>
                    <select
                        v-model="form.department_id"
                        class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    >
                        <option value="">No department assigned</option>
                        <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
                    </select>
                    <p v-if="form.errors.department_id" class="text-sm text-red-600">{{ form.errors.department_id }}</p>
                </div>

                <!-- Term Dates -->
                <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Start of Term</label>
                        <input
                            v-model="form.start_of_term"
                            type="date"
                            class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        />
                        <p v-if="form.errors.start_of_term" class="text-sm text-red-600">{{ form.errors.start_of_term }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">End of Term</label>
                        <input
                            v-model="form.end_of_term"
                            type="date"
                            class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        />
                        <p v-if="form.errors.end_of_term" class="text-sm text-red-600">{{ form.errors.end_of_term }}</p>
                    </div>
                </div>

                <!-- Status -->
                <div class="mt-5 space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select
                        v-model="form.status"
                        class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    >
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="former">Former</option>
                    </select>
                    <p v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</p>
                </div>

                <!-- Photo Upload -->
                <div class="mt-5 space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Upload Photo</label>
                    <input
                        ref="fileInputRef"
                        type="file"
                        accept="image/*"
                        @change="handlePhotoUpload"
                        class="block w-full cursor-pointer rounded-md border border-gray-300 text-sm text-gray-700 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    />
                    <p v-if="form.errors.photo" class="text-sm text-red-600">{{ form.errors.photo }}</p>

                    <!-- Preview -->
                    <div class="mt-2">
                        <label class="block text-sm font-medium text-gray-700">Photo Preview</label>
                        <div class="mt-2 flex items-center gap-4">
                            <img v-if="photoPreview" :src="photoPreview" alt="New Photo Preview" class="h-32 w-32 rounded-full object-cover" />
                            <img
                                v-else-if="official.photo_url"
                                :src="official.photo_url"
                                alt="Current Photo"
                                class="h-32 w-32 rounded-full object-cover"
                            />
                            <p v-else class="text-sm text-gray-500">No photo uploaded</p>
                            <div class="flex items-center gap-2">
                                <button v-if="photoPreview" type="button" @click="removePhoto" class="text-red-600 hover:text-red-800">
                                    <CircleX />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bio -->
                <div class="mt-5 space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Bio</label>
                    <textarea
                        v-model="form.bio"
                        rows="4"
                        class="w-full rounded-md border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        placeholder="Write a short biography..."
                    ></textarea>
                    <p v-if="form.errors.bio" class="text-sm text-red-600">{{ form.errors.bio }}</p>
                </div>

                <!-- Submit -->
                <!-- <div class="flex justify-end mt-5">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        @click.stop="confirmDelete(official, $event)
                        class="rounded-md bg-blue-600 px-6 py-2 text-white font-medium shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 flex items-center"
                    >
                        <Loader2 v-if="form.processing" class="animate-spin mr-2 h-4 w-4" />
                        {{ form.processing ? 'Updating...' : 'Update' }}
                    </button>
                </div> -->
                <div class="mt-5 flex justify-end">
                    <button
                        type="button"
                        :disabled="form.processing"
                        @click="openEditModal"
                        class="flex items-center rounded-md bg-blue-600 px-6 py-2 font-medium text-white shadow hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:outline-none disabled:opacity-50"
                    >
                        <Loader2 v-if="form.processing" class="mr-2 h-4 w-4 animate-spin" />
                        {{ form.processing ? 'Updating...' : 'Update' }}
                    </button>
                </div>
            </form>
        </div>

        <div
            v-if="showEditConfirmationModal"
            class="bg-opacity-50 fixed inset-0 z-50 flex items-center justify-center bg-black/30 transition-opacity"
        >
            <!-- Modal Container -->
            <div class="animate-fadeIn w-full max-w-md transform rounded-2xl bg-white p-6 shadow-2xl transition-all dark:bg-gray-800">
                <!-- Header -->
                <div class="mb-4 flex items-center justify-between border-b border-gray-200 pb-2 dark:border-gray-700">
                    <h3 class="flex items-center text-lg font-semibold text-gray-900 dark:text-white">
                        <AlertCircle class="mr-2 h-5 w-5 text-red-500" />
                        Confirm Update
                    </h3>
                    <button @click="cancelEdit" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <!-- Body -->
                <div class="mb-6">
                    <p class="mb-2 text-gray-700 dark:text-gray-300">Are you sure you want to save changes to this official?</p>
                    <p v-if="official" class="font-medium text-gray-900 dark:text-white">{{ official.name }} - {{ official.position }}</p>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">This action changes the previous data.</p>
                </div>

                <!-- Footer -->
                <div class="flex justify-end space-x-3">
                    <button
                        @click="cancelEdit"
                        class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        Cancel
                    </button>
                    <button
                        @click="handleEdit"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-800"
                    >
                        Update
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
.animate-fadeIn {
    animation: fadeIn 0.2s ease-out;
}
</style>
