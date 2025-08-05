<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Badge } from '@/components/ui/badge'
import { Separator } from '@/components/ui/separator'
import { ArrowLeft, Edit, Trash2 } from 'lucide-vue-next'

interface Barangay {
  id: number
  name: string
  captain: string
  contact_number: string
  email: string
  address: string
  population: number
  description: string
  created_at: string
  updated_at: string
}

const props = defineProps<{
  barangay: Barangay
}>()

const editBarangay = () => {
  router.visit(`/admin/barangays/${props.barangay.id}/edit`)
}

const goBack = () => {
  router.visit('/admin/barangays')
}

const deleteBarangay = () => {
  if (confirm('Are you sure you want to delete this barangay?')) {
    router.delete(`/admin/barangays/${props.barangay.id}`)
  }
}
</script>

<template>
  <AdminLayout>
    <Head :title="barangay.name" />
    
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
          <Button variant="ghost" size="sm" @click="goBack">
            <ArrowLeft class="w-4 h-4 mr-2" />
            Back to Barangays
          </Button>
        </div>
        <div class="flex items-center space-x-2">
          <Button variant="outline" @click="editBarangay">
            <Edit class="w-4 h-4 mr-2" />
            Edit
          </Button>
          <Button variant="destructive" @click="deleteBarangay">
            <Trash2 class="w-4 h-4 mr-2" />
            Delete
          </Button>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
          <Card>
            <CardHeader>
              <CardTitle>{{ barangay.name }}</CardTitle>
              <CardDescription>
                Barangay details and information
              </CardDescription>
            </CardHeader>
            <CardContent class="space-y-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <h3 class="text-sm font-medium text-muted-foreground mb-1">Barangay Captain</h3>
                  <p class="text-lg font-medium">{{ barangay.captain }}</p>
                </div>
                
                <div>
                  <h3 class="text-sm font-medium text-muted-foreground mb-1">Population</h3>
                  <Badge variant="secondary" class="text-lg">
                    {{ barangay.population.toLocaleString() }}
                  </Badge>
                </div>
                
                <div>
                  <h3 class="text-sm font-medium text-muted-foreground mb-1">Contact Number</h3>
                  <p class="text-sm">{{ barangay.contact_number }}</p>
                </div>
                
                <div>
                  <h3 class="text-sm font-medium text-muted-foreground mb-1">Email Address</h3>
                  <p class="text-sm">{{ barangay.email || 'Not provided' }}</p>
                </div>
                
                <div class="md:col-span-2">
                  <h3 class="text-sm font-medium text-muted-foreground mb-1">Address</h3>
                  <p class="text-sm">{{ barangay.address || 'Not provided' }}</p>
                </div>
              </div>

              <Separator />

              <div>
                <h3 class="text-sm font-medium text-muted-foreground mb-2">Description</h3>
                <p class="text-sm whitespace-pre-wrap">
                  {{ barangay.description || 'No description provided' }}
                </p>
              </div>
            </CardContent>
          </Card>
        </div>

        <div>
          <Card>
            <CardHeader>
              <CardTitle>Barangay Statistics</CardTitle>
              <CardDescription>
                Additional information
              </CardDescription>
            </CardHeader>
            <CardContent class="space-y-4">
              <div>
                <h3 class="text-sm font-medium text-muted-foreground mb-1">Created</h3>
                <p class="text-sm">{{ new Date(barangay.created_at).toLocaleDateString() }}</p>
              </div>
              
              <div>
                <h3 class="text-sm font-medium text-muted-foreground mb-1">Last Updated</h3>
                <p class="text-sm">{{ new Date(barangay.updated_at).toLocaleDateString() }}</p>
              </div>
            </CardContent>
          </Card>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
