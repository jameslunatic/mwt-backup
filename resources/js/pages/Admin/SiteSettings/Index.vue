<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { 
    Settings, 
    Globe, 
    Mail, 
    Phone, 
    MapPin, 
    Facebook, 
    Twitter, 
    Instagram,
    Image,
    FileText,
    Edit,
    ImageIcon
} from 'lucide-vue-next';

const settings = usePage().props.settings as any;

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Site Settings', href: '#' },
];

const settingGroups = [
    {
        title: 'General Information',
        icon: Globe,
        settings: [
            { key: 'site_title', label: 'Site Title', value: settings.site_title || 'Municipality of Camarines Sur' },
            { key: 'site_description', label: 'Site Description', value: settings.site_description || 'Official website of the municipality' },
            { key: 'site_keywords', label: 'Site Keywords', value: settings.site_keywords || 'municipality, government, local' },
        ]
    },
    {
        title: 'Branding',
        icon: Image,
        settings: [
            { key: 'logo', label: 'Logo URL', value: settings.logo || 'Not set' },
            { key: 'og_image', label: 'Open Graph Image', value: settings.og_image || 'Not set' },
        ]
    },
    {
        title: 'Banner Images',
        icon: ImageIcon,
        settings: [
            { key: 'banner_image_1', label: 'Banner Image 1', value: settings.banner_image_1 || 'Not set' },
            { key: 'banner_image_2', label: 'Banner Image 2', value: settings.banner_image_2 || 'Not set' },
            { key: 'banner_image_3', label: 'Banner Image 3', value: settings.banner_image_3 || 'Not set' },
        ]
    },
    {
        title: 'Contact Information',
        icon: Mail,
        settings: [
            { key: 'contact_email', label: 'Contact Email', value: settings.contact_email || 'Not set' },
            { key: 'contact_phone', label: 'Contact Phone', value: settings.contact_phone || 'Not set' },
            { key: 'contact_address', label: 'Contact Address', value: settings.contact_address || 'Not set' },
        ]
    },
    {
        title: 'Social Media',
        icon: Facebook,
        settings: [
            { key: 'social_facebook', label: 'Facebook URL', value: settings.social_facebook || 'Not set' },
            { key: 'social_twitter', label: 'Twitter URL', value: settings.social_twitter || 'Not set' },
            { key: 'social_instagram', label: 'Instagram URL', value: settings.social_instagram || 'Not set' },
        ]
    },
    {
        title: 'Footer',
        icon: FileText,
        settings: [
            { key: 'footer_text', label: 'Footer Text', value: settings.footer_text || 'Not set' },
        ]
    }
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <template #header>
            <div class="flex items-center justify-between py-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Site Settings</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage your website configuration and branding</p>
                </div>
                <Link
                    href="/admin/sitesettings/edit"
                    class="inline-flex items-center gap-2 rounded-lg sm:text-sm bg-blue-600 px-4 py-2 text-white transition-all hover:bg-blue-700 hover:shadow-lg dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Edit class="h-4 w-4" />
                    Edit Site
                </Link>
            </div>
        </template>

        <div class="space-y-6">
            <div
                v-for="group in settingGroups"
                :key="group.title"
                class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
            >
                <div class="mb-4 flex items-center gap-3">
                    <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900">
                        <component :is="group.icon" class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    </div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ group.title }}</h2>
                </div>
                
                <div :class="group.title === 'Banner Images' ? 'grid gap-3 md:grid-cols-3' : 'space-y-3'">
                    <div
                        v-for="setting in group.settings"
                        :key="setting.key"
                        :class="group.title === 'Banner Images' ? 'rounded-lg border border-gray-100 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-700' : 'flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-700'"
                    >
                        <div>
                            <h3 class="font-medium text-gray-900 dark:text-white">{{ setting.label }}</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                {{ setting.value }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h2>
                <div class="grid gap-4 md:grid-cols-2">
                    <Link
                        href="/admin/sitesettings/edit"
                        class="flex items-center gap-3 rounded-lg border border-gray-200 p-4 transition-all hover:border-blue-300 hover:bg-blue-50 dark:border-gray-700 dark:hover:border-blue-600 dark:hover:bg-blue-900/20"
                    >
                        <Edit class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                        <div>
                            <h3 class="font-medium text-gray-900 dark:text-white">Edit Site</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Update website configuration</p>
                        </div>
                    </Link>
                    
                    <div class="flex items-center gap-3 rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                        <Settings class="h-5 w-5 text-gray-400" />
                        <div>
                            <h3 class="font-medium text-gray-900 dark:text-white">System Info</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">View system configuration</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
