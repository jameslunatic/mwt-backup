<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import BackToTop from './sections/BackToTop.vue';
</script>

<template>
    <TopBar/>
    <MastHead/>

    <div class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-4 gap-8">
                <div class="lg:col-span-3">
                     <!-- Business Permit Header -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">New Application and Renewal of Business Permit</h2>
                        <div class="flex justify-center mb-8">
                            <div class="relative w-full h-full">
                                <img 
                                    src="/images/bussiness-permit.png" 
                                    alt="Business Permit" 
                                    class="w-full h-full object-cover rounded-lg"
                                />
                            </div>
                        </div> 
                    </div>

                        <div class="flex justify-center mb-4 ">
                            <a href="#">
                            <div class="bg-blue-600 text-white rounded-lg shadow-lg p-8 w-148 h-12 flex items-center hover:bg-blue-700 justify-center">
                                <p>Application Form (for New Application and Renewal of Business Permit)</p>
                            </div>
                            </a>
                        </div>

                </div> 
                <RightSideBar/>
            </div>
        </div>   
    </div>
 

    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>

</template>