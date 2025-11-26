<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: '/admin' },
            { title: 'Administrative and Executive Orders', href: '/admin/orders' },
        ]"
    >
        <div class="mt-5 mb-5 flex items-center justify-between rounded-lg bg-gradient-to-r from-sky-600 to-sky-200 px-6 py-10 shadow-lg">
            <div class="flex flex-col">
                <h1 class="text-xl font-bold text-white">Administrative and Executive Orders Management</h1>
                <p class="text-white">Oversee and manage all orders</p>
            </div>
            <Link
                href="/admin/orders/create"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
            >
                <Plus class="mr-2 -ml-1 h-4 w-4" />
                Add Order
            </Link>
        </div>
    </AppLayout>
</template>
