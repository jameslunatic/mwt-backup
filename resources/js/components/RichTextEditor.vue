<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';

// Lightweight Quill integration via CDN to avoid adding NPM deps immediately.
// This component will dynamically load Quill from CDN if not present.
// Emits HTML content through v-model.

const props = defineProps<{
    modelValue: string;
    placeholder?: string;
    compact?: boolean;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();

const editorEl = ref<HTMLDivElement | null>(null);
let quill: any = null;

function ensureQuillLoaded(): Promise<void> {
    return new Promise((resolve, reject) => {
        if ((window as any).Quill) return resolve();

        const link = document.createElement('link');
        link.rel = 'stylesheet';
        // Upgrade to Quill 2 to avoid deprecated DOM mutation events
        link.href = 'https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css';
        document.head.appendChild(link);

        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.min.js';
        script.async = true;
        script.onload = () => resolve();
        script.onerror = () => reject(new Error('Failed to load Quill'));
        document.body.appendChild(script);
    });
}

onMounted(async () => {
    await ensureQuillLoaded();
    const Quill = (window as any).Quill;
    if (!editorEl.value) return;

    quill = new Quill(editorEl.value, {
        theme: 'snow',
        placeholder: props.placeholder || 'Write your content... ',
        modules: {
            toolbar: [
                [{ header: [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                [{ script: 'sub' }, { script: 'super' }],
                [{ indent: '-1' }, { indent: '+1' }],
                [{ align: [] }],
                ['blockquote', 'code-block'],
                ['link', 'image', 'video'],
                ['clean'],
            ],
        },
    });

    // Set initial content
    if (props.modelValue) {
        quill.root.innerHTML = props.modelValue;
    }

    quill.on('text-change', () => {
        const html = quill.root.innerHTML;
        emit('update:modelValue', html);
    });
});

onBeforeUnmount(() => {
    quill = null;
});

// Keep external v-model in sync if changed programmatically
watch(
    () => props.modelValue,
    (val) => {
        if (!quill) return;
        const current = quill.root.innerHTML;
        if (val !== current) {
            quill.root.innerHTML = val || '';
        }
    },
);
</script>

<template>
    <div class="rte" :class="['rounded-lg border border-gray-300 bg-white dark:border-gray-600 dark:bg-gray-800', compact ? 'p-0' : 'p-0']">
        <div ref="editorEl" class="min-h-[220px]"></div>
    </div>
</template>

<style scoped>
/***** Improve contrast in dark mode *****/
:deep(.ql-toolbar.ql-snow) {
    border-color: var(--border, #e5e7eb);
}
:deep(.ql-container.ql-snow) {
    border: none;
}
:deep(.ql-editor) {
    min-height: 180px;
}

/* Dark mode refinement */
:global(.dark) :deep(.ql-toolbar.ql-snow) {
    background-color: #1f2937; /* gray-800 */
    border-color: #374151; /* gray-700 */
}

:global(.dark) :deep(.ql-container.ql-snow) {
    background-color: transparent;
    border-color: #374151; /* match toolbar border */
}

:global(.dark) :deep(.ql-editor) {
    color: #e5e7eb; /* gray-200 */
    background-color: #111827; /* gray-900 for better contrast with toolbar */
}

/* Placeholder color */
:global(.dark) :deep(.ql-editor.ql-blank::before) {
    color: #9ca3af; /* gray-400 */
}

/* Toolbar icons */
:global(.dark) :deep(.ql-snow .ql-stroke) {
    stroke: #e5e7eb; /* gray-200 */
}
:global(.dark) :deep(.ql-snow .ql-fill),
:global(.dark) :deep(.ql-snow .ql-stroke.ql-fill) {
    fill: #e5e7eb; /* gray-200 */
}

/* Button hover/active states for clarity */
:global(.dark) :deep(.ql-snow .ql-toolbar button:hover .ql-stroke),
:global(.dark) :deep(.ql-snow .ql-toolbar button:hover .ql-fill) {
    stroke: #bfdbfe; /* blue-200 */
    fill: #bfdbfe;
}
:global(.dark) :deep(.ql-snow .ql-toolbar button.ql-active .ql-stroke),
:global(.dark) :deep(.ql-snow .ql-toolbar button.ql-active .ql-fill) {
    stroke: #60a5fa; /* blue-400 */
    fill: #60a5fa;
}

/* Picker labels/text */
:global(.dark) :deep(.ql-snow .ql-picker-label) {
    color: #e5e7eb; /* gray-200 */
}

/* Pickers and dropdowns */
:global(.dark) :deep(.ql-snow .ql-picker) {
    color: #e5e7eb;
}
:global(.dark) :deep(.ql-snow .ql-picker-options) {
    background-color: #111827; /* gray-900 */
    border-color: #374151; /* gray-700 */
}
:global(.dark) :deep(.ql-snow .ql-picker-options .ql-picker-item.ql-selected),
:global(.dark) :deep(.ql-snow .ql-picker-options .ql-picker-item:hover) {
    color: #60a5fa; /* blue-400 */
}

/* Links */
:global(.dark) :deep(.ql-editor a) {
    color: #93c5fd; /* blue-300 */
}

/* Code block */
:global(.dark) :deep(.ql-snow .ql-editor pre.ql-syntax) {
    background-color: #0b1220; /* near slate-950 */
    color: #e5e7eb;
}

/* Tooltip (link editor) */
:global(.dark) :deep(.ql-snow .ql-tooltip) {
    background-color: #111827;
    color: #e5e7eb;
    border-color: #374151;
}
:global(.dark) :deep(.ql-snow .ql-tooltip input[type='text']) {
    background-color: #1f2937;
    color: #e5e7eb;
    border-color: #4b5563;
}
</style>

<!-- Unscoped overrides to ensure dark mode styles apply even if CDN CSS loads later -->
<style>
/* 1. Universal List Resets - Ensure no extra space is added by the list tags */
.prose ul,
.prose ol {
    margin-top: 0;
    margin-bottom: 0;
    /* Ensure list items wrap correctly without excessive margin/padding */
    padding-left: 1.5rem !important;
}

/* 2. Style for Nested Lists (ol or ul inside a list item li) */
.prose li > ol,
.prose li > ul {
    /* Remove padding and margin from the parent element */
    margin-top: 0 !important;
    margin-bottom: 0 !important;

    /* CRITICAL: Use a negative margin to pull the list markers left to counteract
       the parent <li>'s padding, and a corresponding padding-left for the content. */
    margin-left: -1.75rem !important;

    /* Add padding for the nested list content */
    padding-left: 4rem !important;
}

/* 3. Nested Marker Types */
.prose ol {
    /* Ensures primary numbering (1., 2., 3.) */
    list-style-type: decimal !important;
    padding-left: 1.5em !important;
}
.prose li > ol {
    /* Use letters for nested numbering (a., b., c.) for clarity */
    list-style-type: lower-alpha !important;
}
.prose li > ul {
    /* Use circles for nested bullet points */
    list-style-type: circle !important;
}

/* 4. Handling custom indentation classes (for simple indents, not nested lists) */
/* These classes are used when you click the indent button without creating a nested list. */
.prose .ql-indent-1 {
    padding-left: 3em !important;
}
.prose .ql-indent-2 {
    padding-left: 4.5em !important;
}
.prose .ql-indent-3 {
    padding-left: 6em !important;
}
/* Extend as needed if deep indentation is supported by your Quill toolbar */

/* Base minor tweaks */
.rte .ql-editor {
    min-height: 180px;
}

/* Dark mode explicit overrides */
.dark .rte .ql-toolbar.ql-snow {
    background-color: #1f2937; /* gray-800 */
    border-color: #374151; /* gray-700 */
}
.dark .rte .ql-container.ql-snow {
    background: transparent;
    border-color: #374151;
}
.dark .rte .ql-editor {
    background-color: #0f172a; /* slate-900 */
    color: #e5e7eb; /* gray-200 */
}
.dark .rte .ql-editor.ql-blank::before {
    color: #9ca3af;
}
.dark .rte .ql-snow .ql-stroke {
    stroke: #e5e7eb;
}
.dark .rte .ql-snow .ql-fill,
.dark .rte .ql-snow .ql-stroke.ql-fill {
    fill: #e5e7eb;
}
.dark .rte .ql-snow .ql-toolbar button:hover .ql-stroke,
.dark .rte .ql-snow .ql-toolbar button:hover .ql-fill {
    stroke: #bfdbfe;
    fill: #bfdbfe;
}
.dark .rte .ql-snow .ql-toolbar button.ql-active .ql-stroke,
.dark .rte .ql-snow .ql-toolbar button.ql-active .ql-fill {
    stroke: #60a5fa;
    fill: #60a5fa;
}
.dark .rte .ql-snow .ql-picker-label {
    color: #e5e7eb;
}
.dark .rte .ql-snow .ql-picker-options {
    background-color: #111827;
    border-color: #374151;
}
.dark .rte .ql-snow .ql-picker-options .ql-picker-item.ql-selected,
.dark .rte .ql-snow .ql-picker-options .ql-picker-item:hover {
    color: #60a5fa;
}
.dark .rte .ql-snow .ql-tooltip {
    background-color: #111827;
    color: #e5e7eb;
    border-color: #374151;
}
.dark .rte .ql-snow .ql-tooltip input[type='text'] {
    background-color: #1f2937;
    color: #e5e7eb;
    border-color: #4b5563;
}
.dark .rte .ql-snow .ql-editor pre.ql-syntax {
    background: #0b1220;
    color: #e5e7eb;
}
</style>
