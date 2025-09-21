<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { AlertCircle, Undo2, X } from 'lucide-vue-next';
import { ref } from 'vue';

const departments = usePage().props.departments as Array<{ id: number; name: string }>;

const form = useForm({
    name: '',
    position: '',
    official_type: 'appointive',
    department_id: departments?.[0]?.id ?? null,
    start_of_term: '',
    end_of_term: '',
    status: 'active',
    photo: null,
    bio: '',
});

const photoPreview = ref<string | null>(null);

function handlePhotoUpload(event: Event) {
    const file = (event.target as HTMLInputElement).files?.[0];
    if (file) {
        form.photo = file;

        const reader = new FileReader();
        reader.onload = (e) => {
            photoPreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
}

function removePhoto() {
    form.photo = null;
    photoPreview.value = null;
    (document.getElementById('photo-upload') as HTMLInputElement).value = '';
}

const showCreateModal = ref(false);
const official = ref<any>(null);

function openCreateModal() {
    official.value = { name: form.name, position: form.position, official_type: form.official_type };
    showCreateModal.value = true;
}

function cancelCreate() {
    showCreateModal.value = false;
    official.value = null;
}

function handleCreate() {
    form.post('/admin/officials', {
        onSuccess: () => {
            showCreateModal.value = false;
            official.value = null;
        },
    });
}
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Officials', href: '/admin/officals' },
            { title: 'Create Official', href: '/admin/officials/create' },
        ]"
    >
        <PageHeader title="Create New Official" subtitle="Add a new municipal official">
            <template #actions>
                <Link
                    href="/admin/officials"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Officials
                </Link>
            </template>
        </PageHeader>

        <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <form @submit.prevent="form.post('/admin/officials/')" class="mx-auto mt-4 space-y-6 rounded-lg bg-white p-8 shadow-lg dark:bg-gray-800">
                <!-- Name -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Name</label>
                    <input
                        v-model="form.name"
                        type="text"
                        class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Enter full name"
                        required
                    />
                    <p v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</p>
                </div>

                <!-- Position -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Position</label>
                    <input
                        v-model="form.position"
                        type="text"
                        class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Enter position"
                        required
                    />
                    <p v-if="form.errors.position" class="text-sm text-red-600">{{ form.errors.position }}</p>
                </div>

                <!-- Official Type -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Official Type</label>
                    <select
                        v-model="form.official_type"
                        class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        required
                    >
                        <option value="appointive">Appointive</option>
                        <option value="elective">Elective</option>
                    </select>
                    <p v-if="form.errors.official_type" class="text-sm text-red-600">{{ form.errors.official_type }}</p>
                </div>

                <!-- Department -->
                <div v-if="form.official_type === 'appointive'" class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Department <span class="text-red-500">*</span></label>
                    <select
                        v-model="form.department_id"
                        class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        required
                    >
                        <option disabled value="">Select department</option>
                        <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
                    </select>
                    <p v-if="form.errors.department_id" class="text-sm text-red-600">{{ form.errors.department_id }}</p>
                </div>

                <!-- Department (Optional for Elective) -->
                <div v-else class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Department (Optional)</label>
                    <select
                        v-model="form.department_id"
                        class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                    >
                        <option value="">No department assigned</option>
                        <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
                    </select>
                    <p v-if="form.errors.department_id" class="text-sm text-red-600">{{ form.errors.department_id }}</p>
                </div>

                <!-- Term Dates -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-white">Start of Term</label>
                        <input
                            v-model="form.start_of_term"
                            type="date"
                            class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                            required
                        />
                        <p v-if="form.errors.start_of_term" class="text-sm text-red-600">{{ form.errors.start_of_term }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-white">End of Term</label>
                        <input
                            v-model="form.end_of_term"
                            type="date"
                            class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                            required
                        />
                        <p v-if="form.errors.end_of_term" class="text-sm text-red-600">{{ form.errors.end_of_term }}</p>
                    </div>
                </div>

                <!-- Status -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Status</label>
                    <select
                        v-model="form.status"
                        class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                    >
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="former">Former</option>
                    </select>
                    <p v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</p>
                </div>

                <!-- Photo Upload -->
                <!-- <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700">Upload Photo</label>
                    <input
                        type="file"
                        accept="image/*"
                        @change="handlePhotoUpload"
                        class="block w-full text-sm text-gray-700 border border-gray-300 rounded-md shadow-sm cursor-pointer focus:border-blue-500 focus:ring focus:ring-blue-200"
                    />
                    <p v-if="form.errors.photo" class="text-sm text-red-600">{{ form.errors.photo }}</p>

                    <div v-if="photoPreview" class="mt-2">
                        <img :src="photoPreview" alt="Photo preview" class="h-24 w-24 object-cover rounded-md border" />
                    </div>
                </div> -->
                <!-- Photo Upload -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Photo</label>

                    <div class="flex w-full items-center justify-center">
                        <!-- If a photo is uploaded, show preview -->
                        <div v-if="photoPreview" class="relative">
                            <img
                                :src="photoPreview"
                                alt="Photo Preview"
                                class="mx-auto h-32 w-32 rounded-lg object-cover shadow-md sm:h-40 sm:w-40 lg:h-48 lg:w-48"
                            />
                            <button
                                type="button"
                                @click="removePhoto"
                                class="absolute -top-2 -right-2 rounded-full bg-red-500 p-1.5 text-white shadow-lg transition-colors hover:bg-red-600"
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

                        <!-- Otherwise show upload area -->
                        <label
                            v-else
                            for="photo-upload"
                            class="flex h-32 w-full cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 bg-white transition-colors hover:bg-gray-50 sm:h-40 lg:h-48 dark:bg-gray-700"
                        >
                            <div class="flex flex-col items-center justify-center pt-4 pb-6">
                                <svg class="mb-2 h-8 w-8 text-gray-400 sm:mb-3 sm:h-10 sm:w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
                                    ></path>
                                </svg>
                                <p class="mb-1 text-xs text-gray-500 sm:text-sm dark:text-gray-300">
                                    <span class="font-semibold">Click to upload</span>
                                </p>
                                <p class="text-xs text-gray-400">JPG, PNG or GIF (MAX. 2MB)</p>
                            </div>
                            <input id="photo-upload" type="file" accept="image/*" @change="handlePhotoUpload" class="hidden" />
                        </label>
                    </div>

                    <p v-if="form.errors.photo" class="text-sm text-red-600">{{ form.errors.photo }}</p>
                </div>

                <!-- Bio -->
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-white">Bio</label>
                    <textarea
                        v-model="form.bio"
                        rows="4"
                        class="w-full rounded rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-700"
                        placeholder="Write a short biography..."
                    ></textarea>
                    <p v-if="form.errors.bio" class="text-sm text-red-600">{{ form.errors.bio }}</p>
                </div>

                <!-- Submit -->
                <div class="flex justify-end">
                    <button
                        type="button"
                        :disabled="form.processing"
                        @click="openCreateModal"
                        class="rounded-md bg-blue-600 px-6 py-2 font-medium text-white shadow hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:outline-none disabled:opacity-50"
                    >
                        Create
                    </button>
                </div>
            </form>
        </div>

        <div v-if="showCreateModal" class="bg-opacity-50 fixed inset-0 z-50 flex items-center justify-center bg-black/30 transition-opacity">
            <!-- Modal Container -->
            <div class="animate-fadeIn w-full max-w-md transform rounded-2xl bg-white p-6 shadow-2xl transition-all dark:bg-gray-800">
                <!-- Header -->
                <div class="mb-4 flex items-center justify-between border-b border-gray-200 pb-2 dark:border-gray-700">
                    <h3 class="flex items-center text-lg font-semibold text-gray-900 dark:text-white">
                        <AlertCircle class="mr-2 h-5 w-5 text-red-500" />
                        Confirm Create
                    </h3>
                    <button @click="cancelCreate" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <!-- Body -->
                <div class="mb-6">
                    <p class="mb-2 text-gray-700 dark:text-gray-300">Are you sure you want to create this official?</p>
                    <p v-if="official" class="font-medium text-gray-900 dark:text-white">{{ official.name }} - {{ official.position }}</p>
                    <p v-if="official" class="text-sm text-gray-600 dark:text-gray-400">Type: {{ official.official_type === 'appointive' ? 'Appointive' : 'Elective' }}</p>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">This action creates a new official.</p>
                </div>

                <!-- Footer -->
                <div class="flex justify-end space-x-3">
                    <button
                        @click="cancelCreate"
                        class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                    >
                        Cancel
                    </button>
                    <button
                        @click="handleCreate"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-800"
                    >
                        Save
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
