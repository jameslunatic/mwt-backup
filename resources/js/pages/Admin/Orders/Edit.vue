<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { FileText, Undo2 } from 'lucide-vue-next';
import { computed } from 'vue';

// 1. Define the expected Order prop structure
interface Order {
    id: number;
    order_number: number;
    category: string;
    description: string;
    published_at: string; // ISO datetime string (e.g., '2025-12-10T10:00:00.000000Z')
    status: string;
    file?: {
        name: string;
        url: string;
        mime_type: string;
        size: number;
    } | null;
    title: string; // Custom attribute from the Order Model
}

// Accept the Order object as a prop
const props = defineProps<{
    order: Order;
}>();

// 2. Initialize the form with existing order data
const form = useForm({
    // Use existing data for pre-filling the form
    order_number: props.order.order_number, // Order number
    category: props.order.category, // Category dropdown
    description: props.order.description, // Full description
    // The 'attached_file' will hold a new File object if selected, otherwise it remains null
    attached_file: null as File | null,
    // The date must be formatted for the <input type="datetime-local"> element.
    // The Order Model casts 'published_at' to a Carbon object which Inertia converts
    // to an ISO string. We need to convert it to the local datetime format (YYYY-MM-DDTHH:MM)
    published_at: props.order.published_at.slice(0, 16),
    status: props.order.status,
    // Use this flag to conditionally hide file input if existing file is present
    _should_replace_file: false, // Hidden field to track if the user intends to replace the file
});

// Dynamic Title Preview based on user inputs (copied from Create.vue)
const dynamicTitle = computed(() => {
    if (!form.category || !form.order_number || !form.published_at) {
        return 'Administrative Order No. 00, Series of YYYY (Incomplete)';
    }

    const category = form.category.charAt(0).toUpperCase() + form.category.slice(1);
    const orderNumberPadded = String(form.order_number).padStart(2, '0');

    let year = 'YYYY';
    try {
        if (form.published_at) {
            year = new Date(form.published_at).getFullYear().toString();
        }
    } catch (e) {
        // Fallback if date is invalidly formatted
    }

    return `${category} Order No. ${orderNumberPadded}, Series of ${year}`;
});

// 3. Update the submitForm function to use PUT method
const submitForm = () => {
    // Determine the route for update (e.g., /admin/orders/{id})
    // Inertia requires a POST request when sending file data (multipart/form-data),
    // even for a PUT/PATCH request, so we spoof the method.
    form.transform((data) => ({
        ...data,
        _method: 'patch',
    })).post(`/admin/orders/${props.order.id}`, {
        onError: (errors) => {
            console.error('Inertia Form Errors:', errors);
        },
        onSuccess: () => {
            console.log('Form submission successful!');
        },
        onFinish: () => {
            console.log('Form submission finished.');
        },
    });
};

// Function to handle file replacement toggle
const replaceFile = () => {
    form._should_replace_file = true;
    form.attached_file = null; // Clear any previously selected file when toggling
};

const cancelReplaceFile = () => {
    form._should_replace_file = false;
    form.attached_file = null; // Clear the selected file
    // Clear file input element's value if possible (can be tricky in Vue/Inertia)
    const fileInput = document.getElementById('attached_file') as HTMLInputElement;
    if (fileInput) fileInput.value = '';
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Orders', href: '/admin/orders' },
            { title: 'Edit Order', href: `/admin/orders/${props.order.id}/edit` },
        ]"
    >
        <PageHeader :title="`Edit Order: ${props.order.title}`" subtitle="Modify an existing order entry">
            <template #actions>
                <Link
                    href="/admin/orders"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Orders
                </Link>
            </template>
        </PageHeader>
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submitForm">
                            <h1 class="pb-6 text-3xl font-bold text-gray-700 dark:text-white">Order Details</h1>

                            <div class="rounded-lg border border-gray-300 p-5 dark:border-gray-700">
                                <div class="mb-5 rounded-lg bg-blue-50 p-4 text-blue-700 dark:bg-blue-900 dark:text-blue-100">
                                    <span class="font-semibold">Generated Title Preview:</span> {{ dynamicTitle }}
                                </div>
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                                    <div>
                                        <label for="category" class="block text-sm font-medium text-gray-700 dark:text-white">Order Category</label>
                                        <select
                                            v-model="form.category"
                                            id="category"
                                            class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                            required
                                        >
                                            <option value="administrative">Administrative</option>
                                            <option value="executive">Executive</option>
                                        </select>
                                        <div v-if="form.errors.category" class="mt-1 text-sm text-red-600">{{ form.errors.category }}</div>
                                    </div>

                                    <div>
                                        <label for="order_number" class="block text-sm font-medium text-gray-700 dark:text-white">Order Number</label>
                                        <input
                                            v-model="form.order_number"
                                            type="number"
                                            id="order_number"
                                            placeholder="E.g., 1, 10, 50"
                                            min="1"
                                            class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                            required
                                        />
                                        <div v-if="form.errors.order_number" class="mt-1 text-sm text-red-600">{{ form.errors.order_number }}</div>
                                    </div>
                                    <div>
                                        <label for="published_at" class="block text-sm font-medium text-gray-700 dark:text-white"
                                            >Published Date</label
                                        >
                                        <input
                                            v-model="form.published_at"
                                            type="datetime-local"
                                            id="published_at"
                                            class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                            required
                                        />
                                        <div v-if="form.errors.published_at" class="mt-1 text-sm text-red-600">{{ form.errors.published_at }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="px-5 pb-5">
                                <div class="mt-5 grid grid-cols-1 gap-6 md:grid-cols-3">
                                    <div class="lg:col-span-2">
                                        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-white">Description</label>
                                        <textarea
                                            v-model="form.description"
                                            id="description"
                                            placeholder="A short description that describes the contents of the file"
                                            class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                            rows="5"
                                        ></textarea>
                                        <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
                                    </div>

                                    <div>
                                        <div v-if="props.order.file && !form._should_replace_file" class="col-span-full mb-4">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-white">Current Attached File</label>
                                            <div
                                                class="mt-2 flex items-center justify-between rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm dark:border-gray-600 dark:bg-gray-700"
                                            >
                                                <div class="flex items-center space-x-2">
                                                    <FileText class="h-4 w-4 text-blue-500" />
                                                    <span class="truncate dark:text-white">{{ props.order.file.name }}</span>
                                                </div>
                                                <button
                                                    type="button"
                                                    @click="replaceFile"
                                                    class="text-xs text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-200"
                                                >
                                                    Replace
                                                </button>
                                            </div>
                                        </div>

                                        <div v-if="!props.order.file || form._should_replace_file" class="col-span-full mb-4">
                                            <label for="attached_file" class="block text-sm font-medium text-gray-700 dark:text-white"
                                                >Attached File (Max 100MB)</label
                                            >
                                            <input
                                                @input="form.attached_file = ($event.target as HTMLInputElement).files?.[0] || null"
                                                type="file"
                                                id="attached_file"
                                                class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm file:pr-5 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                                :required="!props.order.file"
                                            />
                                            <div v-if="form.errors.attached_file" class="mt-1 text-sm text-red-600">
                                                {{ form.errors.attached_file }}
                                            </div>
                                            <div v-if="props.order.file && form._should_replace_file" class="mt-2 text-right">
                                                <button
                                                    type="button"
                                                    @click="cancelReplaceFile"
                                                    class="text-xs text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200"
                                                >
                                                    Cancel File Replacement
                                                </button>
                                            </div>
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
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center justify-end space-x-3">
                                <Link
                                    href="/admin/orders"
                                    class="inline-flex items-center rounded-md border border-transparent bg-gray-300 px-4 py-2 text-xs font-semibold tracking-widest text-gray-700 uppercase transition duration-150 ease-in-out hover:bg-gray-400 focus:bg-gray-400 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 focus:outline-none active:bg-gray-500"
                                >
                                    Cancel
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out hover:bg-blue-700 focus:bg-blue-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none active:bg-blue-900"
                                >
                                    Update Order
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
