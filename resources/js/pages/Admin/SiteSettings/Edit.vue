<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
const settings = usePage().props.settings as any;
const form = useForm({
    site_title: settings.site_title,
    logo: settings.logo,
    contact: settings.contact,
    links: settings.links,
});
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Edit Site Settings</h1>
                <Link href="/admin/sitesettings" class="text-blue-600 hover:underline">Back to Settings</Link>
            </div>
        </template>
        <form @submit.prevent="form.patch('/admin/sitesettings')" class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow">
            <div>
                <label class="mb-1 block font-semibold">Site Title</label>
                <input v-model="form.site_title" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.site_title" class="text-sm text-red-600">{{ form.errors.site_title }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Logo URL</label>
                <input v-model="form.logo" type="text" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.logo" class="text-sm text-red-600">{{ form.errors.logo }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Contact</label>
                <input v-model="form.contact" type="text" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.contact" class="text-sm text-red-600">{{ form.errors.contact }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Links (JSON or comma-separated)</label>
                <textarea v-model="form.links" class="w-full rounded border px-3 py-2" rows="3"></textarea>
                <div v-if="form.errors.links" class="text-sm text-red-600">{{ form.errors.links }}</div>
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
