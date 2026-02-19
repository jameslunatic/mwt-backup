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

<!-- Navigation Bar for Online Services -->
<section class="bg-white shadow-inner py-12">
  <h1 class="text-center text-4xl font-extrabold text-gray-800 mb-10">National Governemt Agencies</h1>

  <div class="max-w-4xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 px-6">
    
    <a href="/BusinessPermit" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/BFP.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Municipal Fire Station</h2>
    </a>

    <a href="/BuildingPermit" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/PNP.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Police Station</h2>
    </a>

    <a href="/RealPropertyTax" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/COMELEC.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Commision On Elections</h2>
    </a>

    <a href="/HeathServices" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/DEPED.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Department of Education</h2>
    </a>

    <a href="/SocialServices" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/DILG.svg" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">DILG Municipal Operations Office</h2>
    </a>

    <a href="/EducationPrograms" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/DTI.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">DTI Negosyo Center</h2>
    </a>

  </div>
</section>



</div>
<RightSideBar/>
</div>
</div>
</div>

    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>
</template>