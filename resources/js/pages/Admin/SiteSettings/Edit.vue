<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { 
    ArrowLeft, 
    Save, 
    Globe, 
    Mail, 
    Phone, 
    MapPin, 
    Facebook, 
    Twitter, 
    Instagram,
    Image,
    FileText,
    Settings,
    ImageIcon
} from 'lucide-vue-next';

const settings = usePage().props.settings as any;

const form = useForm({
    site_title: settings.site_title || '',
    site_description: settings.site_description || '',
    site_keywords: settings.site_keywords || '',
    logo: settings.logo || '',
    contact_email: settings.contact_email || '',
    contact_phone: settings.contact_phone || '',
    contact_address: settings.contact_address || '',
    social_facebook: settings.social_facebook || '',
    social_twitter: settings.social_twitter || '',
    social_instagram: settings.social_instagram || '',
    og_image: settings.og_image || '',
    footer_text: settings.footer_text || '',
    banner_image_1: settings.banner_image_1 || '',
    banner_image_2: settings.banner_image_2 || '',
    banner_image_3: settings.banner_image_3 || '',
});

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Site Settings', href: '/admin/sitesettings' },
    { title: 'Edit Settings', href: '#' },
];

const settingGroups = [
    {
        title: 'General Information',
        icon: Globe,
        description: 'Basic website information and SEO settings',
        fields: [
            { key: 'site_title', label: 'Site Title', type: 'text', required: true, placeholder: 'Municipality of Camarines Sur' },
            { key: 'site_description', label: 'Site Description', type: 'textarea', placeholder: 'Official website of the municipality' },
            { key: 'site_keywords', label: 'Site Keywords', type: 'text', placeholder: 'municipality, government, local' },
        ]
    },
    {
        title: 'Branding',
        icon: Image,
        description: 'Logo and visual branding settings',
        fields: [
            { key: 'logo', label: 'Logo URL', type: 'url', placeholder: 'https://example.com/logo.png' },
            { key: 'og_image', label: 'Open Graph Image', type: 'url', placeholder: 'https://example.com/og-image.jpg' },
        ]
    },
    {
        title: 'Banner Images',
        icon: ImageIcon,
        description: 'Banner images for the website homepage',
        fields: [
            { key: 'banner_image_1', label: 'Banner Image 1', type: 'url', placeholder: 'https://example.com/banner1.jpg' },
            { key: 'banner_image_2', label: 'Banner Image 2', type: 'url', placeholder: 'https://example.com/banner2.jpg' },
            { key: 'banner_image_3', label: 'Banner Image 3', type: 'url', placeholder: 'https://example.com/banner3.jpg' },
        ]
    },
    {
        title: 'Contact Information',
        icon: Mail,
        description: 'Contact details for the municipality',
        fields: [
            { key: 'contact_email', label: 'Contact Email', type: 'email', placeholder: 'info@municipality.gov.ph' },
            { key: 'contact_phone', label: 'Contact Phone', type: 'tel', placeholder: '+63 123 456 7890' },
            { key: 'contact_address', label: 'Contact Address', type: 'textarea', placeholder: 'Municipal Hall, Main Street, City' },
        ]
    },
    {
        title: 'Social Media',
        icon: Facebook,
        description: 'Social media links and profiles',
        fields: [
            { key: 'social_facebook', label: 'Facebook URL', type: 'url', placeholder: 'https://facebook.com/municipality' },
            { key: 'social_twitter', label: 'Twitter URL', type: 'url', placeholder: 'https://twitter.com/municipality' },
            { key: 'social_instagram', label: 'Instagram URL', type: 'url', placeholder: 'https://instagram.com/municipality' },
        ]
    },
    {
        title: 'Footer',
        icon: FileText,
        description: 'Footer text and additional information',
        fields: [
            { key: 'footer_text', label: 'Footer Text', type: 'textarea', placeholder: '© 2024 Municipality of Camarines Sur. All rights reserved.' },
        ]
    }
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <div class="flex items-center justify-between py-4">
                <div class="flex items-center gap-4">
                    <Link 
                        href="/admin/sitesettings" 
                        class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Settings
                    </Link>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Site Settings</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Update your website configuration and branding</p>
                    </div>
                </div>
            </div>
        </template>

        <form @submit.prevent="form.patch('/admin/sitesettings')" class="space-y-6">
            <div
                v-for="group in settingGroups"
                :key="group.title"
                class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
            >
                <div class="mb-6 flex items-center gap-3">
                    <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900">
                        <component :is="group.icon" class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ group.title }}</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ group.description }}</p>
                    </div>
                </div>
                
                <div :class="group.title === 'Banner Images' ? 'grid gap-4 md:grid-cols-3' : 'grid gap-4 md:grid-cols-2'">
                    <div
                        v-for="field in group.fields"
                        :key="field.key"
                        class="space-y-2"
                    >
                        <label :for="field.key" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ field.label }}
                            <span v-if="field.required" class="text-red-500">*</span>
                        </label>
                        
                        <input
                            v-if="field.type === 'text' || field.type === 'email' || field.type === 'tel' || field.type === 'url'"
                            :id="field.key"
                            v-model="form[field.key]"
                            :type="field.type"
                            :required="field.required"
                            :placeholder="field.placeholder"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        />
                        
                        <textarea
                            v-else-if="field.type === 'textarea'"
                            :id="field.key"
                            v-model="form[field.key]"
                            :required="field.required"
                            :placeholder="field.placeholder"
                            rows="3"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        ></textarea>
                        
                        <div v-if="form.errors[field.key]" class="text-sm text-red-600">
                            {{ form.errors[field.key] }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end gap-3">
                <Link
                    href="/admin/sitesettings"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-6 py-3 text-gray-700 transition-all hover:bg-gray-50 hover:shadow-lg dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    Cancel
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-white transition-all hover:bg-blue-700 hover:shadow-lg disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Save class="h-4 w-4" />
                    {{ form.processing ? 'Saving...' : 'Save Settings' }}
                </button>
            </div>
        </form>
    </AppLayout>
</template>
