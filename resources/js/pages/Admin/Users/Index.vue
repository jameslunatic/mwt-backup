<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const users = usePage().props.users as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Users</h1>
                <Link href="/admin/users/create" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Add User</Link>
            </div>
        </template>
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full rounded border bg-white shadow">
                <thead>
                    <tr>
                        <th class="border px-4 py-2 text-gray-700">Name</th>
                        <th class="border px-4 py-2 text-gray-700">Email</th>
                        <th class="border px-4 py-2 text-gray-700">Role</th>
                        <th class="border px-4 py-2 text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in users.data" :key="item.id">
                        <td class="border px-4 py-2 text-gray-700">{{ item.name }}</td>
                        <td class="border px-4 py-2 text-gray-700">{{ item.email }}</td>
                        <td class="border px-4 py-2 text-gray-700">{{ item.role }}</td>
                        <td class="border px-4 py-2">
                            <Link :href="`/admin/users/${item.id}/edit`" class="mr-2 text-blue-600 hover:underline">Edit</Link>
                            <Link :href="`/admin/users/${item.id}`" class="mr-2 text-green-600 hover:underline">View</Link>
                            <form :action="`/admin/users/${item.id}`" method="post" class="inline">
                                <input type="hidden" name="_method" value="delete" />
                                <button
                                    type="submit"
                                    class="text-red-600 hover:underline"
                                    @click.prevent="$inertia.delete(`/admin/users/${item.id}`)"
                                >
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-if="users.links" class="mt-4 flex gap-2">
                <Link v-for="link in users.links" :key="link.url" :href="link.url || '#'" :class="['px-2', { 'font-bold underline': link.active }]">
                    {{ link.label.replace(/<[^>]+>/g, '') }}
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
