<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    slug: '',
    body: '',
    published_at: '',
    status: 'draft',
});
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold text-foreground">Add Page</h1>
                <Link href="/admin/pages" class="text-primary hover:text-primary/80 hover:underline">Back to Pages</Link>
            </div>
        </template>
        <form @submit.prevent="form.post('/admin/pages')" class="mx-auto mt-8 max-w-2xl space-y-6 rounded-lg bg-card p-8 shadow-lg">
            <div>
                <label class="mb-1 block font-semibold text-card-foreground">Title</label>
                <input v-model="form.title" type="text" class="w-full rounded-md border border-input bg-background px-3 py-2 text-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" required />
                <div v-if="form.errors.title" class="text-sm text-destructive">{{ form.errors.title }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold text-card-foreground">Slug</label>
                <input v-model="form.slug" type="text" class="w-full rounded-md border border-input bg-background px-3 py-2 text-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" required />
                <div v-if="form.errors.slug" class="text-sm text-destructive">{{ form.errors.slug }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold text-card-foreground">Body</label>
                <textarea v-model="form.body" class="w-full rounded-md border border-input bg-background px-3 py-2 text-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" rows="8" required></textarea>
                <div v-if="form.errors.body" class="text-sm text-destructive">{{ form.errors.body }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold text-card-foreground">Published At</label>
                <input v-model="form.published_at" type="datetime-local" class="w-full rounded-md border border-input bg-background px-3 py-2 text-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" />
                <div v-if="form.errors.published_at" class="text-sm text-destructive">{{ form.errors.published_at }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold text-card-foreground">Status</label>
                <select v-model="form.status" class="w-full rounded-md border border-input bg-background px-3 py-2 text-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="archived">Archived</option>
                </select>
                <div v-if="form.errors.status" class="text-sm text-destructive">{{ form.errors.status }}</div>
            </div>
            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                >
                    Create
                </button>
            </div>
        </form>
    </AppLayout>
</template>
