<script setup>
import { onMounted, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

// Local State for Animation
const eventsIndexVisible = ref(false);
const contentRef = ref(null);

// Animation logic
onMounted(() => {
    setTimeout(() => {
        if (contentRef.value) {
            const observer = new IntersectionObserver(
                ([entry]) => {
                    if (entry.isIntersecting) {
                        eventsIndexVisible.value = true;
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
            eventsIndexVisible.value = true;
        }
    }, 100);
});
</script>

<template>
    <div>
        <TopBar />
        <MastHead :title="metaTitle" :description="metaDescription" :show-back="true" />

        <div class="relative bg-gray-50 py-12 lg:py-16">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <h1
                    class="mb-8 text-4xl font-extrabold text-gray-900"
                    :class="[
                        'transform transition-all duration-800 ease-out',
                        eventsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                    ]"
                    style="transition-delay: 50ms"
                >
                    Latest News & Updates
                </h1>
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-5">
                    <!-- Main Content Column -->

                    <div ref="contentRef" class="lg:col-span-4">
                        <div
                            :class="[
                                'transform transition-all duration-800 ease-out',
                                eventsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div></div>
                        </div>
                    </div>
                    <RightSideBar
                        :class="[
                            'transform transition-all duration-800 ease-out',
                            newsIndexVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                        ]"
                        style="transition-delay: 400ms"
                    />
                </div>
            </div>
        </div>
        <AgencyFooter />
        <StandardFooter />
        <BackToTop />
    </div>
</template>
