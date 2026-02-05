<script setup lang="ts">
import { computed } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

const props = defineProps({
    transparencydoc: Object,
    storageUrl: String,
    from: [String, null],
    backUrl: String,
    metaTitle: String,
    metaDescription: String,
});

const fileUrl = computed(() => (props.transparencydoc?.file?.path ? `${props.storageUrl}${props.transparencydoc.file.path}` : null));

const formatDate = (dateString: string | null) => {
    if (!dateString) return 'N/A';
    try {
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        });
    } catch (e) {
        return 'Invalid Date';
    }
};

const getFileSize = (bytes: number | null) => {
    if (!bytes) return '';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

const fromLabel = computed(() => {
    switch (props.from) {
        case 'registration':
            return 'Certificate of Registration';
        case 'safety':
            return 'Safety Seal';
        case 'citizencharter':
            return "Citizen's Charter";
        default:
            return 'Transparency';
    }
});
</script>

<template>
    <TopBar />
    <MastHead />

    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <div class="mb-6 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a :href="props.backUrl" class="text-sm text-blue-600 hover:underline">← Back to {{ fromLabel }}</a>
                </div>
                <!-- <div class="flex items-center space-x-3">
                    <a
                        v-if="fileUrl"
                        :href="fileUrl"
                        target="_blank"
                        class="inline-flex items-center rounded bg-blue-600 px-3 py-1 text-xs font-medium text-white hover:bg-blue-700"
                        >Open</a
                    >
                    <a
                        v-if="fileUrl"
                        :href="fileUrl"
                        download
                        class="inline-flex items-center rounded bg-green-600 px-3 py-1 text-xs font-medium text-white hover:bg-green-700"
                        >Download</a
                    >
                </div> -->
            </div>

            <div class="grid gap-8 lg:grid-cols-4">
                <div class="lg:col-span-3">
                    <div class="rounded-lg bg-white p-6 shadow">
                        <h1 class="mb-2 text-2xl font-bold text-gray-900">{{ props.transparencydoc?.title }}</h1>
                        <p class="mb-4 text-xs text-gray-500">
                            {{ props.transparencydoc?.subcategory ? props.transparencydoc.subcategory.replace(/[-_]/g, ' ') : ''
                            }}{{ props.transparencydoc?.subcategory ? ' • ' : ''
                            }}{{ formatDate(props.transparencydoc?.published_at || props.transparencydoc?.date) }}
                        </p>
                        <div class="prose max-w-none text-sm text-gray-700" v-html="props.transparencydoc?.description"></div>

                        <div class="mt-6">
                            <div v-if="fileUrl && props.transparencydoc?.file?.mime_type && props.transparencydoc.file.mime_type.includes('pdf')">
                                <iframe :src="fileUrl" class="h-[800px] w-full rounded border"></iframe>
                            </div>
                            <div v-else-if="fileUrl" class="mt-4 rounded border p-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ props.transparencydoc?.file?.original_name || 'Attached File' }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ props.transparencydoc?.file?.mime_type || '' }} •
                                            {{ getFileSize(props.transparencydoc?.file?.size || null) }}
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <a :href="fileUrl" target="_blank" class="text-sm text-blue-600 hover:underline">Open</a>
                                        <a :href="fileUrl" download class="text-sm text-green-600 hover:underline">Download</a>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="mt-4 text-sm text-gray-500">No file attached.</div>
                        </div>
                    </div>
                </div>
                <RightSideBar />
            </div>
        </div>
    </div>

    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
</template>
