<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import { Link } from '@inertiajs/vue3'
import MunicipalityMap from './sections/MunicipalityMap.vue';
import BarangayNavBar from './sections/BarangayNavBar.vue';
import BackToTop from './sections/BackToTop.vue';

</script>

<template>
    <TopBar/>
    <MastHead/>

    <div class="flex bg-gray-50 min-h-screen">

        <div class="w-1/5 border-r border-gray-200 bg-white">
               <BarangayNavBar/>
        </div>

            <!-- Main Content Area -->
            <div class="w-3/5 px-6 py-10 overflow-y-auto">
                <div class="max-w-auto mx-auto">
                    <h1 class="text-3xl font-bold text-gray-900 mb-8">Barangay Anayan</h1>
                
                    <!-- Content placeholder -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <MunicipalityMap/>

                        <!-- Barangay Anayan Description -->
                        <br/>
                            <h2>The Location of Barangay Anayan is right beside the San Pablo Church, main road of San Pedro Highway. This Barangay is the 2nd largest barangay in terms of square kilometers estimated 1.4726 kilometers and 3rd in terms of Population.</h2>
                        <br/>
                            <h2>Anayan is a semi-rural barangay strategically located along the Maharlika Highway, making it a vital gateway to Pili and the wider province of Camarines Sur. Flanked by rice fields, coconut groves, and small commercial hubs, Anayan balances agricultural charm with signs of gradual urban development. Daily life here is marked by community-oriented traditions: early morning masses, bustling talipapa (small markets), and the sight of farmers tending to their fields as jeepneys and tricycles navigate the road connecting Anayan to the heart of Pili.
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

                    <!-- Barangay Officials Section -->
                    <div class="py-8">
                        <!-- Barangay Captain (Top Center) -->
                        <div class="flex justify-center mb-8">
                            <div class="text-center">
                                <div class="w-60 h-60 bg-gray-200  mx-auto mb-4 flex items-center justify-center shadow-lg">
                                    <img 
                                        src="/images/mayor.jpg"
                                        alt="Agency Logo"
                                        class="w-60 h-60 object-cover"
                                    />
                                </div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-2">Barangay Captain Name</h3>
                                        <p class="text-gray-600 font-medium">
                                            Barangay Captain
                                        </p>
                            </div>
                        </div>

                <!-- Barangay Councilors (3x3 Grid) -->
                <div class="grid grid-cols-3 gap-6 max-w-4xl mx-auto">
                    <!-- Councilor 1 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 2 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 2</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 3 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 3</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 4 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 4</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 5 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 5</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 6 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 6</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 7 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 7</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 8 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 8</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>

                    <!-- Councilor 9 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Councilor Name 9</h4>
                        <p class="text-xs text-gray-600">Barangay Councilor</p>
                    </div>
                </div>
            </div>

                <!-- Title of SK Officials -->
                    <div class="h-[55px] bg-gray-900 text-white flex items-center justify-center font-semibold rounded-md shadow-sm tracking-wide">
                         Sangguniang Kabataan Officials
                    </div>

                <!-- Sangguniang Kabataan Officials Section -->
                    <div class="py-8">
                <!-- Sk Chairman) -->
                    <div class="flex justify-center mb-8">
                        <div class="text-center">
                            <div class="w-60 h-60 bg-gray-200  mx-auto mb-4 flex items-center justify-center shadow-lg">
                                <img 
                                    src="/images/mayor.jpg"
                                    alt="Agency Logo"
                                    class="w-60 h-60 object-cover"
                                />
                            </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">
                                    Sangguniang Kabataan Chairman Name
                                </h3>
                                <p class="text-gray-600 font-medium">
                                    Sangguniang Kabataan Chairman
                                </p>
                            </div>
                    </div>

                <!-- Barangay Councilors (3x3 Grid) -->
                <div class="grid grid-cols-3 gap-6 max-w-4xl mx-auto">
                    <!-- Councilor 1 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 2 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 3 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 4 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 5 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 6 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 7 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Secretary</p>
                    </div>

                    <!-- Councilor 8 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Councilor</p>
                    </div>

                    <!-- Councilor 9 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">SK Councilor Name 1</h4>
                        <p class="text-xs text-gray-600">SK Treasurer</p>
                    </div>
                </div>
                 </div>

            </div>

             <div class="w-1/5 border-l border-gray-200 bg-white">
                <RightSideBar/>
            </div>
            
        
    </div>

    
    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>
</template>