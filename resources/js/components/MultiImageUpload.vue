<template>
  <div class="space-y-4">
    <!-- Main Image -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
        Main Image *
      </label>
      <PhotoInput v-model="modelValue.mainImage" />
    </div>

    <!-- Additional Images -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
        Additional Images
      </label>
      <div class="space-y-2">
        <div
          v-for="(image, index) in modelValue.additionalImages"
          :key="index"
          class="flex items-center gap-2"
        >
          <PhotoInput
            v-model="modelValue.additionalImages[index]"
            class="flex-1"
          />
          <button
            type="button"
            @click="removeImage(index)"
            class="rounded-md bg-red-100 p-2 text-red-600 hover:bg-red-200 dark:bg-red-900 dark:text-red-400 dark:hover:bg-red-800"
          >
            <Trash2 class="h-4 w-4" />
          </button>
        </div>
        
        <button
          type="button"
          @click="addImage"
          class="inline-flex items-center gap-2 rounded-lg border border-dashed border-gray-300 px-4 py-2 text-sm text-gray-600 hover:border-gray-400 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-400 dark:hover:border-gray-500 dark:hover:bg-gray-800"
        >
          <Plus class="h-4 w-4" />
          Add Image
        </button>
      </div>
    </div>

    <!-- Image Preview Grid -->
    <div v-if="hasImages" class="grid grid-cols-2 gap-2 sm:grid-cols-3">
      <div
        v-if="modelValue.mainImage"
        class="relative aspect-square overflow-hidden rounded-lg border-2 border-blue-500"
      >
        <img
          :src="modelValue.mainImage"
          alt="Main image"
          class="h-full w-full object-cover"
        />
        <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
          <span class="text-xs font-medium text-white">Main</span>
        </div>
      </div>
      
      <div
        v-for="(image, index) in modelValue.additionalImages"
        :key="index"
        class="relative aspect-square overflow-hidden rounded-lg border"
      >
        <img
          v-if="image"
          :src="image"
          :alt="`Additional image ${index + 1}`"
          class="h-full w-full object-cover"
        />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import PhotoInput from '@/components/PhotoInput.vue';
import { Plus, Trash2 } from 'lucide-vue-next';

interface ImageUploadModel {
  mainImage: string;
  additionalImages: string[];
}

const props = defineProps<{
  modelValue: ImageUploadModel;
}>();

const emit = defineEmits<{
  'update:modelValue': [value: ImageUploadModel];
}>();

const hasImages = computed(() => {
  return props.modelValue.mainImage || props.modelValue.additionalImages.length > 0;
});

const addImage = () => {
  const newValue = {
    ...props.modelValue,
    additionalImages: [...props.modelValue.additionalImages, '']
  };
  emit('update:modelValue', newValue);
};

const removeImage = (index: number) => {
  const newValue = {
    ...props.modelValue,
    additionalImages: props.modelValue.additionalImages.filter((_, i) => i !== index)
  };
  emit('update:modelValue', newValue);
};
</script>
