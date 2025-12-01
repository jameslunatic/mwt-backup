<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { Undo2 } from 'lucide-vue-next';
import { computed } from 'vue';

const page = usePage();

const form = useForm({
    order_number: null as number | null, // Order number
    category: 'administrative', // Category dropdown
    description: '', // Full description
    attached_file: null as File | null,
    published_at: '',
    status: 'draft',
});

// Dynamic Title Preview based on user inputs
const dynamicTitle = computed(() => {
    // Check for required fields for a meaningful preview
    if (!form.category || !form.order_number || !form.published_at) {
        return 'Administrative Order No. 00, Series of YYYY (Incomplete)';
    }

    // Format category: 'administrative' -> 'Administrative'
    const category = form.category.charAt(0).toUpperCase() + form.category.slice(1);
    // Pad order number: 1 -> 01
    const orderNumberPadded = String(form.order_number).padStart(2, '0');

    let year = 'YYYY';
    try {
        if (form.published_at) {
            // Extract year from the datetime-local value
            year = new Date(form.published_at).getFullYear().toString();
        }
    } catch (e) {
        // Fallback if date is invalidly formatted
    }

    return `${category} Order No. ${orderNumberPadded}, Series of ${year}`;
});

const submitForm = () => {
    form.post('/admin/orders', {
        forceFormData: true, // Crucial for submitting file uploads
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
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Orders', href: '/admin/orders' },
            { title: 'Add Order', href: '/admin/orders/create' },
        ]"
    >
        <PageHeader title="Add New Order" subtitle="Add a new order entry">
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

                            <!-- Title Generation fields -->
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
                                        <div class="col-span-full mb-4">
                                            <label for="attached_file" class="block text-sm font-medium text-gray-700 dark:text-white"
                                                >Attached File (Max 100MB)</label
                                            >
                                            <input
                                                @input="form.attached_file = ($event.target as HTMLInputElement).files?.[0] || null"
                                                type="file"
                                                id="attached_file"
                                                class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm file:pr-5 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                                required
                                            />
                                            <div v-if="form.errors.attached_file" class="mt-1 text-sm text-red-600">
                                                {{ form.errors.attached_file }}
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
                                    Create Order
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
