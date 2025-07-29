<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
const event = usePage().props.event as any;
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Event Details</h1>
                <Link href="/admin/events" class="text-blue-600 hover:underline">Back to Events</Link>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-xl rounded bg-white p-8 shadow">
            <div class="mb-4"><span class="font-semibold">Title:</span> {{ event.title }}</div>
            <div class="mb-4"><span class="font-semibold">Slug:</span> {{ event.slug }}</div>
            <div class="mb-4"><span class="font-semibold">Excerpt:</span> {{ event.excerpt }}</div>
            <div class="mb-4">
                <span class="font-semibold">Body:</span>
                <div class="prose" v-html="event.body"></div>
            </div>
            <div class="mb-4">
                <span class="font-semibold">Image:</span>
                <img v-if="event.image" :src="event.image" alt="Event Image" class="mt-2 h-32 rounded" />
            </div>
            <div class="mb-4">
                <span class="font-semibold">Published At:</span> {{ event.published_at ? new Date(event.published_at).toLocaleString() : '-' }}
            </div>
            <div class="mb-4"><span class="font-semibold">Status:</span> {{ event.status }}</div>
            <div class="mb-4"><span class="font-semibold">Created At:</span> {{ new Date(event.created_at).toLocaleString() }}</div>
            <div class="mb-4"><span class="font-semibold">Updated At:</span> {{ new Date(event.updated_at).toLocaleString() }}</div>
            <div class="mt-6 flex justify-end gap-2">
                <Link :href="`/admin/events/${event.id}/edit`" class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Edit</Link>
            </div>
        </div>
    </AppLayout>
</template>
