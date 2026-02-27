<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Plus, Save, Trash2 } from 'lucide-vue-next';

const history = usePage().props.history as any;

const form = useForm({
    primary_image: history?.primary_image || { title: '', excerpt: '', image: '' },
    early_beginnings: history?.early_beginnings || [],
    historical_milestone: history?.historical_milestone || [],
    spanish_period: history?.spanish_period || {
        time_period: '',
        description: '',
        image: '',
        image_excerpt: '',
        key_developments: [],
        cultural_impact: '',
    },
    american_period: history?.american_period || {
        time_period: '',
        description: '',
        image: '',
        image_excerpt: '',
    },
    post_independence: history?.post_independence || {
        time_period: '',
        description: '',
        highlights: [
            { year: '', feat: '', excerpt: '' },
            { year: '', feat: '', excerpt: '' },
            { year: '', feat: '', excerpt: '' },
        ],
    },
    modern_developments: history?.modern_developments || {
        time_period: '',
        description: '',
        image: '',
        image_excerpt: '',
        highlights: [
            { year: '', feat: '' },
            { year: '', feat: '' },
            { year: '', feat: '' },
            { year: '', feat: '' },
        ],
    },
    heritage_traditions: history?.heritage_traditions || {
        highlights: [
            { image: '', title: '', description: '' },
            { image: '', title: '', description: '' },
            { image: '', title: '', description: '' },
        ],
        heritage_description: '',
    },
    historical_timeline: history?.historical_timeline || [],
});

const addKeyDevelopment = () => {
    if (form.spanish_period.key_developments.length < 6) {
        form.spanish_period.key_developments.push({ year: '', description: '' });
    }
};

const removeKeyDevelopment = (index: number) => {
    form.spanish_period.key_developments.splice(index, 1);
};

const addTimelineEvent = () => {
    form.historical_timeline.push({ year: '', event: '' });
};

const removeTimelineEvent = (index: number) => {
    form.historical_timeline.splice(index, 1);
};

const handleSubmit = () => {
    form.patch(`/admin/about/history`, {
        preserveScroll: true,
        onSuccess: () => console.log('Updated successfully'),
        onError: (errors) => console.error(errors),
    });
};
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: route('admin.dashboard') },
            { title: 'Site Settings', href: route('admin.sitesettings.index') },
            { title: 'Edit History Information', href: route('admin.about.history.edit') },
        ]"
    >
        <PageHeader title="Edit History Information" subtitle="Update municipality historical milestones and heritage">
            <template #actions>
                <Link
                    href="/admin/sitesettings"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    <ArrowLeft class="mr-2 h-4 w-4" />
                    Back
                </Link>
            </template>
        </PageHeader>

        <form @submit.prevent="handleSubmit" class="mx-auto max-w-4xl space-y-6">
            <!-- Primary Image Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Primary Image</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Title </label>
                        <input
                            v-model="form.primary_image.title"
                            type="text"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Excerpt </label>
                        <textarea
                            v-model="form.primary_image.excerpt"
                            rows="2"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image URL </label>
                        <input
                            v-model="form.primary_image.image"
                            type="text"
                            placeholder="/images/..."
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                </div>
            </div>

            <!-- Spanish Period Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Spanish Period</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Time Period </label>
                        <input
                            v-model="form.spanish_period.time_period"
                            type="text"
                            placeholder="e.g., 1847 - 1898"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Description </label>
                        <textarea
                            v-model="form.spanish_period.description"
                            rows="6"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image URL </label>
                        <input
                            v-model="form.spanish_period.image"
                            type="text"
                            placeholder="/images/..."
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image Excerpt </label>
                        <input
                            v-model="form.spanish_period.image_excerpt"
                            type="text"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Cultural Impact </label>
                        <textarea
                            v-model="form.spanish_period.cultural_impact"
                            rows="3"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <!-- Key Developments (up to 6) -->
                    <div>
                        <div class="flex items-center justify-between">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Key Developments (up to 6) </label>
                            <button
                                v-if="form.spanish_period.key_developments.length < 6"
                                type="button"
                                @click="addKeyDevelopment"
                                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-2 py-1 text-xs font-medium text-white shadow-sm hover:bg-blue-700"
                            >
                                <Plus class="h-3 w-3" />
                                Add
                            </button>
                        </div>
                        <div class="mt-2 space-y-3">
                            <div
                                v-for="(dev, index) in form.spanish_period.key_developments"
                                :key="index"
                                class="rounded-lg border border-gray-300 p-3 dark:border-gray-600"
                            >
                                <div class="grid grid-cols-3 gap-2">
                                    <input
                                        v-model="form.spanish_period.key_developments[index].year"
                                        type="text"
                                        placeholder="Year"
                                        class="rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    />
                                    <input
                                        v-model="form.spanish_period.key_developments[index].description"
                                        type="text"
                                        placeholder="Description"
                                        class="col-span-2 rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    />
                                    <button
                                        type="button"
                                        @click="removeKeyDevelopment(index)"
                                        class="col-span-3 inline-flex items-center justify-center rounded-md border border-red-300 bg-red-50 py-1 text-red-600 hover:bg-red-100 dark:border-red-700 dark:bg-red-900/20 dark:text-red-400"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- American Period Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">American Period</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Time Period </label>
                        <input
                            v-model="form.american_period.time_period"
                            type="text"
                            placeholder="e.g., 1898 - 1946"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Description </label>
                        <textarea
                            v-model="form.american_period.description"
                            rows="6"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image URL </label>
                        <input
                            v-model="form.american_period.image"
                            type="text"
                            placeholder="/images/..."
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image Excerpt </label>
                        <input
                            v-model="form.american_period.image_excerpt"
                            type="text"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                </div>
            </div>

            <!-- Post Independence Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Post Independence (3 highlights)</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Time Period </label>
                        <input
                            v-model="form.post_independence.time_period"
                            type="text"
                            placeholder="e.g., 1946 - 1980s"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Description </label>
                        <textarea
                            v-model="form.post_independence.description"
                            rows="6"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <!-- Highlights (exactly 3) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Highlights (3 items) </label>
                        <div class="mt-2 space-y-3">
                            <div
                                v-for="(highlight, index) in form.post_independence.highlights"
                                :key="index"
                                class="rounded-lg border border-gray-300 p-3 dark:border-gray-600"
                            >
                                <div class="grid grid-cols-3 gap-2">
                                    <input
                                        v-model="form.post_independence.highlights[index].year"
                                        type="text"
                                        placeholder="Year"
                                        class="rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    />
                                    <input
                                        v-model="form.post_independence.highlights[index].feat"
                                        type="text"
                                        placeholder="Feature"
                                        class="rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    />
                                    <input
                                        v-model="form.post_independence.highlights[index].excerpt"
                                        type="text"
                                        placeholder="Excerpt"
                                        class="col-span-3 rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modern Developments Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Modern Developments (4 highlights)</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Time Period </label>
                        <input
                            v-model="form.modern_developments.time_period"
                            type="text"
                            placeholder="e.g., 1990s - Present"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Description </label>
                        <textarea
                            v-model="form.modern_developments.description"
                            rows="6"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image URL </label>
                        <input
                            v-model="form.modern_developments.image"
                            type="text"
                            placeholder="/images/..."
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Image Excerpt </label>
                        <input
                            v-model="form.modern_developments.image_excerpt"
                            type="text"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <!-- Highlights (exactly 4) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Highlights (4 items) </label>
                        <div class="mt-2 space-y-3">
                            <div
                                v-for="(highlight, index) in form.modern_developments.highlights"
                                :key="index"
                                class="rounded-lg border border-gray-300 p-3 dark:border-gray-600"
                            >
                                <div class="grid grid-cols-2 gap-2">
                                    <input
                                        v-model="form.modern_developments.highlights[index].year"
                                        type="text"
                                        placeholder="Year"
                                        class="rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    />
                                    <input
                                        v-model="form.modern_developments.highlights[index].feat"
                                        type="text"
                                        placeholder="Feature/Highlight"
                                        class="rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Heritage Traditions Section -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Heritage Traditions (3 highlights)</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Heritage Description </label>
                        <textarea
                            v-model="form.heritage_traditions.heritage_description"
                            rows="4"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>

                    <!-- Highlights (exactly 3) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300"> Highlights (3 items) </label>
                        <div class="mt-2 space-y-3">
                            <div
                                v-for="(highlight, index) in form.heritage_traditions.highlights"
                                :key="index"
                                class="rounded-lg border border-gray-300 p-3 dark:border-gray-600"
                            >
                                <div class="mb-3 text-sm font-medium text-gray-600 dark:text-gray-400">Item {{ index + 1 }}</div>
                                <div class="space-y-2">
                                    <input
                                        v-model="form.heritage_traditions.highlights[index].image"
                                        type="text"
                                        placeholder="Image URL"
                                        class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    />
                                    <input
                                        v-model="form.heritage_traditions.highlights[index].title"
                                        type="text"
                                        placeholder="Title"
                                        class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    />
                                    <textarea
                                        v-model="form.heritage_traditions.highlights[index].description"
                                        rows="2"
                                        placeholder="Description"
                                        class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Historical Timeline Section (Dynamic) -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Historical Timeline</h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-600 dark:text-gray-400">Add or remove timeline events</p>
                        <button
                            type="button"
                            @click="addTimelineEvent"
                            class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-3 py-1 text-sm font-medium text-white shadow-sm hover:bg-blue-700"
                        >
                            <Plus class="mr-1 h-4 w-4" />
                            Add Event
                        </button>
                    </div>

                    <div class="space-y-3">
                        <div
                            v-for="(event, index) in form.historical_timeline"
                            :key="index"
                            class="flex gap-2 rounded-lg border border-gray-300 p-3 dark:border-gray-600"
                        >
                            <input
                                v-model="form.historical_timeline[index].year"
                                type="text"
                                placeholder="Year"
                                class="w-24 rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                            <input
                                v-model="form.historical_timeline[index].event"
                                type="text"
                                placeholder="Event description"
                                class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                            <button
                                type="button"
                                @click="removeTimelineEvent(index)"
                                class="inline-flex items-center rounded-md border border-red-300 bg-red-50 p-2 text-red-600 hover:bg-red-100 dark:border-red-700 dark:bg-red-900/20 dark:text-red-400"
                            >
                                <Trash2 class="h-4 w-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end gap-2 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <Link
                    href="/admin/sitesettings"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Cancel
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Save class="mr-2 h-4 w-4" />
                    {{ form.processing ? 'Saving...' : 'Save Changes' }}
                </button>
            </div>
        </form>
    </AppLayout>
</template>
