<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue'
import TheMunicipalityNavBar from './sections/TheMunicipalityNavBar.vue';
import RightSideBar from './sections/RightSideBar.vue';
</script>

<template>
   <TopBar/>
   <MastHead/>
   <TheMunicipalityNavBar/>

   <!-- Content Section -->
   <div class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="grid lg:grid-cols-3 gap-12">
                    <!-- Main Content (2 columns) -->
                    <div class="lg:col-span-2">
                        <!-- Mission and Vision -->
                        <div class="grid md:grid-cols-2 gap-8 mb-12">
                            <!-- Mission -->
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 shadow-lg">
                                <h3 class="text-xl font-bold text-blue-900 mb-4">Our Mission</h3>
                                <p class="text-blue-800 leading-relaxed">
                                    To provide excellent public service and promote sustainable development for a progressive 
                                    and resilient community, ensuring the welfare and prosperity of all our constituents.
                                </p>
                            </div>
                            
                            <!-- Vision -->
                            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-6 shadow-lg">
                                <h3 class="text-xl font-bold text-green-900 mb-4">Our Vision</h3>
                                <p class="text-green-800 leading-relaxed">
                                    A model municipality known for good governance, economic prosperity, environmental 
                                    sustainability, and inclusive growth that uplifts the quality of life for all residents.
                                </p>
                            </div>
                        </div>

                        <!-- Municipality Description -->
                        <div class="mb-12">
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">About Our Municipality</h2>
                            <div class="prose max-w-none text-gray-700 leading-relaxed">
                                <p class="mb-4">
                                    The Municipality of Camarines Sur is a vibrant and progressive local government unit 
                                    located in the heart of the Bicol Region. Our municipality is blessed with rich natural 
                                    resources, a diverse cultural heritage, and a warm, hospitable community.
                                </p>
                                <p class="mb-4">
                                    We are committed to fostering sustainable development while preserving our unique traditions 
                                    and cultural identity. Our local government works tirelessly to provide efficient public 
                                    services, promote economic growth, and ensure the well-being of all our constituents.
                                </p>
                                <p>
                                    Through collaborative governance and community participation, we strive to create a 
                                    municipality that serves as a model of excellence in local governance and sustainable 
                                    development.
                                </p>
                            </div>
                        </div>

                        <!-- Image Gallery -->
                        <div class="mb-12">
                            <h3 class="text-2xl font-bold text-gray-900 mb-6">Municipality Gallery</h3>
                            <div class="grid md:grid-cols-2 gap-6">
                                <!-- Image Box 1 -->
                                <div class="bg-gray-100 rounded-lg p-4 shadow-md">
                                    <div class="aspect-w-16 aspect-h-9 bg-gray-200 rounded-lg mb-4 flex items-center justify-center">
                                    <img 
                                        src="/images/Munispyo2.jpg" 
                                        alt="Transparency Seal" 
                                        class="w-full h-72"
                                        onerror="this.src='/images/placeholder-seal.jpg'"
                                    />
                                    </div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Municipal Hall</h4>
                                    <p class="text-gray-600 text-sm">The heart of our local government</p>
                                </div>
                                
                                <!-- Image Box 2 -->
                                <div class="bg-gray-100 rounded-lg p-4 shadow-md">
                                    <div class="aspect-w-16 aspect-h-9 bg-gray-200 rounded-lg mb-4 flex items-center justify-center">
                                        <img 
                                        src="/images/MultiPurposeHall.webp" 
                                        alt="Transparency Seal" 
                                        class="w-full h-72"
                                        onerror="this.src='/images/placeholder-seal.jpg'"
                                    />
                                    </div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Community Center</h4>
                                    <p class="text-gray-600 text-sm">Where our community gathers</p>
                                </div>
                                
                                <!-- Image Box 3 -->
                                <div class="bg-gray-100 rounded-lg p-4 shadow-md">
                                    <div class="aspect-w-16 aspect-h-9 bg-gray-200 rounded-lg mb-4 flex items-center justify-center">
                                        <img 
                                        src="/images/publicMarket.jpg" 
                                        alt="Transparency Seal" 
                                        class="w-full h-72"
                                        onerror="this.src='/images/placeholder-seal.jpg'"
                                    />
                                    </div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Public Market</h4>
                                    <p class="text-gray-600 text-sm">The center of commerce and trade</p>
                                </div>
                                
                                <!-- Image Box 4 -->
                                <div class="bg-gray-100 rounded-lg p-4 shadow-md">
                                    <div class="aspect-w-16 aspect-h-9 bg-gray-200 rounded-lg mb-4 flex items-center justify-center">
                                        <img 
                                        src="/images/plaza.webp" 
                                        alt="Transparency Seal" 
                                        class="w-full h-72"
                                        onerror="this.src='/images/placeholder-seal.jpg'"
                                    />
                                    </div>
                                    <h4 class="font-semibold text-gray-900 mb-2">Town Plaza</h4>
                                    <p class="text-gray-600 text-sm">A place for recreation and events</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <RightSideBar/>
                </div>
            </div>
        </div>
</template>