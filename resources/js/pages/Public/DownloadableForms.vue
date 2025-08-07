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

<!-- Navigation Bar for Downloadable Forms -->
<section class="bg-white shadow-inner py-12">
  <h1 class="text-center text-4xl font-extrabold text-gray-800 mb-10">Select a Form to Download</h1>

  <div class="max-w-4xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 px-6">
    
    <a href="#" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/briefcase.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Business Permit Application/Renewal Form</h2>
    </a>

    <a href="#" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/business.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Building Permit Application</h2>
    </a>

    <a href="#" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/building.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Real Property Tax Declaration/Payment Form</h2>
    </a>

    <a href="#" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/healthcare.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Health Certificate Application</h2>
    </a>

    <a href="#" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/report.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Complaint Form</h2>
    </a>

    <a href="#" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/education.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Scholarship Application</h2>
    </a>

    <a href="#" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/wedding-contract.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Marriage License Application Form</h2>
    </a>

    <a href="#" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/death-certificate.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Death Certificate Request</h2>
    </a>

    <a href="/#" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/icons/certificate.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Birth Certificate Late Registration Form</h2>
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