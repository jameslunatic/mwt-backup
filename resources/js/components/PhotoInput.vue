<script setup lang="ts">
import { ref, watch, computed } from 'vue';
import { Upload, X, Image as ImageIcon, AlertCircle, Clipboard } from 'lucide-vue-next';

interface Props {
    modelValue?: string | File | null;
    label?: string;
    placeholder?: string;
    error?: string;
    required?: boolean;
    aspectRatio?: string; // e.g., '16/9', '1/1', '4/3'
    accept?: string; // MIME types for file input
    maxSize?: number; // Max file size in MB
    helpText?: string; // Help text to show below the input
    disabled?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    modelValue: '',
    label: 'Photo',
    placeholder: 'Click to upload or drag and drop',
    error: '',
    required: false,
    aspectRatio: '16/9',
    accept: 'image/*',
    maxSize: 10, // 10MB
    helpText: '',
    disabled: false
});

const emit = defineEmits<{
    'update:modelValue': [value: string | File | null];
    'error': [message: string];
    'upload:start': [file: File];
    'upload:complete': [url: string];
    'upload:error': [error: Error];
}>();

const fileInput = ref<HTMLInputElement>();
const isDragOver = ref(false);
const previewUrl = ref<string | null>(null);
const error = ref<string | null>(null);
const isUploading = ref(false);
const inputMode = ref<'url' | 'file' | 'clipboard'>('url');

const photoUrl = computed({
    get: () => props.modelValue,
    set: (value) => {
        emit('update:modelValue', value);
        // Reset file input when URL is set directly
        if (fileInput.value) {
            fileInput.value.value = '';
        }
    }
});

// Track if we have a valid photo
const hasPhoto = computed(() => !!photoUrl.value);

const inputClasses = computed(() => {
    const baseClasses = 'w-full rounded-lg border bg-white px-3 py-2 text-sm focus:outline-none dark:bg-gray-700 dark:text-white dark:placeholder-gray-400';
    const errorClasses = 'border-red-300 focus:border-red-500 focus:ring-2 focus:ring-red-500 dark:border-red-600';
    const normalClasses = 'border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600';
    
    return props.error ? `${baseClasses} ${errorClasses}` : `${baseClasses} ${normalClasses}`;
});

// Initialize preview URL if modelValue is a string (existing image URL)
watch(() => props.modelValue, (newValue) => {
    if (typeof newValue === 'string') {
        previewUrl.value = newValue;
    } else if (newValue instanceof File) {
        const reader = new FileReader();
        reader.onload = (e) => {
            previewUrl.value = e.target?.result as string;
        };
        reader.readAsDataURL(newValue);
    } else {
        previewUrl.value = null;
    }
}, { immediate: true });

// File upload handling
function handleFileUpload(event: Event) {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    
    if (!file) return;
    
    // Validate file type
    if (!file.type.startsWith('image/')) {
        emit('error', 'Please select a valid image file');
        return;
    }
    
    // Validate file size (convert MB to bytes)
    const maxSizeBytes = props.maxSize * 1024 * 1024;
    if (file.size > maxSizeBytes) {
        emit('error', `File is too large. Maximum size is ${props.maxSize}MB`);
        return;
    }
    
    emit('upload:start', file);
    // Note: uploadFile function should be implemented by parent component
}

// Handle image load errors
function handleImageError(event: Event) {
    const img = event.target as HTMLImageElement;
    img.style.display = 'none';
    // Show a placeholder when image fails to load
    const placeholder = document.createElement('div');
    placeholder.className = 'h-full w-full flex items-center justify-center bg-gray-100 dark:bg-gray-700 text-gray-400 text-xs text-center p-2';
    placeholder.innerHTML = 'Unable to load image';
    placeholder.setAttribute('aria-live', 'polite');
    img.parentNode?.insertBefore(placeholder, img);
    img.remove();
    
    // Emit error event
    emit('error', 'Failed to load image. The URL may be invalid or the image may have been removed.');
}

// Handle successful image load
function handleImageLoad(event: Event) {
    const img = event.target as HTMLImageElement;
    img.style.display = 'block';
}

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

    // If it's a local file, create a preview URL
    if (file instanceof File) {
        const reader = new FileReader();
        reader.onload = (e) => {
            photoUrl.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }

    isUploading.value = true;
    
    // Create FormData for file upload
    const formData = new FormData();
    formData.append('photo', file);
    
    // Add file info to form data
    formData.append('file_name', file.name);
    formData.append('file_size', file.size.toString());
    formData.append('file_type', file.type);
    
    // Upload to server
    fetch('/admin/media/upload', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        // Important for tracking upload progress in the future
        // signal: AbortSignal.timeout(30000) // 30 second timeout
    })
    .then(async response => {
        if (!response.ok) {
            const error = await response.json();
            throw new Error(error.message || 'Upload failed');
        }
        return response.json();
    })
    .then(data => {
        if (data.success && data.url) {
            // Only update the URL if the upload was successful
            photoUrl.value = data.url;
            inputMode.value = 'url';
        } else {
            throw new Error(data.message || 'Upload failed');
        }
    })
    .catch(error => {
        console.error('Upload error:', error);
        alert(error.message || 'Upload failed. Please try again.');
        // Don't clear the preview if there was an error
        if (!photoUrl.value && fileInput.value) {
            fileInput.value.value = '';
        }
    })
    .finally(() => {
        isUploading.value = false;
    });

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
    // Reset to URL input mode when clearing
    inputMode.value = 'url';
}

// Trigger file input
function triggerFileInput() {
    fileInput.value?.click();
}

// Handle clipboard paste
function handlePaste(event: ClipboardEvent) {
    const items = event.clipboardData?.items;
    if (!items) return;
    
    for (let i = 0; i < items.length; i++) {
        if (items[i].type.indexOf('image') !== -1) {
            const file = items[i].getAsFile();
            if (file) {
                handleFileSelect(new DataTransfer().files);
                break;
            }
        }
    }
}

// Clear photo
function clearPhoto() {
    photoUrl.value = '';
    if (fileInput.value) {
        fileInput.value.value = '';
    }
    inputMode.value = 'url';
}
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
                <div v-else>
                    <Upload class="mx-auto h-8 w-8 text-gray-400" />
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                        <button
                            type="button"
                            @click="triggerFileInput"
                            class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                        >
                            Click to upload
                        </button>
                        or drag and drop
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF up to 10MB</p>
                </div>
            </div>
        </div>

        <!-- Clipboard Paste -->
        <div v-if="inputMode === 'clipboard'" class="space-y-2">
            <div
                @paste="handlePaste"
                class="rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 p-6 text-center dark:border-gray-600 dark:bg-gray-700"
            >
                <Clipboard class="mx-auto h-8 w-8 text-gray-400" />
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Press <kbd class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">Ctrl+V</kbd> 
                    or <kbd class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">Cmd+V</kbd> 
                    to paste an image
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Copy an image to your clipboard first</p>
            </div>
        </div>

        <!-- Photo Preview -->
        <div v-if="hasPhoto" class="space-y-2">
            <div class="relative inline-block">
                <div 
                    :class="[
                        'overflow-hidden rounded-lg border border-gray-200 dark:border-gray-600',
                        aspectRatio === '1/1' ? 'aspect-square' : 
                        aspectRatio === '4/3' ? 'aspect-[4/3]' : 'aspect-video'
                    ]"
                >
                    <img
                        :src="photoUrl"
                        :alt="label || 'Preview image'"
                        class="h-full w-full object-cover"
                        @error="handleImageError"
                        @load="handleImageLoad"
                        :aria-describedby="`${$attrs.id}-help`"
                    />
                </div>
                <button
                    type="button"
                    @click="clearPhoto"
                    class="absolute -top-2 -right-2 rounded-full bg-red-500 p-1 text-white hover:bg-red-600 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                    :aria-label="`Remove ${label || 'image'}`"
                >
                    <X class="h-3 w-3" />
                </button>
            </div>
        </div>

        <!-- Error Message -->
        <div v-if="error || props.error" class="mt-1 flex items-start gap-2 text-sm text-red-600 dark:text-red-400">
            <AlertCircle class="mt-0.5 h-4 w-4 flex-shrink-0" />
            <span>{{ error || props.error }}</span>
        </div>
        
        <!-- Help Text -->
        <p v-if="helpText" :id="`${$attrs.id}-help`" class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            {{ helpText }}
        </p>

        <!-- File Info -->
        <div v-if="props.modelValue instanceof File" class="flex items-center space-x-2 text-sm text-gray-600 dark:text-gray-400">
            <ImageIcon class="h-4 w-4" />
            <span>{{ (props.modelValue as File).name }}</span>
            <span class="text-xs">
                ({{ Math.round((props.modelValue as File).size / 1024) }}KB)
            </span>
        </div>
    </div>
</template>
