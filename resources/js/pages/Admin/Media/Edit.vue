<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
const item = usePage().props.item as any;
const form = useForm({
    title: item.title,
    alt: item.alt,
    type: item.type,
});
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Edit Media</h1>
                <Link href="/admin/media" class="text-blue-600 hover:underline">Back to Media</Link>
            </div>
        </template>
        <div class="mx-auto mt-8 max-w-2xl rounded bg-white p-8 shadow">
            <div class="mb-6" v-if="item.type === 'image'">
                <label class="mb-1 block font-semibold">Current Image</label>
                <img :src="item.file" alt="preview" class="h-24 w-24 rounded object-cover" />
            </div>
            <form @submit.prevent="form.patch(`/admin/media/${item.id}`)" class="space-y-6">
                <div>
                    <label class="mb-1 block font-semibold text-gray-600">Title</label>
                    <input v-model="form.title" type="text" class="w-full rounded border px-3 py-2 text-gray-500" required />
                    <div v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</div>
                </div>
                <div>
                    <label class="mb-1 block font-semibold text-gray-600">Alt Text</label>
                    <input v-model="form.alt" type="text" class="w-full rounded border px-3 py-2 text-gray-500" />
                    <div v-if="form.errors.alt" class="text-sm text-red-600">{{ form.errors.alt }}</div>
                </div>
                <div>
                    <label class="mb-1 block font-semibold text-gray-600">Type</label>
                    <select v-model="form.type" class="w-full rounded border px-3 py-2 text-gray-500 text-gray-600">
                        <option value="image">Image</option>
                        <option value="doc">Document</option>
                        <option value="pdf">PDF</option>
                        <option value="other">Other</option>
                    </select>
                    <div v-if="form.errors.type" class="text-sm text-red-600">{{ form.errors.type }}</div>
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
        </div>
    </AppLayout>
</template>
