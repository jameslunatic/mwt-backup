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

    <div class="grid gap-2 gap-6 bg-white px-4 py-16 md:gap-6 md:px-6 lg:grid-cols-4 lg:px-8">
        <div class="lg:col-span-3">
            <nav class="flex flex-wrap justify-center bg-gray-800 py-2">
                <a
                    href="/Administrative&ExecutiveOrder"
                    class="rounded bg-gray-800 px-6 py-2 text-sm font-semibold text-white transition-colors duration-300 hover:bg-gray-700 md:px-10 md:text-base lg:px-16"
                >
                    Administrative Order
                </a>
                <a
                    href="/Executive&AdministrativeOrder"
                    class="rounded bg-gray-800 px-6 py-2 text-sm font-semibold text-white transition-colors duration-300 hover:bg-gray-700 md:px-10 md:text-base lg:px-16"
                >
                    Executive Order
                </a>
            </nav>

            <!-- Administrative Orders Section -->
            <section class="px-4 py-8">
                <h2 class="mb-6 text-center text-2xl font-semibold text-gray-800 md:text-3xl">Administrative Orders</h2>
                <div class="mx-auto max-w-3xl space-y-4">
                    <!-- 2025 -->
                    <a href="#" class="mb-4 block">
                        <div class="transition-shadow-lg rounded bg-gray-100 p-4 shadow duration-300 hover:bg-gray-200 hover:shadow-lg">
                            <h3 class="text-lg font-bold">Administrative Order No. 01, Series of 2025</h3>
                            <p class="text-gray-700">An order establishing guidelines for municipal employees' attendance and punctuality.</p>
                        </div></a
                    >

                    <a href="#" class="mb-4 block">
                        <div class="transition-shadow-lg rounded bg-gray-100 p-4 shadow duration-300 hover:bg-gray-200 hover:shadow-lg">
                            <h3 class="text-lg font-bold">Administrative Order No. 02, Series of 2025</h3>
                            <p class="text-gray-700">Creation of a task force for disaster preparedness and emergency response.</p>
                        </div></a
                    >

                    <a href="#" class="mb-4 block">
                        <div class="transition-shadow-lg rounded bg-gray-100 p-4 shadow duration-300 hover:bg-gray-200 hover:shadow-lg">
                            <h3 class="text-lg font-bold">Administrative Order No. 03, Series of 2025</h3>
                            <p class="text-gray-700">Mandating the proper maintenance of municipal parks and public spaces.</p>
                        </div></a
                    >

                    <!-- 2024 -->
                    <a href="#" class="mb-4 block">
                        <div class="transition-shadow-lg rounded bg-gray-100 p-4 shadow duration-300 hover:bg-gray-200 hover:shadow-lg">
                            <h3 class="text-lg font-bold">Administrative Order No. 01, Series of 2024</h3>
                            <p class="text-gray-700">Implementing new digital systems for record keeping in municipal offices.</p>
                        </div></a
                    >

                    <a href="#" class="mb-4 block">
                        <div class="transition-shadow-lg rounded bg-gray-100 p-4 shadow duration-300 hover:bg-gray-200 hover:shadow-lg">
                            <h3 class="text-lg font-bold">Administrative Order No. 02, Series of 2024</h3>
                            <p class="text-gray-700">Updating the guidelines on the use of municipal vehicles for official purposes.</p>
                        </div></a
                    >

                    <!-- 2023 -->
                    <a href="#" class="mb-4 block">
                        <div class="transition-shadow-lg rounded bg-gray-100 p-4 shadow duration-300 hover:bg-gray-200 hover:shadow-lg">
                            <h3 class="text-lg font-bold">Administrative Order No. 01, Series of 2023</h3>
                            <p class="text-gray-700">Standardizing procedures for processing community tax certificates.</p>
                        </div></a
                    >

                    <a href="#" class="mb-4 block">
                        <div class="transition-shadow-lg rounded bg-gray-100 p-4 shadow duration-300 hover:bg-gray-200 hover:shadow-lg">
                            <h3 class="text-lg font-bold">Administrative Order No. 02, Series of 2023</h3>
                            <p class="text-gray-700">Guidelines for the annual town fiesta and related activities.</p>
                        </div></a
                    >

                    <!-- 2022 -->
                    <a href="#" class="mb-4 block">
                        <div class="transition-shadow-lg rounded bg-gray-100 p-4 shadow duration-300 hover:bg-gray-200 hover:shadow-lg">
                            <h3 class="text-lg font-bold">Administrative Order No. 01, Series of 2022</h3>
                            <p class="text-gray-700">Revised rules on municipal hall maintenance and cleanliness.</p>
                        </div></a
                    >

                    <!-- 2021 -->
                    <a href="#" class="mb-4 block">
                        <div class="transition-shadow-lg rounded bg-gray-100 p-4 shadow duration-300 hover:bg-gray-200 hover:shadow-lg">
                            <h3 class="text-lg font-bold">Administrative Order No. 01, Series of 2021</h3>
                            <p class="text-gray-700">Mandatory weekly reporting by department heads to the municipal mayor.</p>
                        </div></a
                    >

                    <a href="#" class="mb-4 block">
                        <div class="transition-shadow-lg rounded bg-gray-100 p-4 shadow duration-300 hover:bg-gray-200 hover:shadow-lg">
                            <h3 class="text-lg font-bold">Administrative Order No. 02, Series of 2021</h3>
                            <p class="text-gray-700">Guidelines on health protocols during public gatherings amid pandemic.</p>
                        </div></a
                    >

                    <!-- 2020 -->
                    <a href="#" class="mb-4 block">
                        <div class="transition-shadow-lg rounded bg-gray-100 p-4 shadow duration-300 hover:bg-gray-200 hover:shadow-lg">
                            <h3 class="text-lg font-bold">Administrative Order No. 01, Series of 2020</h3>
                            <p class="text-gray-700">Formation of the municipal COVID-19 response team.</p>
                        </div></a
                    >

                    <a href="#" class="mb-4 block">
                        <div class="transition-shadow-lg rounded bg-gray-100 p-4 shadow duration-300 hover:bg-gray-200 hover:shadow-lg">
                            <h3 class="text-lg font-bold">Administrative Order No. 02, Series of 2020</h3>
                            <p class="text-gray-700">Implementation of alternative work arrangements during community quarantine.</p>
                        </div></a
                    >
                </div>
            </section>
        </div>

        <div class="lg:col-span-1">
            <RightSideBar />
        </div>
    </div>

    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
</template>
