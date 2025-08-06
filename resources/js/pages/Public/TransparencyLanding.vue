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
  <h1 class="text-center text-4xl font-extrabold text-gray-800 mb-10">Transparency Seal</h1>

  <div class="max-w-4xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 px-6">
    
    <a href="/TransparencySeal" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/images/transparency-seal.jpg" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Transparency Seal</h2>
    </a>

    <a href="/CertificateOfRegistration" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/images/certificate-registration.jpg" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Certificate of Registration</h2>
    </a>

    <a href="/SafetySeal" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/images/Safety-seal.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Safety Seal</h2>
    </a>

    <a href="/CitizensCharter" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/images/citizens-charter.png" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Citizen's Charter</h2>
    </a>

    <a href="/Archives" class="group bg-gray-100 p-6 rounded-xl shadow-md hover:shadow-xl hover:bg-gray-200 transition-all duration-300 flex flex-col items-center text-center">
        <img src="/images/Archive.webp" alt="Business Icon" class="w-10 h-10 mb-4 group-hover:scale-110 transition" />
      <h2 class="text-lg font-semibold text-gray-800">Archives</h2>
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