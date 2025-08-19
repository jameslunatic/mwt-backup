<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { Undo2, Loader2, X, AlertCircle } from 'lucide-vue-next';
import { ref } from 'vue';


const departments = usePage().props.departments as Array<{ id: number; name: string }>;

const form = useForm({
    first_name: '',
    middle_name: '',
    last_name: '',
    position: '',
    department_id: departments?.[0]?.id ?? null,
    start_of_term: '',
    end_of_term: '',
    status: 'active',
    photo: null,
    bio: '',
});

const photoPreview = ref<string | null>(null)

function handlePhotoUpload(event: Event) {
  const file = (event.target as HTMLInputElement).files?.[0]
  if (file) {
    form.photo = file

    const reader = new FileReader()
    reader.onload = (e) => {
      photoPreview.value = e.target?.result as string
    }
    reader.readAsDataURL(file)
  }
}

function removePhoto() {
  form.photo = null
  photoPreview.value = null
  ;(document.getElementById('photo-upload') as HTMLInputElement).value = ''
}

const showCreateModal = ref(false);
const official = ref<any>(null);

function openCreateModal() {
  official.value = { first_name: form.first_name, middle_name: form.middle_name, last_name: form.last_name, position: form.position };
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
      form.reset();
    },
  });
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
                <!-- Fullname -->
                <div class="grid grid-cols-3 gap-4">
                    <!-- Last Name -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Last Name</label>
                        <input
                            v-model="form.last_name"
                            type="text"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2"
                            placeholder="Enter last name"
                            required
                        />
                        <p v-if="form.errors.last_name" class="text-sm text-red-600">{{ form.errors.last_name }}</p>
                    </div>

                    <!-- First Name -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">First Name</label>
                        <input
                            v-model="form.first_name"
                            type="text"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2"
                            placeholder="Enter first name"
                            required
                        />
                        <p v-if="form.errors.first_name" class="text-sm text-red-600">{{ form.errors.first_name }}</p>
                    </div>

                    <!-- Middle Name -->
                    <div class="space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Middle Name</label>
                        <input
                            v-model="form.middle_name"
                            type="text"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 px-3 py-2"
                            placeholder="Enter middle name"
                        />
                        <p v-if="form.errors.middle_name" class="text-sm text-red-600">{{ form.errors.middle_name }}</p>
                    </div>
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

                <!-- Photo Upload -->
                <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Photo</label>

                <div class="flex items-center justify-center w-full">
                    <!-- If a photo is uploaded, show preview -->
                    <div v-if="photoPreview" class="relative">
                    <img
                        :src="photoPreview"
                        alt="Photo Preview"
                        class="mx-auto object-cover rounded-lg w-32 h-32 sm:w-40 sm:h-40 lg:w-48 lg:h-48 shadow-md"
                    />
                    <button
                        type="button"
                        @click="removePhoto"
                        class="absolute -top-2 -right-2 bg-red-500 text-white p-1.5 rounded-full shadow-lg hover:bg-red-600 transition-colors"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                        </svg>
                    </button>
                    </div>

                    <!-- Otherwise show upload area -->
                    <label
                    v-else
                    for="photo-upload"
                    class="flex flex-col items-center justify-center w-full h-32 sm:h-40 lg:h-48 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-white hover:bg-gray-50 transition-colors"
                    >
                    <div class="flex flex-col items-center justify-center pt-4 pb-6">
                        <svg class="w-8 h-8 sm:w-10 sm:h-10 mb-2 sm:mb-3 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        <p class="mb-1 text-xs sm:text-sm text-gray-500"><span class="font-semibold">Click to upload</span></p>
                        <p class="text-xs text-gray-400">JPG, PNG or GIF (MAX. 2MB)</p>
                    </div>
                    <input
                        id="photo-upload"
                        type="file"
                        accept="image/*"
                        @change="handlePhotoUpload"
                        class="hidden"
                    />
                    </label>
                </div>

                <p v-if="form.errors.photo" class="text-sm text-red-600">{{ form.errors.photo }}</p>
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
                        type="button"
                        :disabled="form.processing"
                        @click="openCreateModal"
                        class="rounded-md bg-blue-600 px-6 py-2 text-white font-medium shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50"
                    >
                        Create
                    </button>
                </div>
            </form>
        </div>

        <div
            v-if="showCreateModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 bg-opacity-50 transition-opacity"
        >
            <!-- Modal Container -->
            <div
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-md p-6 transform transition-all animate-fadeIn"
            >
                <!-- Header -->
                <div class="flex items-center justify-between mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                    <AlertCircle class="h-5 w-5 text-red-500 mr-2" />
                    Confirm Create
                </h3>
                <button
                    @click="cancelCreate"
                    class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
                >
                    <X class="h-5 w-5" />
                </button>
                </div>

                <!-- Body -->
                <div class="mb-6">
                    <p class="text-gray-700 dark:text-gray-300 mb-2">
                        Are you sure you want to create this official?
                    </p>
                    <p v-if="official" class="font-medium text-gray-900 dark:text-white">
                        {{ official.first_name }} {{ official.middle_name }} {{ official.last_name }} - {{ official.position }}
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                        This action creates a new official.
                    </p>
                </div>

                <!-- Footer -->
                <div class="flex justify-end space-x-3">
                    <button
                        @click="cancelCreate"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 transition"
                    >
                        Cancel
                    </button>
                    <button
                        @click="handleCreate"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-800 transition"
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
