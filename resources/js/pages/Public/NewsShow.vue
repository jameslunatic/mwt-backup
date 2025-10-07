<script setup>
import { defineProps, onMounted, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

// 1. Define the 'news' prop that the Laravel controller passes
const props = defineProps({
    news: {
        type: Object, // The entire News model instance
        required: true,
    },
    // You are also passing meta tags, though they are often handled in the layout
});

const showVisible = ref(false);
const contentRef = ref(null);

onMounted(() => {
    setTimeout(() => {
        if (contentRef.value) {
            const observer = new IntersectionObserver(
                ([entry]) => {
                    if (entry.isIntersecting) {
                        showVisible.value = true;
                        observer.unobserve(entry.target);
                    }
                },
                {
                    rootMargin: '0px',
                    threshold: 0.1,
                },
            );
            observer.observe(contentRef.value);
        } else {
            // Fallback for immediate visibility
            showVisible.value = true;
        }
    }, 100);
});
</script>

<template>
    <TopBar />
    <MastHead />

    <div class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <div class="grid gap-8 lg:grid-cols-4">
                <div class="lg:col-span-3">
                    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
                        <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
                            <div ref="contentRef" class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
                                <a
                                    :href="route('public.news.index')"
                                    class="mb-6 block text-blue-600 hover:underline"
                                    :class="[
                                        'transform transition-all duration-800 ease-out',
                                        showVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                    style="transition-delay: 50ms"
                                >
                                    ← Back to Latest News & Updates
                                </a>

                                <h1
                                    class="mb-2 text-4xl font-extrabold text-gray-900"
                                    :class="[
                                        'transform transition-all duration-800 ease-out',
                                        showVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                    style="transition-delay: 150ms"
                                >
                                    {{ props.news.title }}
                                </h1>

                                <p
                                    class="mb-6 text-sm text-gray-500"
                                    :class="[
                                        'transform transition-all duration-800 ease-out',
                                        showVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    Posted: {{ new Date(props.news.published_at).toLocaleDateString('en-US', { dateStyle: 'long' }) }}
                                </p>

                                <p
                                    class="mb-8 text-xl text-gray-700 italic"
                                    :class="[
                                        'transform transition-all duration-800 ease-out',
                                        showVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                    style="transition-delay: 350ms"
                                >
                                    {{ props.news.excerpt }}
                                </p>

                                <div
                                    v-if="props.news.image"
                                    class="mb-8"
                                    :class="[
                                        'transform transition-all duration-800 ease-out',
                                        showVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                    style="transition-delay: 450ms"
                                >
                                    <img :src="props.news.image" :alt="props.news.title" class="h-96 w-full rounded-lg object-cover shadow-lg" />
                                </div>

                                <div
                                    class="prose max-w-none"
                                    :class="[
                                        'transform transition-all duration-800 ease-out',
                                        showVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                    style="transition-delay: 550ms"
                                >
                                    <div v-html="props.news.body"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <RightSideBar
                    :class="['transform transition-all duration-800 ease-out', showVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0']"
                    style="transition-delay: 350ms"
                />
            </div>
        </div>
    </div>
    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
</template>
