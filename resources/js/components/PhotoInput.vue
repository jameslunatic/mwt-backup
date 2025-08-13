<script setup lang="ts">
import { ref, watch } from 'vue';
import { Upload, X, Image as ImageIcon } from 'lucide-vue-next';

interface Props {
    modelValue?: string | File | null;
    accept?: string;
    maxSize?: number; // in MB
    placeholder?: string;
    disabled?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    accept: 'image/*',
    maxSize: 5,
    placeholder: 'Click to upload or drag and drop',
    disabled: false
});

const emit = defineEmits<{
    'update:modelValue': [value: string | File | null];
}>();

const fileInput = ref<HTMLInputElement>();
const isDragOver = ref(false);
const previewUrl = ref<string | null>(null);
const error = ref<string | null>(null);

// Expose a safe runtime check for File in template
const isModelValueFile = () => {
    const FileCtor: any = (globalThis as any)?.File;
    return typeof FileCtor !== 'undefined' && props.modelValue instanceof FileCtor;
};

// Initialize/refresh preview URL when modelValue changes
watch(
    () => props.modelValue,
    (newValue) => {
        if (typeof newValue === 'string') {
            previewUrl.value = newValue;
            return;
        }
        const FileCtor: any = (globalThis as any)?.File;
        if (typeof FileCtor !== 'undefined' && newValue instanceof FileCtor) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewUrl.value = e.target?.result as string;
            };
            reader.readAsDataURL(newValue as any);
            return;
        }
        previewUrl.value = null;
    },
    { immediate: true }
);

const handleFileSelect = (files: FileList | null) => {
    if (!files || files.length === 0) return;
    
    const file = files[0];
    error.value = null;

    // Validate file type
    if (!file.type.startsWith('image/')) {
        error.value = 'Please select an image file';
        return;
    }

    // Validate file size
    if (file.size > props.maxSize * 1024 * 1024) {
        error.value = `File size must be less than ${props.maxSize}MB`;
        return;
    }

    emit('update:modelValue', file);
};

const handleInputChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    handleFileSelect(target.files);
};

const handleDrop = (event: DragEvent) => {
    event.preventDefault();
    isDragOver.value = false;
    
    if (props.disabled) return;
    
    handleFileSelect(event.dataTransfer?.files || null);
};

const handleDragOver = (event: DragEvent) => {
    event.preventDefault();
    if (!props.disabled) {
        isDragOver.value = true;
    }
};

const handleDragLeave = () => {
    isDragOver.value = false;
};

const openFileDialog = () => {
    if (!props.disabled) {
        fileInput.value?.click();
    }
};

const removeImage = () => {
    emit('update:modelValue', null);
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};
</script>

<template>
    <div class="space-y-2">
        <div
            :class="[
                'relative border-2 border-dashed rounded-lg transition-colors',
                isDragOver && !disabled ? 'border-blue-400 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-300 dark:border-gray-600',
                disabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer hover:border-gray-400 dark:hover:border-gray-500',
                error ? 'border-red-300 dark:border-red-600' : ''
            ]"
            @click="openFileDialog"
            @drop="handleDrop"
            @dragover="handleDragOver"
            @dragleave="handleDragLeave"
        >
            <input
                ref="fileInput"
                type="file"
                :accept="accept"
                :disabled="disabled"
                class="hidden"
                @change="handleInputChange"
            />

            <!-- Preview Image -->
            <div v-if="previewUrl" class="relative">
                <img
                    :src="previewUrl"
                    alt="Preview"
                    class="w-full h-48 object-cover rounded-lg"
                />
                <button
                    v-if="!disabled"
                    type="button"
                    class="absolute top-2 right-2 p-1 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors"
                    @click.stop="removeImage"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>

            <!-- Upload Area -->
            <div v-else class="p-8 text-center">
                <div class="flex flex-col items-center space-y-4">
                    <div :class="[
                        'p-4 rounded-full',
                        isDragOver && !disabled ? 'bg-blue-100 dark:bg-blue-900/30' : 'bg-gray-100 dark:bg-gray-700'
                    ]">
                        <Upload :class="[
                            'h-8 w-8',
                            isDragOver && !disabled ? 'text-blue-500' : 'text-gray-400 dark:text-gray-500'
                        ]" />
                    </div>
                    
                    <div class="space-y-2">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ placeholder }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            PNG, JPG, GIF up to {{ maxSize }}MB
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Error Message -->
        <p v-if="error" class="text-sm text-red-600 dark:text-red-400">
            {{ error }}
        </p>

        <!-- File Info -->
        <div v-if="isModelValueFile()" class="flex items-center space-x-2 text-sm text-gray-600 dark:text-gray-400">
            <ImageIcon class="h-4 w-4" />
            <span>{{ modelValue.name }}</span>
            <span class="text-xs">
                ({{ Math.round(modelValue.size / 1024) }}KB)
            </span>
        </div>
    </div>
</template>
