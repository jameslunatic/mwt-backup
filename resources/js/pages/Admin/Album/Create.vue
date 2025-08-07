<template>
  <div>
    <Head title="Create Album" />
    <h1 class="mb-8 text-3xl font-bold">
      <Link class="text-indigo-400 hover:text-indigo-600" href="/admin/albums">Albums</Link>
      <span class="font-medium text-indigo-400">/</span> Create
    </h1>
    <div class="max-w-3xl overflow-hidden bg-white rounded-md shadow">
      <form @submit.prevent="store">
        <div class="flex flex-wrap p-8 -mb-8 -mr-6">
          <text-input v-model="form.title" :error="form.errors.title" class="w-full pb-8 pr-6" label="Title" />
          <textarea-input v-model="form.description" :error="form.errors.description" class="w-full pb-8 pr-6" label="Description" />
          <file-input v-model="form.cover_image" :error="form.errors.cover_image" class="w-full pb-8 pr-6" type="file" accept="image/*" label="Cover Image" />
        </div>
        <div class="flex items-center justify-end px-8 py-4 bg-gray-100 border-t border-gray-200">
          <loading-button :loading="form.processing" class="btn-indigo" type="submit">Create Album</loading-button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import FileInput from '@/Components/FileInput.vue'
import LoadingButton from '@/Components/LoadingButton.vue'
import TextInput from '@/Components/TextInput.vue'
import TextareaInput from '@/Components/TextareaInput.vue'

export default {
  components: {
    FileInput,
    Head,
    Link,
    LoadingButton,
    TextInput,
    TextareaInput,
  },
  layout: AdminLayout,
  remember: 'form',
  data() {
    return {
      form: this.$inertia.form({
        title: '',
        description: '',
        cover_image: null,
      }),
    }
  },
  methods: {
    store() {
      this.form.post('/admin/albums')
    },
  },
}
</script>
