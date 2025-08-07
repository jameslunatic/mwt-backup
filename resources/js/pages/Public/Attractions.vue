<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import BackToTop from './sections/BackToTop.vue';
</script>

<template>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&display=swap" rel="stylesheet">
  <TopBar />
  <MastHead />

<!-- Title Section -->
<section 
  class="relative bg-cover bg-center h-[700px] flex items-center justify-center text-white"
  style="background-image: url('/images/Mayon.jpg');"
>
  <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold font-cinzel px-4 py-2 rounded">
    Municipality Tourist Attractions
  </h1>
</section>


  <!-- Natural Attractions -->
  <section>
    <h2 class="bg-gray-300 text-2xl md:text-3xl font-semibold text-center py-4 mb">Natural Attractions</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap">
      <img src="/images/Natural-Image1.jpg" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img  :src="`/images/Natural-Image2.jpg`" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img  :src="`/images/Natural-Image-3.webp`" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img  :src="`/images/Natural-Image4.jpg`" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img  :src="`/images/Natural-Image-5.jpg`" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img  :src="`/images/Natural-Image-6.jpg`" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
    </div>
  </section>

  <!-- Historical Attractions -->
  <section class=" bg-gray-50">
    <h2 class="bg-gray-300 text-2xl md:text-3xl font-semibold text-center py-4 mb">Historical Attractions</h2>
    <div class="grid grid-cols-2 md:grid-cols-4">
        <img src="/images/History-image1.webp" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
        <img src="/images/History-image2.jpg" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
        <img src="/images/History-image3.jpg" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
        <img src="/images/History-image4.jpg" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
    </div>
  </section>

  <!-- Religious Attractions -->
  <section class="bg-gray-50">
    <h2 class="bg-gray-300 text-2xl md:text-3xl font-semibold text-center py-4 mb">Religious Attractions</h2>
    <div class="grid grid-cols-2 md:grid-cols-6">
        <img src="/images/Religious-image1.webp" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
        <img src="/images/Religious-image2.jpg" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
        <img src="/images/Religious-image3.jpg" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
        <img src="/images/Religious-image4.jpg" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
        <img src="/images/Religious-image5.jpg" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
        <img src="/images/Religious-image6.webp" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
    </div>
  </section>

    <!-- Cultural Attractions -->
    <section class=" bg-gray-50">
    <h2 class="bg-gray-300 text-2xl md:text-3xl font-semibold text-center py-4 mb">Cultural Attractions</h2>
    <div class="grid grid-cols-2 md:grid-cols-4">
        <img src="/images/Cultural-image1.webp" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
        <img src="/images/Cultural-image2.jpg" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
        <img src="/images/Cultural-image3.jpg" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
        <img src="/images/Cultural-image4.jpg" alt="" class="w-full h-70 object-cover rounded-s hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
    </div>
  </section>

<!-- Call to Action section -->
<section class="py-8 text-center bg-gradient-to-r from-blue-700 to-blue-500 text-white overflow-hidden">
  <h2 class="text-3xl md:text-4xl font-bold">Explore and Have Fun in Our Town!</h2>

  <!-- Slider container -->
  <div class="relative mt-12 w-full overflow-hidden">
    <div
      class="flex animate-slide gap-4"
    >
      <!-- Repeat images twice for infinite loop effect -->
      <img src="/images/Gallery-image1.jpg" alt="" class="w-80 h-60 object-cover rounded hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img src="/images/Gallery-image2.jpg" alt="" class="w-80 h-60 object-cover rounded hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img src="/images/Gallery-image3.jpg" alt="" class="w-80 h-60 object-cover rounded hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img src="/images/Gallery-image4.jpg" alt="" class="w-80 h-60 object-cover rounded hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img src="/images/Gallery-image5.jpg" alt="" class="w-80 h-60 object-cover rounded hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img src="/images/Gallery-image6.jpg" alt="" class="w-80 h-60 object-cover rounded hover:scale-120 hover:shadow-2xl transition-transform duration-300" />

      <!-- Duplicate for looping -->
      <img src="/images/Gallery-image1.jpg" alt="" class="w-80 h-60 object-cover rounded hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img src="/images/Gallery-image2.jpg" alt="" class="w-80 h-60 object-cover rounded hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img src="/images/Gallery-image3.jpg" alt="" class="w-80 h-60 object-cover rounded hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img src="/images/Gallery-image4.jpg" alt="" class="w-80 h-60 object-cover rounded hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img src="/images/Gallery-image5.jpg" alt="" class="w-80 h-60 object-cover rounded hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
      <img src="/images/Gallery-image6.jpg" alt="" class="w-80 h-60 object-cover rounded hover:scale-120 hover:shadow-2xl transition-transform duration-300" />
    </div>
  </div>
</section>




  <AgencyFooter />
  <StandardFooter />
  <BackToTop/>
</template>

<style scoped>
@keyframes slide {
  0% {
    transform: translateX(0);
  }
  100% {
    transform: translateX(-50%);
  }
}
.animate-slide {
  animation: slide 20s linear infinite;
}
</style>
