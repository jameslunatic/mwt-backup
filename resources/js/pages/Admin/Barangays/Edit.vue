<script setup lang="ts">
import { ref } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Textarea } from '@/components/ui/textarea'
import { Alert, AlertDescription } from '@/components/ui/alert'
import { ArrowLeft } from 'lucide-vue-next'

interface Barangay {
  id: number
  name: string
  captain: string
  contact_number: string
  email: string
  address: string
  population: number
  description: string
}

const props = defineProps<{
  barangay: Barangay
}>()

const form = ref({
  name: props.barangay.name,
  captain: props.barangay.captain,
  contact_number: props.barangay.contact_number,
  email: props.barangay.email,
  address: props.barangay.address,
  population: props.barangay.population,
  description: props.barangay.description
})

const errors = ref<Record<string, string>>({})
const loading = ref(false)

const submit = () => {
  loading.value = true
  router.put(`/admin/barangays/${props.barangay.id}`, form.value, {
    onError: (pageErrors) => {
      errors.value = pageErrors
      loading.value = false
    },
    onSuccess: () => {
      loading.value = false
    }
  })
}

const goBack = () => {
  router.visit('/admin/barangays')
}
</script>

<template>
  <AdminLayout>
    <Head title="Edit Barangay" />
    
    <div class="space-y-6">
      <div class="flex items-center gap-4">
        <Button variant="ghost" size="sm" @click="goBack">
          <ArrowLeft class="w-4 h-4 mr-2" />
          Back to Barangays
        </Button>
      </div>

      <Card>
        <CardHeader>
          <CardTitle>Edit Barangay</CardTitle>
          <CardDescription>
            Update barangay information
          </CardDescription>
        </CardHeader>
        <CardContent>
          <form @submit.prevent="submit" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="space-y-2">
                <Label for="name">Barangay Name *</Label>
                <Input
                  id="name"
                  v-model="form.name"
                  :class="{ 'border-red-500': errors.name }"
                />
                <p v-if="errors.name" class="text-sm text-red-500">{{ errors.name }}</p>
              </div>

              <div class="space-y-2">
                <Label for="captain">Barangay Captain *</Label>
                <Input
                  id="captain"
                  v-model="form.captain"
                  :class="{ 'border-red-500': errors.captain }"
                />
                <p v-if="errors.captain" class="text-sm text-red-500">{{ errors.captain }}</p>
              </div>

              <div class="space-y-2">
                <Label for="contact_number">Contact Number *</Label>
                <Input
                  id="contact_number"
                  v-model="form.contact_number"
                  :class="{ 'border-red-500': errors.contact_number }"
                />
                <p v-if="errors.contact_number" class="text-sm text-red-500">{{ errors.contact_number }}</p>
              </div>

              <div class="space-y-2">
                <Label for="email">Email Address</Label>
                <Input
                  id="email"
                  v-model="form.email"
                  type="email"
                  :class="{ 'border-red-500': errors.email }"
                />
                <p v-if="errors.email" class="text-sm text-red-500">{{ errors.email }}</p>
              </div>

              <div class="space-y-2">
                <Label for="population">Population</Label>
                <Input
                  id="population"
                  v-model.number="form.population"
                  type="number"
                  :class="{ 'border-red-500': errors.population }"
                />
                <p v-if="errors.population" class="text-sm text-red-500">{{ errors.population }}</p>
              </div>

              <div class="space-y-2">
                <Label for="address">Address</Label>
                <Input
                  id="address"
                  v-model="form.address"
                  :class="{ 'border-red-500': errors.address }"
                />
                <p v-if="errors.address" class="text-sm text-red-500">{{ errors.address }}</p>
              </div>
            </div>

            <div class="space-y-2">
              <Label for="description">Description</Label>
              <Textarea
                id="description"
                v-model="form.description"
                rows="4"
                :class="{ 'border-red-500': errors.description }"
              />
              <p v-if="errors.description" class="text-sm text-red-500">{{ errors.description }}</p>
            </div>

            <div class="flex justify-end space-x-4">
              <Button type="button" variant="outline" @click="goBack">
                Cancel
              </Button>
              <Button type="submit" :disabled="loading">
                {{ loading ? 'Updating...' : 'Update Barangay' }}
              </Button>
            </div>
          </form>
        </CardContent>
      </Card>
    </div>
  </AdminLayout>
</template>
