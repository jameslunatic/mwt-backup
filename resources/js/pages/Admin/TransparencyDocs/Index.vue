<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';

interface TransparencyDoc {
  id: number;
  title: string;
  published_at: string;
  status: string;
}

interface Pagination<T> {
  data: T[];
  prev_page_url?: string | null;
  next_page_url?: string | null;
}

const { props } = usePage();
const transparencyDocs = props.transparencyDocs as Pagination<TransparencyDoc>;
</script>

<template>
  <AppLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold">Transparency Documents</h1>
        <Link href="/admin/transparency/create" class="text-blue-600 hover:underline">Add New Document</Link>
      </div>
    </template>

    <div class="mt-6">
      <table class="min-w-full divide-y divide-gray-200 border">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Published At</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3"></th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr v-for="doc in transparencyDocs.data" :key="doc.id">
            <td class="px-6 py-4 whitespace-nowrap">{{ doc.title }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ new Date(doc.published_at).toLocaleDateString() }}</td>
            <td class="px-6 py-4 whitespace-nowrap capitalize">{{ doc.status }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
              <Link :href="`/admin/transparency/${doc.id}/edit`" class="text-indigo-600 hover:text-indigo-900">Edit</Link>
            </td>
          </tr>
        </tbody>
      </table>

      <div class="mt-4">
        <button
          v-if="transparencyDocs.prev_page_url"
          @click="$inertia.get(transparencyDocs.prev_page_url)"
          class="mr-2 rounded bg-gray-300 px-3 py-1"
        >
          Previous
        </button>
        <button
          v-if="transparencyDocs.next_page_url"
          @click="$inertia.get(transparencyDocs.next_page_url)"
          class="rounded bg-gray-300 px-3 py-1"
        >
          Next
        </button>
      </div>
    </div>
  </AppLayout>
</template>
