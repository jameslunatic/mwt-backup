<template>
  <PublicLayout>
    <Head title="About - Barangays" />
    
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
          <h1 class="text-4xl md:text-5xl font-bold mb-4">Our Barangays</h1>
          <p class="text-xl text-blue-100 max-w-3xl mx-auto">
            Discover the vibrant communities that make up our municipality. Each barangay contributes to the rich cultural tapestry and progress of our region.
          </p>
        </div>
      </div>
    </section>

    <!-- Barangays Grid Section -->
    <section class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
          <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-3xl font-bold text-blue-600 mb-2">{{ barangays.length }}</div>
            <div class="text-gray-600">Total Barangays</div>
          </div>
          <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-3xl font-bold text-green-600 mb-2">
              {{ totalPopulation.toLocaleString() }}
            </div>
            <div class="text-gray-600">Total Population</div>
          </div>
          <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-3xl font-bold text-purple-600 mb-2">
              {{ totalLandArea }} km²
            </div>
            <div class="text-gray-600">Total Land Area</div>
          </div>
        </div>

        <!-- Barangays Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div 
            v-for="barangay in barangays" 
            :key="barangay.id"
            class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300"
          >
            <div class="p-6">
              <!-- Barangay Header -->
              <div class="mb-4">
                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ barangay.name }}</h3>
                <p class="text-sm text-gray-600">{{ barangay.address }}</p>
              </div>

              <!-- Barangay Details -->
              <div class="space-y-3">
                <div class="flex items-center text-sm">
                  <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                  <span class="text-gray-700">
                    <strong>Captain:</strong> {{ barangay.captain || 'TBD' }}
                  </span>
                </div>

                <div class="flex items-center text-sm">
                  <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                  </svg>
                  <span class="text-gray-700">
                    {{ barangay.contact_number || 'No contact' }}
                  </span>
                </div>

                <div class="flex items-center text-sm">
                  <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                  </svg>
                  <span class="text-gray-700">
                    {{ barangay.email || 'No email' }}
                  </span>
                </div>

                <div class="flex items-center text-sm">
                  <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                  <span class="text-gray-700">
                    <strong>Population:</strong> {{ barangay.population?.toLocaleString() || 'N/A' }}
                  </span>
                </div>

                <div class="flex items-center text-sm">
                  <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m-6 3l6-3" />
                  </svg>
                  <span class="text-gray-700">
                    <strong>Land Area:</strong> {{ barangay.land_area || 'N/A' }}
                  </span>
                </div>
              </div>

              <!-- Description -->
              <div v-if="barangay.description" class="mt-4">
                <p class="text-sm text-gray-600 line-clamp-3">
                  {{ barangay.description }}
                </p>
              </div>

              <!-- View Details Button -->
              <div class="mt-4 pt-4 border-t border-gray-200">
                <Link
                  :href="route('barangays.show', barangay.id)"
                  class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800"
                >
                  View Details
                  <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </Link>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-if="barangays.length === 0" class="text-center py-12">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">No barangays found</h3>
          <p class="mt-1 text-sm text-gray-500">There are currently no active barangays to display.</p>
        </div>
      </div>
    </section>
  </PublicLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import PublicLayout from '@/layouts/PublicLayout.vue'
import { computed } from 'vue'

const props = defineProps({
  barangays: {
    type: Array,
    required: true
  }
})

// Computed properties for statistics
const totalPopulation = computed(() => {
  return props.barangays.reduce((sum, barangay) => sum + (barangay.population || 0), 0)
})

const totalLandArea = computed(() => {
  const total = props.barangays.reduce((sum, barangay) => {
    const area = parseFloat(barangay.land_area) || 0
    return sum + area
  }, 0)
  return total.toFixed(2)
})
</script>

<style scoped>
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
