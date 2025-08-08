<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-blue-600 text-white py-8">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
          <h1 class="text-3xl font-bold">{{ barangay.name }}</h1>
          <Link 
            href="/barangays"
            class="text-white hover:text-blue-200 transition-colors"
          >
            ← Back to Barangays
          </Link>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <!-- Left Column -->
          <div>
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">Barangay Information</h2>
            
            <div class="space-y-4">
              <div>
                <h3 class="text-lg font-medium text-gray-700">Description</h3>
                <p class="text-gray-600 mt-1">{{ barangay.description || 'No description available' }}</p>
              </div>

              <div>
                <h3 class="text-lg font-medium text-gray-700">Barangay Captain</h3>
                <p class="text-gray-600 mt-1">{{ barangay.captain || 'Not specified' }}</p>
              </div>

              <div>
                <h3 class="text-lg font-medium text-gray-700">Address</h3>
                <p class="text-gray-600 mt-1">{{ barangay.address || 'Not specified' }}</p>
              </div>

              <div>
                <h3 class="text-lg font-medium text-gray-700">Contact Information</h3>
                <div class="text-gray-600 mt-1 space-y-1">
                  <p v-if="barangay.contact_number">Phone: {{ barangay.contact_number }}</p>
                  <p v-if="barangay.email">Email: {{ barangay.email }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Column -->
          <div>
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">Statistics</h2>
            
            <div class="space-y-4">
              <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="text-lg font-medium text-gray-700">Population</h3>
                <p class="text-2xl font-bold text-blue-600">{{ barangay.population || 'N/A' }}</p>
              </div>

              <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="text-lg font-medium text-gray-700">Land Area</h3>
                <p class="text-2xl font-bold text-blue-600">{{ barangay.land_area || 'N/A' }}</p>
              </div>

              <div v-if="barangay.coordinates" class="bg-gray-50 p-4 rounded-lg">
                <h3 class="text-lg font-medium text-gray-700">Coordinates</h3>
                <p class="text-gray-600">{{ barangay.coordinates }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
  barangay: {
    type: Object,
    required: true
  }
})
</script>
