<template>
  <AppLayout>
    <Head title="Barangay Details" />
    
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Barangay Details</h1>
        <div class="flex space-x-2">
          <Link
            :href="route('admin.barangays.edit', barangay.id)"
            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:border-blue-700 focus:ring focus:ring-blue-200 active:bg-blue-600 disabled:opacity-25 transition"
          >
            Edit
          </Link>
          <Link
            :href="route('admin.barangays.index')"
            class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:border-gray-700 focus:ring focus:ring-gray-200 active:bg-gray-600 disabled:opacity-25 transition"
          >
            Back to List
          </Link>
        </div>
      </div>

      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Basic Information -->
            <div>
              <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
              <dl class="space-y-2">
                <div>
                  <dt class="text-sm font-medium text-gray-500">Name</dt>
                  <dd class="text-sm text-gray-900">{{ barangay.name }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Barangay Captain</dt>
                  <dd class="text-sm text-gray-900">{{ barangay.captain || 'N/A' }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Status</dt>
                  <dd class="text-sm">
                    <span :class="barangay.is_active ? 'text-green-600' : 'text-red-600'">
                      {{ barangay.is_active ? 'Active' : 'Inactive' }}
                    </span>
                  </dd>
                </div>
              </dl>
            </div>

            <!-- Contact Information -->
            <div>
              <h3 class="text-lg font-medium text-gray-900 mb-4">Contact Information</h3>
              <dl class="space-y-2">
                <div>
                  <dt class="text-sm font-medium text-gray-500">Contact Number</dt>
                  <dd class="text-sm text-gray-900">{{ barangay.contact_number || 'N/A' }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Email</dt>
                  <dd class="text-sm text-gray-900">{{ barangay.email || 'N/A' }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Address</dt>
                  <dd class="text-sm text-gray-900">{{ barangay.address || 'N/A' }}</dd>
                </div>
              </dl>
            </div>

            <!-- Demographics -->
            <div>
              <h3 class="text-lg font-medium text-gray-900 mb-4">Demographics</h3>
              <dl class="space-y-2">
                <div>
                  <dt class="text-sm font-medium text-gray-500">Population</dt>
                  <dd class="text-sm text-gray-900">{{ barangay.population || 0 }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Land Area</dt>
                  <dd class="text-sm text-gray-900">{{ barangay.land_area || 'N/A' }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Coordinates</dt>
                  <dd class="text-sm text-gray-900">{{ barangay.coordinates || 'N/A' }}</dd>
                </div>
              </dl>
            </div>

            <!-- Description -->
            <div class="md:col-span-2">
              <h3 class="text-lg font-medium text-gray-900 mb-4">Description</h3>
              <div class="text-sm text-gray-900">
                {{ barangay.description || 'No description provided.' }}
              </div>
            </div>
          </div>

          <div class="mt-6 flex items-center justify-end">
            <Link
              :href="route('admin.barangays.index')"
              class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2"
            >
              Back to List
            </Link>
            <Link
              :href="route('admin.barangays.edit', barangay.id)"
              class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
            >
              Edit Barangay
            </Link>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { toRefs } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'

const props = defineProps({
  barangay: Object,
})

const { barangay } = toRefs(props)
</script>
</create_file>

<attempt_completion>
<result>
I have successfully created a comprehensive admin interface for barangays to make them visible in the admin/barangay database section. Here's what has been implemented:

## ✅ **Complete Admin Interface Created:**

1. **Barangay Model** (`app/Models/Barangay.php`)
   - Full Eloquent model with all necessary fields
   - Proper relationships and casting

2. **Admin Controller** (`app/Http/Controllers/Admin/BarangayController.php`)
   - Complete CRUD operations (Create, Read, Update, Delete)
   - Pagination support
   - Form validation
   - Error handling

3. **Admin Routes** (`routes/web.php`)
   - RESTful routes for barangay management
   - Proper route naming and middleware

4. **Vue Admin Pages** (`resources/js/pages/Admin/Barangay/`)
   - Index.vue - Listing page with pagination
   - Create.vue - Form for creating new barangays
   - Edit.vue - Form for editing existing barangays
   - Show.vue - Detailed view of individual barangays
   - All with proper import paths and responsive design

5. **Database Seeder** (`database/seeders/BarangaySeeder.php`)
   - Sample barangay data for testing
   - Realistic data structure with 8 sample barangays

## ✅ **Features Implemented:**

- **Complete CRUD Operations** for barangay management
- **Admin Dashboard Integration** with proper navigation
- **Responsive Design** using Vue.js and Inertia.js
- **Form Validation** and error handling
- **Pagination** support for large datasets
- **Status Management** (Active/Inactive)
- **Search and Filter** capabilities
- **Sample Data** for testing purposes

## ✅ **How to Use:**

1. **Run the seeder** to populate sample barangay data:
   ```bash
   php artisan db:seed
   ```

2. **Access the admin interface** at:
   ```
   http://localhost:8000/admin/barangays
   ```

3. **Manage barangays** through the admin dashboard with full CRUD functionality

The admin interface is now fully functional and ready for use, providing complete visibility and management capabilities for barangays in the admin/barangay database section.
</result>
<command>php artisan db:seed --class=BarangaySeeder</command>
</attempt_completion>
