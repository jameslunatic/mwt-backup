<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    key: '',
    value: '',
    site_title: '',
    site_description: '',
    site_keywords: '',
    og_image: '',
});
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Create Site Setting</h1>
                <Link href="/admin/sitesettings" class="text-blue-600 hover:underline">Back to Settings</Link>
            </div>
        </template>
        <form @submit.prevent="form.post('/admin/sitesettings')" class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow">
            <div>
                <label class="mb-1 block font-semibold">Key</label>
                <input v-model="form.key" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.key" class="text-sm text-red-600">{{ form.errors.key }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Value</label>
                <input v-model="form.value" type="text" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.value" class="text-sm text-red-600">{{ form.errors.value }}</div>
            </div>
            <div class="mt-6 border-t pt-6">
                <h2 class="mb-2 font-bold">SEO Fields (optional)</h2>
                <div class="mb-2">
                    <label class="mb-1 block font-semibold">Site Title</label>
                    <input v-model="form.site_title" type="text" class="w-full rounded border px-3 py-2" />
                </div>
                <div class="mb-2">
                    <label class="mb-1 block font-semibold">Site Description</label>
                    <input v-model="form.site_description" type="text" class="w-full rounded border px-3 py-2" />
                </div>
                <div class="mb-2">
                    <label class="mb-1 block font-semibold">Site Keywords</label>
                    <input v-model="form.site_keywords" type="text" class="w-full rounded border px-3 py-2" />
                </div>
                <div class="mb-2">
                    <label class="mb-1 block font-semibold">Open Graph Image URL</label>
                    <input v-model="form.og_image" type="text" class="w-full rounded border px-3 py-2" />
                </div>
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
