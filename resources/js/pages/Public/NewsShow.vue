<script setup>
import { defineProps } from 'vue';

// 1. Define the 'news' prop that the Laravel controller passes
const props = defineProps({
    news: {
        type: Object, // The entire News model instance
        required: true,
    },
    // You are also passing meta tags, though they are often handled in the layout
    // metaTitle, metaDescription, metaImage...
});
</script>

<template>
    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <a :href="route('public.news.index')" class="mb-6 block text-blue-600 hover:underline"> ← Back to Latest News & Updates </a>

        <h1 class="mb-2 text-4xl font-extrabold text-gray-900">
            {{ props.news.title }}
        </h1>

        <p class="mb-6 text-sm text-gray-500">Posted: {{ new Date(props.news.published_at).toLocaleDateString('en-US', { dateStyle: 'long' }) }}</p>

        <p class="mb-8 text-xl text-gray-700 italic">{{ props.news.excerpt }}</p>

        <div v-if="props.news.image" class="mb-8">
            <img :src="props.news.image" :alt="props.news.title" class="h-96 w-full rounded-lg object-cover shadow-lg" />
        </div>

        <div class="prose max-w-none">
            <div v-html="props.news.body"></div>
        </div>
    </div>
</template>
