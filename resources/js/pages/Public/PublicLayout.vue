<template>
    <Head>
        <title>{{ metaTitle }}</title>
        <meta name="description" :content="metaDescription" />
        <meta name="keywords" :content="metaKeywords" />
        <meta property="og:title" :content="metaTitle" />
        <meta property="og:description" :content="metaDescription" />
        <meta property="og:image" :content="ogImage" />
        <meta property="og:type" content="website" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="metaTitle" />
        <meta name="twitter:description" :content="metaDescription" />
        <meta name="twitter:image" :content="ogImage" />
    </Head>
    <div class="flex min-h-screen flex-col bg-white">
        <!-- 1. Top Bar - 45px height -->
        <div class="h-[45px] bg-gray-900 text-white">
            <div class="container mx-auto h-full px-4">
                <div class="flex h-full items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <img 
                            src="/images/camsurlogo.png" 
                            alt="Agency Logo" 
                            class="w-9 h-9 rounded-lg object-cover ml-[13px] my-[15px]"
                        />
                    </div>
                    <div class="flex items-center space-x-2">
                        <!-- Home Button -->
                        <div class="relative group">
                            <button class="text-xs hover:text-blue-400 px-3 py-1 rounded transition-colors">
                                Home
                            </button>
                            <div class="absolute top-full left-0 bg-gray-800 text-white text-xs rounded shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 min-w-[150px] z-50">
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Map/Weather</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">News</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Emergency Hotlines</a>
                            </div>
                        </div>

                        <!-- About Us Button -->
                        <div class="relative group">
                            <button class="text-xs hover:text-blue-400 px-3 py-1 rounded transition-colors">
                                About Us
                            </button>
                            <div class="absolute top-full left-0 bg-gray-800 text-white text-xs rounded shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 min-w-[150px] z-50">
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">The Municipality</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">The Barangays</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Attractions</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Awards and Recognition</a>
                            </div>
                        </div>

                        <!-- Offices Button -->
                        <div class="relative group">
                            <button class="text-xs hover:text-blue-400 px-3 py-1 rounded transition-colors">
                                Offices
                            </button>
                            <div class="absolute top-full left-0 bg-gray-800 text-white text-xs rounded shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 min-w-[150px] z-50">
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Executive</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Legislative</a>
                            </div>
                        </div>

                        <!-- National Government Agencies Button -->
                        <div class="relative group">
                            <button class="text-xs hover:text-blue-400 px-3 py-1 rounded transition-colors">
                                National Government Agencies
                            </button>
                            <div class="absolute top-full left-0 bg-gray-800 text-white text-xs rounded shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 min-w-[200px] z-50">
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Municipal Fire Station</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Polic Station</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">COMELEC</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Department of Education</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">DILG Municipal Operations Office</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">DTI Negosyo Center</a>
                            </div>
                        </div>

                        <!-- Transparency Seal Button -->
                        <div class="relative group">
                            <button class="text-xs hover:text-blue-400 px-3 py-1 rounded transition-colors">
                                Transparency Seal
                            </button>
                            <div class="absolute top-full left-0 bg-gray-800 text-white text-xs rounded shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 min-w-[150px] z-50">
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Transparency Seal</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Certificate of Registration</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Safety Seal</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Citizen's Charter</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">DILG Municipal Operations Office</a>
                            </div>
                        </div>

                        <!-- Products and Services Button -->
                        <div class="relative group">
                            <button class="text-xs hover:text-blue-400 px-3 py-1 rounded transition-colors">
                                Products and Services
                            </button>
                            <div class="absolute top-full left-0 bg-gray-800 text-white text-xs rounded shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 min-w-[200px] z-50">
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Business Permits</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Building Permits</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Real Property Tax</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Health Services</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Social Services</a>
                                <a href="#" class="block px-4 py-2 hover:bg-gray-700">Education Programs</a>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Search Bar -->
                        <div class="relative">
                            <input 
                                type="text" 
                                placeholder="Search..." 
                                class="w-48 h-6 px-3 py-1 text-xs bg-gray-800 border border-gray-700 rounded text-white placeholder-gray-400 focus:outline-none focus:border-blue-400"
                            />
                            <button class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <a href="#" class="text-xs hover:text-blue-400">
                            Contact Us
                        </a>
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="text-xs hover:text-blue-400"
                        >
                            Dashboard
                        </Link>
                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="text-xs hover:text-blue-400"
                            >
                                Login
                            </Link>
                            <Link
                                :href="route('register')"
                                class="text-xs hover:text-blue-400"
                            >
                                Register
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
            </div>
        <!-- Compliance Banner -->
        <div v-if="!page.props.hidePrivacyBanner" class="bg-yellow-100 px-4 py-2 text-center text-xs text-yellow-900">
            This website is compliant with the Data Privacy Act (RA 10173).
            <button class="ml-2 underline" @click="page.props.hidePrivacyBanner = true">Dismiss</button>
        </div>
        <!-- Transparency Seal Badge -->
        <a
            href="/transparency-seal"
            class="fixed right-4 bottom-4 z-50 flex items-center gap-2 rounded-full border border-yellow-400 bg-white p-2 shadow-lg hover:bg-yellow-50"
        >
            <img src="/transparency-seal.png" alt="Transparency Seal" class="h-8 w-8" />
            <span class="text-xs font-bold text-yellow-700">Transparency Seal</span>
        </a>
        <header class="bg-primary-700 text-white shadow">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <slot name="header">
                    <h1 class="text-lg font-bold">Municipality of Camarines Sur</h1>
                </slot>
            </div>
        </header>
        <main class="flex-1">
            <slot />
        </main>
        <footer class="bg-gray-100 py-4 text-center text-xs text-gray-600">
            <div class="mb-2 flex flex-wrap justify-center gap-4">
                <a href="/privacy-policy" class="hover:underline">Privacy Policy</a>
                <a href="/foi" class="hover:underline">FOI</a>
                <a href="/feedback" class="hover:underline">Feedback</a>
            </div>
            &copy; {{ new Date().getFullYear() }} Municipality CMS Template
        </footer>
    </div>
</template>

<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
// Public layout logic (if any)
const page = usePage();
const settings = page.props.siteSettings || {};
const metaTitle = page.props.metaTitle || settings.site_title || 'Municipality of Camarines Sur';
const metaDescription = page.props.metaDescription || settings.site_description || 'Official website of the municipality.';
const metaKeywords = settings.site_keywords || 'municipality, camarines sur, lgu, government';
const ogImage = page.props.metaImage || settings.og_image || '/favicon.png';
</script>
