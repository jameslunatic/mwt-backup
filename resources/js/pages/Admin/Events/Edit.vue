<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
const event = usePage().props.event as any;
const form = useForm({
    title: event.title,
    slug: event.slug,
    excerpt: event.excerpt,
    body: event.body,
    image: event.image,
    published_at: event.published_at,
    status: event.status,
});
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Edit Event</h1>
                <Link href="/admin/events" class="text-blue-600 hover:underline">Back to Events</Link>
            </div>
        </template>
        <form @submit.prevent="form.patch(`/admin/events/${event.id}`)" class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow">
            <div>
                <label class="mb-1 block font-semibold">Title</label>
                <input v-model="form.title" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Slug</label>
                <input v-model="form.slug" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.slug" class="text-sm text-red-600">{{ form.errors.slug }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Excerpt</label>
                <textarea v-model="form.excerpt" class="w-full rounded border px-3 py-2" rows="2"></textarea>
                <div v-if="form.errors.excerpt" class="text-sm text-red-600">{{ form.errors.excerpt }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Body</label>
                <textarea v-model="form.body" class="w-full rounded border px-3 py-2" rows="5" required></textarea>
                <div v-if="form.errors.body" class="text-sm text-red-600">{{ form.errors.body }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Image URL</label>
                <input v-model="form.image" type="text" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.image" class="text-sm text-red-600">{{ form.errors.image }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Published At</label>
                <input v-model="form.published_at" type="datetime-local" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.published_at" class="text-sm text-red-600">{{ form.errors.published_at }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Status</label>
                <select v-model="form.status" class="w-full rounded border px-3 py-2">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="archived">Archived</option>
                </select>
                <div v-if="form.errors.status" class="text-sm text-red-600">{{ form.errors.status }}</div>
            </div>
            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                >
                    Update
                </button>
            </div>
        </form>
    </AppLayout>
</template>
