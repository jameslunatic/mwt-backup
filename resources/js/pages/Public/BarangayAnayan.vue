<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import { Link } from '@inertiajs/vue3'
import MunicipalityMap from './sections/MunicipalityMap.vue';
</script>

<template>
    <TopBar/>
    <MastHead/>

    <!-- Main Content with Vertical Navigation -->
    <div class="flex min-h-screen bg-gray-50">
        <!-- Vertical Navigation Sidebar -->
        <div class="w-64 bg-white shadow-lg">
            <div class="p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Barangays</h2>
                <nav class="space-y-2">
                    <!-- Barangay Anayan -->
                    <Link 
                        href="/barangay-anayan" 
                        class="block w-full px-4 py-3 text-left text-gray-700 bg-blue-50 border-l-4 border-blue-500 rounded-r-lg hover:bg-blue-100 hover:text-blue-900 transition-colors"
                    >
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span class="font-medium">Barangay Anayan</span>
                        </div>
                    </Link>

                    <!-- Barangay Binanwaanan -->
                    <Link 
                        href="/barangay-binanwaanan" 
                        class="block w-full px-4 py-3 text-left text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors rounded-lg"
                    >
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span class="font-medium">Barangay Binanwaanan</span>
                        </div>
                    </Link>

                    <!-- Barangay Binongbong -->
                    <Link 
                        href="/barangay-binongbong" 
                        class="block w-full px-4 py-3 text-left text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors rounded-lg"
                    >
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span class="font-medium">Barangay Binongbong</span>
                        </div>
                    </Link>

                    <!-- Barangay Cadlan -->
                    <Link 
                        href="/barangay-cadlan" 
                        class="block w-full px-4 py-3 text-left text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors rounded-lg"
                    >
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span class="font-medium">Barangay Cadlan</span>
                        </div>
                    </Link>

                    <!-- Barangay Caroyroyan -->
                    <Link 
                        href="/barangay-caroyroyan" 
                        class="block w-full px-4 py-3 text-left text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors rounded-lg"
                    >
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span class="font-medium">Barangay Caroyroyan</span>
                        </div>
                    </Link>
                </nav>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 p-8">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-3xl font-bold text-gray-900 mb-8">Barangay Anayan</h1>
                
                <!-- Content placeholder -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <MunicipalityMap/>

                    <!-- Barangay Anayan Description -->
                    <br/>
                    <h2>The Location of Barangay Anayan is right beside the San Pablo Church, main road of San Pedro Highway. This Barangay is the 2nd largest barangay in terms of square kilometers estimated 1.4726 kilometers and 3rd in terms of Population.</h2>
                    <br/>
                    <h2>
                        Anayan is a semi-rural barangay strategically located along the Maharlika Highway, making it a vital gateway to Pili and the wider province of Camarines Sur. Flanked by rice fields, coconut groves, and small commercial hubs, Anayan balances agricultural charm with signs of gradual urban development. Daily life here is marked by community-oriented traditions: early morning masses, bustling talipapa (small markets), and the sight of farmers tending to their fields as jeepneys and tricycles navigate the road connecting Anayan to the heart of Pili.
                            <br/>
                            <br/>
                        At the center of Anayan’s life is its chapel and barangay hall, often serving as venues for meetings, fiestas, and civic activities. Despite modernization, Anayan’s landscape still whispers stories of the past, seen in old family homes built of wood and stone, and in the communal spaces where elders recount tales of yesteryears.
                        Among the most enduring local stories are those tied to Anayan’s name itself. It is said that the term “Anayan” is derived from a local Bicol word referring to a place of convergence or meeting point—a fitting name, considering its location where travelers from different directions pause and gather.    
                    </h2>
                    <br/>
                    <div class="flex justify-center">
                        <img 
                            src="/images/BarangayHall.jpg" 
                            alt="Health Services Enhancement" 
                            class="w-140 h-80 object-cover"
                            />
                    </div>  
                </div>
            </div>
            
            <!-- Title of Barangay Officials -->
            <div class="h-[55px] bg-gray-900 text-white flex items-center justify-center font-semibold rounded-md shadow-sm tracking-wide">
                Barangay Officials
            </div>

            <h2>
                asdas
            </h2>

            <!-- Title of SK Officials -->
            <div class="h-[55px] bg-gray-900 text-white flex items-center justify-center font-semibold rounded-md shadow-sm tracking-wide">
                Sangguniang Kabataan Officials
            </div>

        </div>
        <RightSideBar/>
    </div>

    
    <AgencyFooter/>
    <StandardFooter/>
</template>