<script setup lang="ts">
import { ref, computed } from 'vue';
import { 
    Upload, 
    Link, 
    Clipboard, 
    X, 
    Image as ImageIcon,
    AlertCircle,
    CheckCircle
} from 'lucide-vue-next';

interface Props {
    modelValue?: string;
    label?: string;
    placeholder?: string;
    error?: string;
    required?: boolean;
    aspectRatio?: string; // e.g., '16/9', '1/1', '4/3'
    accept?: string; // MIME types for file input
    maxSize?: number; // Max file size in MB
    helpText?: string; // Help text to show below the input
}

const props = withDefaults(defineProps<Props>(), {
    modelValue: '',
    label: 'Photo',
    placeholder: 'Enter photo URL or upload an image',
    error: '',
    required: false,
    aspectRatio: '16/9',
    accept: 'image/*',
    maxSize: 10, // 10MB
    helpText: ''
});

const emit = defineEmits<{
    'update:modelValue': [value: string];
    'error': [message: string];
    'upload:start': [file: File];
    'upload:complete': [url: string];
    'upload:error': [error: Error];
}>();

const inputMode = ref<'url' | 'upload' | 'clipboard'>('url');
const fileInput = ref<HTMLInputElement>();
const isDragOver = ref(false);
const isUploading = ref(false);
const clipboardMessage = ref('');
const showClipboardMessage = ref(false);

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
    uploadFile(file);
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

function uploadFile(file: File) {
    if (!file.type.startsWith('image/')) {
        alert('Please select an image file');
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
}

// Drag and drop handling
function handleDragOver(event: DragEvent) {
    event.preventDefault();
    isDragOver.value = true;
}

function handleDragLeave(event: DragEvent) {
    event.preventDefault();
    isDragOver.value = false;
}

function handleDrop(event: DragEvent) {
    event.preventDefault();
    isDragOver.value = false;
    
    const files = event.dataTransfer?.files;
    if (files && files.length > 0) {
        uploadFile(files[0]);
    }
}

// Clipboard paste handling
async function handlePaste(event: ClipboardEvent) {
    const items = event.clipboardData?.items;
    if (!items) return;

    for (const item of items) {
        if (item.type.startsWith('image/')) {
            const file = item.getAsFile();
            if (file) {
                uploadFile(file);
                showClipboardSuccess('Image pasted successfully!');
                return;
            }
        }
    }
}

function showClipboardSuccess(message: string) {
    clipboardMessage.value = message;
    showClipboardMessage.value = true;
    setTimeout(() => {
        showClipboardMessage.value = false;
    }, 3000);
}

// Clear photo
function clearPhoto() {
    photoUrl.value = '';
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
</script>

<template>
    <div class="space-y-3">
        <label v-if="label" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ label }} <span v-if="required" class="text-red-500">*</span>
        </label>
        
        <!-- Input Mode Tabs -->
        <div class="flex space-x-1 rounded-lg border border-gray-200 bg-gray-50 p-1 dark:border-gray-600 dark:bg-gray-700">
            <button
                type="button"
                @click="inputMode = 'url'"
                :class="[
                    'flex-1 rounded-md px-3 py-2 text-xs font-medium transition-colors',
                    inputMode === 'url'
                        ? 'bg-white text-blue-600 shadow-sm dark:bg-gray-600 dark:text-blue-400'
                        : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'
                ]"
            >
                <Link class="mr-1 h-3 w-3" />
                URL
            </button>
            <button
                type="button"
                @click="inputMode = 'upload'; triggerFileInput()"
                :class="[
                    'flex-1 rounded-md px-3 py-2 text-xs font-medium transition-colors',
                    inputMode === 'upload'
                        ? 'bg-white text-blue-600 shadow-sm dark:bg-gray-600 dark:text-blue-400'
                        : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'
                ]"
            >
                <Upload class="mr-1 h-3 w-3" />
                Upload
            </button>
            <button
                type="button"
                @click="inputMode = 'clipboard'"
                :class="[
                    'flex-1 rounded-md px-3 py-2 text-xs font-medium transition-colors',
                    inputMode === 'clipboard'
                        ? 'bg-white text-blue-600 shadow-sm dark:bg-gray-600 dark:text-blue-400'
                        : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'
                ]"
            >
                <Clipboard class="mr-1 h-3 w-3" />
                Paste
            </button>
        </div>

        <!-- URL Input -->
        <div v-if="inputMode === 'url'" class="space-y-2">
            <div class="relative">
                <input
                    v-model="photoUrl"
                    type="url"
                    :placeholder="placeholder"
                    :class="inputClasses"
                />
                <button
                    v-if="photoUrl"
                    type="button"
                    @click="clearPhoto"
                    class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>
        </div>

        <!-- File Upload -->
        <div v-if="inputMode === 'upload'" class="space-y-2">
            <input
                ref="fileInput"
                type="file"
                accept="image/*"
                @change="handleFileUpload"
                class="hidden"
            />
            
            <div
                @dragover="handleDragOver"
                @dragleave="handleDragLeave"
                @drop="handleDrop"
                :class="[
                    'relative rounded-lg border-2 border-dashed p-6 text-center transition-colors',
                    isDragOver
                        ? 'border-blue-400 bg-blue-50 dark:border-blue-500 dark:bg-blue-900/20'
                        : 'border-gray-300 bg-gray-50 dark:border-gray-600 dark:bg-gray-700'
                ]"
            >
                <div v-if="isUploading" class="flex items-center justify-center">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">Uploading...</span>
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
        <div v-if="error" class="mt-1 flex items-start gap-2 text-sm text-red-600 dark:text-red-400">
            <AlertCircle class="mt-0.5 h-4 w-4 flex-shrink-0" />
            <span>{{ error }}</span>
        </div>
        
        <!-- Help Text -->
        <p v-if="helpText" :id="`${$attrs.id}-help`" class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            {{ helpText }}
        </p>

        <!-- Clipboard Success Message -->
        <div
            v-if="showClipboardMessage"
            class="flex items-center gap-2 rounded-lg bg-green-50 p-3 text-sm text-green-800 dark:bg-green-900/20 dark:text-green-200"
        >
            <CheckCircle class="h-4 w-4" />
            {{ clipboardMessage }}
        </div>
    </div>
</template> 