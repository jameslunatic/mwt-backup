<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const form = useForm({
    file: null as File | null,
    title: '',
    alt: '',
    type: 'image',
});

const fileInput = ref<HTMLInputElement | null>(null);

async function submit() {
  await form.post('/admin/media', { 
    forceFormData: true,
    onSuccess: () => {
      // Reset form or file input if needed
      form.reset('file'); 
      if (fileInput.value) fileInput.value.value = '';
    }
  });
}
</script>

<template>
    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold">Upload Media</h1>
                <Link href="/admin/media" class="text-blue-600 hover:underline">Back to Media</Link>
            </div>
        </template>
        <form
            @submit.prevent="submit"
            class="mx-auto mt-8 max-w-2xl space-y-6 rounded bg-white p-8 shadow"
            enctype="multipart/form-data"
        >
            <div>
                <label class="mb-1 block font-semibold">File</label>
                <input
                    type="file"
                    ref="fileInput"
                    @change="(e) => {
                        const input = e.target as HTMLInputElement;
                        if (input?.files && input.files[0]) form.file = input.files[0];
                    }"
                    class="w-full rounded border px-3 py-2"
                    required
                />
                <div v-if="form.errors.file" class="text-sm text-red-600">{{ form.errors.file }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Title</label>
                <input v-model="form.title" type="text" class="w-full rounded border px-3 py-2" required />
                <div v-if="form.errors.title" class="text-sm text-red-600">{{ form.errors.title }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Alt Text</label>
                <input v-model="form.alt" type="text" class="w-full rounded border px-3 py-2" />
                <div v-if="form.errors.alt" class="text-sm text-red-600">{{ form.errors.alt }}</div>
            </div>
            <div>
                <label class="mb-1 block font-semibold">Type</label>
                <select v-model="form.type" class="w-full rounded border px-3 py-2">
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
                    Upload
                </button>
            </div>
        </form>
    </AppLayout>
</template>
