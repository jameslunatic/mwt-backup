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


  <div class="grid lg:grid-cols-4 gap-6 px-4 md:px-6 lg:px-8 gap-2 md:gap-6">
    <div class="lg:col-span-3">
        <nav class="bg-gray-800 py-2 flex flex-wrap justify-center">
          <a href="/Administrative&ExecutiveOrder" class="bg-gray-800 hover:bg-gray-700 text-white font-semibold py-2 px-6 md:px-10 lg:px-16 rounded transition-colors duration-300 text-sm md:text-base">
            Administrative Order
    </a>
    <a href="/Executive&AdministrativeOrder" class="bg-gray-800 hover:bg-gray-700 text-white font-semibold py-2 px-6 md:px-10 lg:px-16 rounded transition-colors duration-300 text-sm md:text-base">
      Executive Order
    </a>
  </nav>

  <!-- Administrative Orders Section -->
<section class="py-8 px-4">
  <h2 class="text-2xl md:text-3xl font-semibold text-center mb-6">Administrative Orders</h2>
  <div class="max-w-3xl mx-auto space-y-4">
    <!-- 2025 -->
    <a href="#" class="block mb-4">
    <div class="bg-gray-100 p-4 rounded shadow hover:shadow-lg transition-shadow-lg duration-300 hover:bg-gray-200">
      <h3 class="font-bold text-lg">Administrative Order No. 01, Series of 2025</h3>
      <p class="text-gray-700">An order establishing guidelines for municipal employees' attendance and punctuality.</p>
    </div></a>

    <a href="#"  class="block mb-4">
    <div class="bg-gray-100 p-4 rounded shadow hover:shadow-lg transition-shadow-lg duration-300 hover:bg-gray-200">
      <h3 class="font-bold text-lg">Administrative Order No. 02, Series of 2025</h3>
      <p class="text-gray-700">Creation of a task force for disaster preparedness and emergency response.</p>
    </div></a>

    <a href="#" class="block mb-4">
    <div class="bg-gray-100 p-4 rounded shadow hover:shadow-lg transition-shadow-lg duration-300 hover:bg-gray-200">
      <h3 class="font-bold text-lg">Administrative Order No. 03, Series of 2025</h3>
      <p class="text-gray-700">Mandating the proper maintenance of municipal parks and public spaces.</p>
    </div></a>

    <!-- 2024 -->
    <a href="#" class="block mb-4">
    <div class="bg-gray-100 p-4 rounded shadow hover:shadow-lg transition-shadow-lg duration-300 hover:bg-gray-200">
      <h3 class="font-bold text-lg">Administrative Order No. 01, Series of 2024</h3>
      <p class="text-gray-700">Implementing new digital systems for record keeping in municipal offices.</p>
    </div></a>

    <a href="#" class="block mb-4">
    <div class="bg-gray-100 p-4 rounded shadow hover:shadow-lg transition-shadow-lg duration-300 hover:bg-gray-200">
      <h3 class="font-bold text-lg">Administrative Order No. 02, Series of 2024</h3>
      <p class="text-gray-700">Updating the guidelines on the use of municipal vehicles for official purposes.</p>
    </div></a>

    <!-- 2023 -->
    <a href="#" class="block mb-4">
    <div class="bg-gray-100 p-4 rounded shadow hover:shadow-lg transition-shadow-lg duration-300 hover:bg-gray-200">
      <h3 class="font-bold text-lg">Administrative Order No. 01, Series of 2023</h3>
      <p class="text-gray-700">Standardizing procedures for processing community tax certificates.</p>
    </div></a>

    <a href="#" class="block mb-4">
    <div class="bg-gray-100 p-4 rounded shadow hover:shadow-lg transition-shadow-lg duration-300 hover:bg-gray-200">
      <h3 class="font-bold text-lg">Administrative Order No. 02, Series of 2023</h3>
      <p class="text-gray-700">Guidelines for the annual town fiesta and related activities.</p>
    </div></a>

    <!-- 2022 -->
    <a href="#" class="block mb-4">
    <div class="bg-gray-100 p-4 rounded shadow hover:shadow-lg transition-shadow-lg duration-300 hover:bg-gray-200">
      <h3 class="font-bold text-lg">Administrative Order No. 01, Series of 2022</h3>
      <p class="text-gray-700">Revised rules on municipal hall maintenance and cleanliness.</p>
    </div></a>

    <!-- 2021 -->
    <a href="#" class="block mb-4">
    <div class="bg-gray-100 p-4 rounded shadow hover:shadow-lg transition-shadow-lg duration-300 hover:bg-gray-200">
      <h3 class="font-bold text-lg">Administrative Order No. 01, Series of 2021</h3>
      <p class="text-gray-700">Mandatory weekly reporting by department heads to the municipal mayor.</p>
    </div></a>

    <a href="#" class="block mb-4">
    <div class="bg-gray-100 p-4 rounded shadow hover:shadow-lg transition-shadow-lg duration-300 hover:bg-gray-200">
      <h3 class="font-bold text-lg">Administrative Order No. 02, Series of 2021</h3>
      <p class="text-gray-700">Guidelines on health protocols during public gatherings amid pandemic.</p>
    </div></a>

    <!-- 2020 -->
    <a href="#" class="block mb-4">
    <div class="bg-gray-100 p-4 rounded shadow hover:shadow-lg transition-shadow-lg duration-300 hover:bg-gray-200">
      <h3 class="font-bold text-lg">Administrative Order No. 01, Series of 2020</h3>
      <p class="text-gray-700">Formation of the municipal COVID-19 response team.</p>
    </div></a>

    <a href="#" class="block mb-4">
    <div class="bg-gray-100 p-4 rounded shadow hover:shadow-lg transition-shadow-lg duration-300 hover:bg-gray-200">
      <h3 class="font-bold text-lg">Administrative Order No. 02, Series of 2020</h3>
      <p class="text-gray-700">Implementation of alternative work arrangements during community quarantine.</p>
    </div></a>
  </div>
</section>

</div>

      <div class="lg:col-span-1">
          <RightSideBar />
      </div>
  </div>
 

        
    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>
</template>