<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const officials = usePage().props.officials as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Officials</h1>
                <Link href="/admin/officials/create" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Add Official</Link>
            </div>
        </template>
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full rounded border bg-white shadow">
                <thead>
                    <tr>
                        <th class="border px-4 py-2">Name</th>
                        <th class="border px-4 py-2">Position</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Term</th>
                        <th class="border px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in officials.data" :key="item.id">
                        <td class="border px-4 py-2">{{ item.name }}</td>
                        <td class="border px-4 py-2">{{ item.position }}</td>
                        <td class="border px-4 py-2">{{ item.status }}</td>
                        <td class="border px-4 py-2">
                            {{ item.term_start ? new Date(item.term_start).getFullYear() : '' }} -
                            {{ item.term_end ? new Date(item.term_end).getFullYear() : '' }}
                        </td>
                        <td class="border px-4 py-2">
                            <Link :href="`/admin/officials/${item.id}/edit`" class="mr-2 text-blue-600 hover:underline">Edit</Link>
                            <Link :href="`/admin/officials/${item.id}`" class="mr-2 text-green-600 hover:underline">View</Link>
                            <form :action="`/admin/officials/${item.id}`" method="post" class="inline">
                                <input type="hidden" name="_method" value="delete" />
                                <button
                                    type="submit"
                                    class="text-red-600 hover:underline"
                                    @click.prevent="$inertia.delete(`/admin/officials/${item.id}`)"
                                >
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-if="officials.links" class="mt-4 flex gap-2">
                <Link
                    v-for="link in officials.links"
                    :key="link.url"
                    :href="link.url || '#'"
                    :class="['px-2', { 'font-bold underline': link.active }]"
                >
                    {{ link.label.replace(/<[^>]+>/g, '') }}
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
