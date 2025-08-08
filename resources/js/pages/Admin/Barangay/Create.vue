<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save, Users, User, Phone, Mail, Home, Info, Grid, MapPin } from 'lucide-vue-next';

const form = useForm({
  name: '',
  description: '',
  captain: '',
  contact_number: '',
  email: '',
  address: '',
  population: null,
  land_area: '',
  coordinates: '',
  is_active: true,
});

const submit = () => {
  form.post(route('admin.barangays.store'));
};
</script>

<template>
  <AppLayout>
    <Head title="Create Barangay" />

    <template #header>
      <div class="flex items-center justify-between py-4">
        <div class="flex items-center gap-4">
          <Link
            :href="route('admin.barangays.index')"
            class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white transition-colors duration-200"
          >
            <ArrowLeft class="h-4 w-4" />
            Back to Barangays
          </Link>
          <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Create New Barangay</h1>
            <p class="text-sm text-gray-600 dark:text-gray-300">Add a new barangay to your municipality</p>
          </div>
        </div>
      </div>
    </template>

    <div class="grid gap-6 lg:grid-cols-2">
      <!-- Form Section -->
      <div class="space-y-6">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800/50 dark:backdrop-blur-sm">
          <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Barangay Details</h2>

          <form @submit.prevent="submit" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <!-- Name -->
              <div>
                <label for="name" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  <Users class="inline h-4 w-4 mr-1 text-gray-500 dark:text-gray-400" />
                  Barangay Name *
                </label>
                <input
                  type="text"
                  id="name"
                  v-model="form.name"
                  class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder-gray-500 transition-colors duration-200"
                  :class="{ 'border-red-500 dark:border-red-500': form.errors.name }"
                  required
                />
                <div v-if="form.errors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ form.errors.name }}</div>
              </div>

              <!-- Captain -->
              <div>
                <label for="captain" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  <User class="inline h-4 w-4 mr-1" />
                  Barangay Captain
                </label>
                <input
                  type="text"
                  id="captain"
                  v-model="form.captain"
                  class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                />
              </div>

              <!-- Contact Number -->
              <div>
                <label for="contact_number" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  <Phone class="inline h-4 w-4 mr-1" />
                  Contact Number
                </label>
                <input
                  type="text"
                  id="contact_number"
                  v-model="form.contact_number"
                  class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                />
              </div>

              <!-- Email -->
              <div>
                <label for="email" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  <Mail class="inline h-4 w-4 mr-1" />
                  Email
                </label>
                <input
                  type="email"
                  id="email"
                  v-model="form.email"
                  class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                  :class="{ 'border-red-500 dark:border-red-500': form.errors.email }"
                />
                <div v-if="form.errors.email" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ form.errors.email }}</div>
              </div>

              <!-- Address -->
              <div class="md:col-span-2">
                <label for="address" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  <Home class="inline h-4 w-4 mr-1" />
                  Address
                </label>
                <textarea
                  id="address"
                  v-model="form.address"
                  rows="3"
                  class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                ></textarea>
              </div>

              <!-- Description -->
              <div class="md:col-span-2">
                <label for="description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  <Info class="inline h-4 w-4 mr-1" />
                  Description
                </label>
                <textarea
                  id="description"
                  v-model="form.description"
                  rows="4"
                  class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                ></textarea>
              </div>

              <!-- Population -->
              <div>
                <label for="population" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  <Grid class="inline h-4 w-4 mr-1" />
                  Population
                </label>
                <input
                  type="number"
                  id="population"
                  v-model="form.population"
                  min="0"
                  class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                />
              </div>

              <!-- Land Area -->
              <div>
                <label for="land_area" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  <MapPin class="inline h-4 w-4 mr-1" />
                  Land Area
                </label>
                <input
                  type="text"
                  id="land_area"
                  v-model="form.land_area"
                  placeholder="e.g., 150 hectares"
                  class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                />
              </div>

              <!-- Coordinates -->
              <div>
                <label for="coordinates" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  <MapPin class="inline h-4 w-4 mr-1" />
                  Coordinates
                </label>
                <input
                  type="text"
                  id="coordinates"
                  v-model="form.coordinates"
                  placeholder="e.g., 13.1234, 123.4567"
                  class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                />
              </div>

              <!-- Status -->
              <div>
                <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Status
                </label>
                <div class="flex items-center">
                  <input
                    type="checkbox"
                    id="is_active"
                    v-model="form.is_active"
                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:focus:ring-blue-400"
                  />
                  <label for="is_active" class="ml-2 text-sm text-gray-700 dark:text-gray-300">Active</label>
                </div>
              </div>
            </div>

            <div class="flex justify-end space-x-2">
              <Link
                :href="route('admin.barangays.index')"
                class="inline-flex items-center rounded-lg border border-gray-300 bg-gray-300 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 dark:border-gray-600 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500"
              >
                Cancel
              </Link>
              <button
                type="submit"
                :disabled="form.processing"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition-all hover:bg-blue-700 hover:shadow-lg disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
              >
                <Save class="h-4 w-4" />
                {{ form.processing ? 'Creating...' : 'Create Barangay' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
