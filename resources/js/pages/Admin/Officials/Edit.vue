<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
const official = usePage().props.official as any;
const form = useForm({
    name: official.name,
    position: official.position,
    photo: official.photo,
    term_start: official.term_start,
    term_end: official.term_end,
    status: official.status,
});
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Edit Official</h1>
                <Link href="/admin/officials" class="text-blue-600 hover:underline">Back to Officials</Link>
            </div>
        </template>
        <form @submit.prevent="form.patch(`/admin/officials/${official.id}`)" class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow">
            <div>
                <label class="mb-1 block font-semibold">Name</label>
                <input v-model="form.name" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.name" class="text-sm text-red-600">{{ form.errors.name }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Position</label>
                <input v-model="form.position" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.position" class="text-sm text-red-600">{{ form.errors.position }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Photo URL</label>
                <input v-model="form.photo" type="text" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.photo" class="text-sm text-red-600">{{ form.errors.photo }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Term Start</label>
                <input v-model="form.term_start" type="date" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.term_start" class="text-sm text-red-600">{{ form.errors.term_start }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Term End</label>
                <input v-model="form.term_end" type="date" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.term_end" class="text-sm text-red-600">{{ form.errors.term_end }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Status</label>
                <select v-model="form.status" class="w-full rounded border px-3 py-2">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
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
