<script setup lang="ts">
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';
</script>

<template>
    <TopBar />
    <MastHead />

    <div class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <div class="grid gap-8 lg:grid-cols-4">
                <div class="lg:col-span-3">
                    <!-- Navigation Bar for Online Services -->
                    <section class="bg-white py-12 shadow-inner">
                        <h1 class="mb-10 text-center text-4xl font-extrabold text-gray-800">About Us</h1>

                        <div class="mx-auto grid max-w-4xl grid-cols-1 gap-6 px-6 sm:grid-cols-2 lg:grid-cols-3">
                            <a
                                href="/TheMunicipality"
                                class="group flex flex-col items-center rounded-xl bg-gray-100 p-6 text-center shadow-md transition-all duration-300 hover:bg-gray-200 hover:shadow-xl"
                            >
                                <img src="/icons/capitol.png" alt="Business Icon" class="mb-4 h-10 w-10 transition group-hover:scale-110" />
                                <h2 class="text-lg font-semibold text-gray-800">The Municipality</h2>
                            </a>

                            <a
                                href="/barangays"
                                class="group flex flex-col items-center rounded-xl bg-gray-100 p-6 text-center shadow-md transition-all duration-300 hover:bg-gray-200 hover:shadow-xl"
                            >
                                <img src="/icons/people.png" alt="Business Icon" class="mb-4 h-10 w-10 transition group-hover:scale-110" />
                                <h2 class="text-lg font-semibold text-gray-800">The Barangays</h2>
                            </a>

                            <a
                                href="/Attractions"
                                class="group flex flex-col items-center rounded-xl bg-gray-100 p-6 text-center shadow-md transition-all duration-300 hover:bg-gray-200 hover:shadow-xl"
                            >
                                <img
                                    src="/icons/tourist-attraction.png"
                                    alt="Business Icon"
                                    class="mb-4 h-10 w-10 transition group-hover:scale-110"
                                />
                                <h2 class="text-lg font-semibold text-gray-800">Attractions</h2>
                            </a>

                            <a
                                href="/Awards&Recognition"
                                class="group flex flex-col items-center rounded-xl bg-gray-100 p-6 text-center shadow-md transition-all duration-300 hover:bg-gray-200 hover:shadow-xl"
                            >
                                <img src="/icons/award.png" alt="Business Icon" class="mb-4 h-10 w-10 transition group-hover:scale-110" />
                                <h2 class="text-lg font-semibold text-gray-800">Awards and Recognitions</h2>
                            </a>
                        </div>
                    </section>
                </div>
                <RightSideBar />
            </div>
        </div>
    </div>

    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
</template>
