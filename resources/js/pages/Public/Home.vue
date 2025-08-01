<script setup lang="ts">
import PublicLayout from './PublicLayout.vue';
import { Link } from '@inertiajs/vue3';
import { 
    Building2, 
    Newspaper, 
    Users, 
    Building, 
    Calendar, 
    FileText, 
    Download, 
    Gavel,
    Eye,
    GraduationCap
} from 'lucide-vue-next';

interface QuickLink {
    title: string;
    description: string;
    href: string;
    icon: any;
    color: string;
}

const quickLinks: QuickLink[] = [
    {
        title: 'About Us',
        description: 'Learn about our municipality, history, and vision.',
        href: '/about',
        icon: Building2,
        color: 'bg-blue-50 hover:bg-blue-100 border-blue-200 text-blue-700'
    },
    {
        title: 'News & Updates',
        description: 'Stay updated with the latest news and announcements.',
        href: '/news',
        icon: Newspaper,
        color: 'bg-green-50 hover:bg-green-100 border-green-200 text-green-700'
    },
    {
        title: 'Local Officials',
        description: 'Meet your local government officials and leaders.',
        href: '/officials',
        icon: Users,
        color: 'bg-purple-50 hover:bg-purple-100 border-purple-200 text-purple-700'
    },
    {
        title: 'Departments',
        description: 'Find information about municipal departments and services.',
        href: '/departments',
        icon: Building,
        color: 'bg-orange-50 hover:bg-orange-100 border-orange-200 text-orange-700'
    },
    {
        title: 'Events',
        description: 'Discover upcoming events and community activities.',
        href: '/events',
        icon: Calendar,
        color: 'bg-pink-50 hover:bg-pink-100 border-pink-200 text-pink-700'
    },
    {
        title: 'Transparency',
        description: 'Access public documents and transparency reports.',
        href: '/transparency',
        icon: Eye,
        color: 'bg-indigo-50 hover:bg-indigo-100 border-indigo-200 text-indigo-700'
    },
    {
        title: 'Downloads',
        description: 'Download forms, documents, and official publications.',
        href: '/downloads',
        icon: Download,
        color: 'bg-teal-50 hover:bg-teal-100 border-teal-200 text-teal-700'
    },
    {
        title: 'Bids & Tenders',
        description: 'View current bidding opportunities and procurement information.',
        href: '/bids',
        icon: Gavel,
        color: 'bg-red-50 hover:bg-red-100 border-red-200 text-red-700'
    }
];
</script>

<template>
    <PublicLayout>
        <template #header>
            <div class="text-center">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
                    Welcome to the Municipality of Camarines Sur
                </h1>
                <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">
                    Your Gateway to Local Government Services and Community Development
                </p>
            </div>
        </template>

        <!-- Hero Section -->
        <section class="bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-blue-900 dark:to-indigo-900 py-16">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                        Empowering Our Community
                    </h2>
                    <p class="text-lg text-gray-700 dark:text-gray-300 max-w-2xl mx-auto">
                        We are committed to providing efficient, transparent, and accessible public services 
                        to enhance the quality of life for all our residents.
                    </p>
                </div>

                <!-- Mission & Vision Cards -->
                <div class="grid md:grid-cols-2 gap-8 mb-12">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8 border-l-4 border-blue-500">
                        <div class="flex items-center mb-4">
                            <div class="bg-blue-100 dark:bg-blue-900 p-3 rounded-lg mr-4">
                                <Building2 class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Our Mission</h3>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                            To provide excellent public service and promote sustainable development for a progressive 
                            and resilient community through transparent governance and citizen participation.
                        </p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8 border-l-4 border-green-500">
                        <div class="flex items-center mb-4">
                            <div class="bg-green-100 dark:bg-green-900 p-3 rounded-lg mr-4">
                                <GraduationCap class="h-6 w-6 text-green-600 dark:text-green-400" />
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Our Vision</h3>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                            A model municipality known for good governance, economic prosperity, environmental 
                            sustainability, and inclusive community development.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quick Links Section -->
        <section class="py-16 bg-white dark:bg-gray-900">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                        Quick Access to Services
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400">
                        Find the information and services you need quickly and easily
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <Link
                        v-for="link in quickLinks"
                        :key="link.title"
                        :href="link.href"
                        :class="[
                            'group block rounded-lg border-2 p-6 transition-all duration-200 hover:shadow-lg hover:scale-105',
                            link.color
                        ]"
                        :aria-label="`Navigate to ${link.title} page`"
                    >
                        <div class="flex items-center mb-4">
                            <component 
                                :is="link.icon" 
                                class="h-8 w-8 mr-3 group-hover:scale-110 transition-transform" 
                            />
                            <h3 class="text-lg font-bold">{{ link.title }}</h3>
                        </div>
                        <p class="text-sm opacity-90">{{ link.description }}</p>
                    </Link>
                </div>
            </div>
        </section>

        <!-- Call to Action -->
        <section class="bg-gray-50 dark:bg-gray-800 py-16">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                    Stay Connected
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-400 mb-8 max-w-2xl mx-auto">
                    Get the latest updates on municipal services, events, and community initiatives. 
                    Subscribe to our newsletter and follow us on social media.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <Link
                        href="/news"
                        class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors"
                    >
                        <Newspaper class="h-5 w-5 mr-2" />
                        Read Latest News
                    </Link>
                    <Link
                        href="/contact"
                        class="inline-flex items-center px-6 py-3 border-2 border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                    >
                        Contact Us
                    </Link>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
