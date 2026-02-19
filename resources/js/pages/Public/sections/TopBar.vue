<template>
    <div class="topbar">
        <!-- Top Bar - 45px height -->
        <div class="h-[45px] bg-gray-900 text-white">
            <div class="container mx-auto h-full px-4">
                <div class="flex h-full items-center justify-between">
                    <!-- Logo -->
                    <Link href="/">
                        <div class="flex items-center space-x-4">
                            <img
                                v-if="siteSettings.logo"
                                :src="siteSettings.logo"
                                alt="Agency Logo"
                                class="my-[15px] ml-[13px] h-9 w-9 rounded-lg object-cover"
                            />
                        </div>
                    </Link>

                    <!-- Desktop Nav Buttons -->
                    <div class="hidden items-center space-x-2 lg:flex">
                        <div class="group relative">
                            <Link href="/" class="rounded px-3 py-1 text-xs transition-colors hover:text-blue-400">Home</Link>
                        </div>

                        <div class="group relative">
                            <a href="/AboutUs"> <button class="rounded px-3 py-1 text-xs transition-colors hover:text-blue-400">About Us</button></a>
                            <div
                                class="invisible absolute top-full left-0 z-50 min-w-[150px] rounded bg-gray-800 text-xs text-white opacity-0 shadow-lg transition-all duration-200 group-hover:visible group-hover:opacity-100"
                            >
                                <Link href="/TheMunicipality" class="block px-4 py-2 hover:bg-gray-700">The Municipality</Link>

                                <div class="relative">
                                    <Link href="/barangays" class="peer block px-4 py-2 hover:bg-gray-700"> The Barangays </Link>

                                    <div
                                        class="invisible absolute top-0 left-full z-50 min-w-[150px] rounded bg-gray-800 text-xs text-white opacity-0 shadow-lg transition-all duration-200 peer-hover:visible peer-hover:opacity-100 hover:visible hover:opacity-100"
                                    >
                                        <Link
                                            v-for="barangay in barangays"
                                            :key="barangay.slug"
                                            :href="route('public.barangay.show', { slug: barangay.slug })"
                                            class="block px-3 py-2 hover:bg-gray-700"
                                        >
                                            Brgy. {{ barangay.name }}
                                        </Link>
                                        <div v-if="!activeBarangays.length" class="block px-4 py-2 text-gray-400 italic">No Barangays</div>
                                    </div>
                                </div>
                                <a href="/Attractions" class="block px-4 py-2 hover:bg-gray-700">Attractions</a>
                                <a href="/Awards&Recognition" class="block px-4 py-2 hover:bg-gray-700">Awards and Recognition</a>
                            </div>
                        </div>

                        <!-- <div class="group relative">
                            <button class="rounded px-3 py-1 text-xs transition-colors hover:text-blue-400">Offices</button>
                            <div
                                class="invisible absolute top-full left-0 z-50 min-w-[150px] rounded bg-gray-800 text-xs text-white opacity-0 shadow-lg transition-all duration-200 group-hover:visible group-hover:opacity-100"
                            >
                                <a href="/Office-Executive" class="block px-4 py-2 hover:bg-gray-700">Executive</a>
                                <a href="/Office-Legislative" class="block px-4 py-2 hover:bg-gray-700">Legislative</a>
                            </div>
                        </div> -->

                        <div class="group relative">
                            <a href="/NGA" class="rounded px-3 py-1 text-xs transition-colors hover:text-blue-400">National Government Agencies</a>
                            <div
                                class="invisible absolute top-full left-0 z-50 min-w-[200px] rounded bg-gray-800 text-xs text-white opacity-0 shadow-lg transition-all duration-200 group-hover:visible group-hover:opacity-100"
                            >
                                <a href="/NGA-FireStation" class="block px-4 py-2 hover:bg-gray-700">Municipal Fire Station</a>
                                <a href="/NGA-PoliceStation" class="block px-4 py-2 hover:bg-gray-700">Police Station</a>
                                <a href="/NGA-Comelec" class="block px-4 py-2 hover:bg-gray-700">COMELEC</a>
                                <a href="/NGA-DepEd" class="block px-4 py-2 hover:bg-gray-700">Department of Education</a>
                                <a href="/NGA-DILG" class="block px-4 py-2 hover:bg-gray-700">DILG Municipal Operations Office</a>
                                <a href="/NGA-DTINegosyoCenter" class="block px-4 py-2 hover:bg-gray-700">DTI Negosyo Center</a>
                            </div>
                        </div>

                        <div class="group relative">
                            <a href="/TransparencyLanding" class="rounded px-3 py-1 text-xs transition-colors hover:text-blue-400"
                                >Transparency Seal</a
                            >
                            <div
                                class="invisible absolute top-full left-0 z-50 min-w-[150px] rounded bg-gray-800 text-xs text-white opacity-0 shadow-lg transition-all duration-200 group-hover:visible group-hover:opacity-100"
                            >
                                <a href="/TransparencySeal" class="block px-4 py-2 hover:bg-gray-700">Transparency Seal</a>
                                <a href="/CertificateOfRegistration" class="block px-4 py-2 hover:bg-gray-700">Certificate of Registration</a>
                                <a href="/SafetySeal" class="block px-4 py-2 hover:bg-gray-700">Safety Seal</a>
                                <a href="/CitizensCharter" class="block px-4 py-2 hover:bg-gray-700">Citizen's Charter</a>
                                <a href="/Archives" class="block px-4 py-2 hover:bg-gray-700">Archives</a>
                            </div>
                        </div>

                        <div class="group relative">
                            <button class="rounded px-3 py-1 text-xs transition-colors hover:text-blue-400">Products and Services</button>
                            <div
                                class="invisible absolute top-full left-0 z-50 min-w-[200px] rounded bg-gray-800 text-xs text-white opacity-0 shadow-lg transition-all duration-200 group-hover:visible group-hover:opacity-100"
                            >
                                <a href="/BusinessPermit" class="block px-4 py-2 hover:bg-gray-700">Business Permits</a>
                                <a href="/BuildingPermit" class="block px-4 py-2 hover:bg-gray-700">Building Permits</a>
                                <a href="/RealPropertyTax" class="block px-4 py-2 hover:bg-gray-700">Real Property Tax</a>
                                <a href="/HealthServices" class="block px-4 py-2 hover:bg-gray-700">Health Services</a>
                                <a href="/SocialServices" class="block px-4 py-2 hover:bg-gray-700">Social Services</a>
                                <a href="/EducationPrograms" class="block px-4 py-2 hover:bg-gray-700">Education Programs</a>
                            </div>
                        </div>
                    </div>

                    <!-- Search & Auth Links -->
                    <div class="flex items-center space-x-4">
                        <!-- <div class="relative">
                            <input
                                type="text"
                                placeholder="Search..."
                                class="h-6 w-48 rounded border border-gray-700 bg-gray-800 px-3 py-1 text-xs text-white placeholder-gray-400 focus:border-blue-400 focus:outline-none"
                            />
                            <button class="absolute top-1/2 right-2 -translate-y-1/2 transform text-gray-400 hover:text-white">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                    ></path>
                                </svg>
                            </button>
                        </div> -->
                        <Link href="/contact" class="text-xs hover:text-blue-400">Contact Us</Link>
                        <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="text-xs hover:text-blue-400">Dashboard</Link>
                        <template v-else>
                            <Link :href="route('login')" class="text-xs hover:text-blue-400">Login</Link>
                            <Link :href="route('register')" class="text-xs hover:text-blue-400">Register</Link>
                        </template>
                    </div>

                    <!-- Mobile Menu Toggle -->
                    <div class="lg:hidden">
                        <button @click="toggleMobileMenu" class="text-white focus:outline-none">☰</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div v-if="mobileMenuOpen" class="fixed top-[45px] left-0 z-50 w-full bg-gray-900 px-4 py-2 text-white lg:hidden">
            <Link href="/" class="block px-3 py-2 text-xs hover:text-blue-400">Home</Link>
            <Link href="/AboutUs" class="block px-3 py-2 text-xs hover:text-blue-400">About Us</Link>
            <Link href="/Offices" class="block px-3 py-2 text-xs hover:text-blue-400">Offices</Link>
            <Link href="/NGA" class="block px-3 py-2 text-xs hover:text-blue-400">National Goverment Agencies</Link>
            <Link href="/TransparencyLanding" class="block px-3 py-2 text-xs hover:text-blue-400">Transparency Landing</Link>
            <Link href="/Products&Services" class="block px-3 py-2 text-xs hover:text-blue-400">Product and Services</Link>
            <div class="my-2 border-t border-gray-700 pt-2">
                <Link href="/contact" class="block px-3 py-2 text-xs hover:text-blue-400">Contact Us</Link>
                <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="block px-3 py-2 text-xs hover:text-blue-400">Dashboard</Link>
                <template v-else>
                    <Link :href="route('login')" class="block px-3 py-2 text-xs hover:text-blue-400">Login</Link>
                    <Link :href="route('register')" class="block px-3 py-2 text-xs hover:text-blue-400">Register</Link>
                </template>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

// Define the shape of the data for clarity
/**
 * @typedef {object} Barangay
 * @property {string} name
 * @property {string} slug
 */

const page = usePage();
const siteSettings = page.props.settings || {};
const activeBarangays = page.props.activeBarangays || [];

const mobileMenuOpen = ref(false);
const toggleMobileMenu = () => {
    mobileMenuOpen.value = !mobileMenuOpen.value;
};
const barangays = computed(() => page.props.barangays || []);
</script>
