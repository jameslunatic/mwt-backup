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
<<<<<<< HEAD
            <div>
                <label class="mb-1 block font-semibold">Photo URL</label>
                <input v-model="form.photo" type="text" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.photo" class="text-sm text-red-600">{{ form.errors.photo }}</div>
=======

            <!-- Photo and Bio -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="mb-6 flex items-center gap-3">
                    <div class="rounded-lg bg-purple-100 p-2 dark:bg-purple-900">
                        <Camera class="h-5 w-5 text-purple-600 dark:text-purple-400" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Photo & Biography</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Add a photo and brief biography</p>
                    </div>
                </div>
                
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <PhotoInput
                            v-model="form.photo"
                            label="Profile Photo"
                            placeholder="Enter photo URL, upload an image, or paste from clipboard"
                            :error="form.errors.photo"
                            aspect-ratio="1/1"
                            accept="image/png,image/jpeg,image/webp"
                            :required="true"
                            help-text="Recommended size: 400x400px (1:1 aspect ratio)"
                            @error="(message) => { form.errors.photo = message }"
                        />
                    </div>
                    
                    <div class="space-y-2">
                        <label for="order" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Display Order
                        </label>
                        <input
                            id="order"
                            v-model="form.order"
                            type="number"
                            min="0"
                            placeholder="0"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                        <p class="text-xs text-gray-500 dark:text-gray-400">Lower numbers appear first</p>
                        <div v-if="form.errors.order" class="text-sm text-red-600">
                            {{ form.errors.order }}
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 space-y-2">
                    <label for="bio" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Biography
                    </label>
                    <textarea
                        id="bio"
                        v-model="form.bio"
                        rows="4"
                        placeholder="Enter a brief biography or description of the person's role and responsibilities..."
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                    ></textarea>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Provide a brief description of the person's role, experience, or achievements</p>
                    <div v-if="form.errors.bio" class="text-sm text-red-600">
                        {{ form.errors.bio }}
                    </div>
                </div>
>>>>>>> e00940b6d0cf013ffb54754aacb246cd111f59f7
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
