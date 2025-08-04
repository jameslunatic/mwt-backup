<template>
    <div class="topbar">
                <!-- 1. Top Bar - 45px height -->
                <div class="h-[45px] bg-gray-900 text-white">
            <div class="container mx-auto h-full px-4">
                <div class="flex h-full items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <img 
                            src="/images/logo.png" 
                            alt="Agency Logo" 
                            class="w-9 h-9 rounded-lg object-cover ml-[13px] my-[15px]"
                        />
                    </div>
                    <div class="flex items-center space-x-2">
                        <!-- Home Button -->
                        <div class="relative group">
                            <Link href="/" class="text-xs hover:text-blue-400">
                            Home
                        </Link>
                        </div>

                        <!-- About Us Button -->
                        <div class="relative group">
                            <button class="text-xs hover:text-blue-400 px-3 py-1 rounded transition-colors">
                                About Us
                            </button>
                            <div class="absolute top-full left-0 bg-gray-800 text-white text-xs rounded shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 min-w-[150px] z-50">
                                <Link href="/TheMunicipality" class="block px-4 py-2 hover:bg-gray-700">The Municipality</Link>
                                <Link href="/BarangayAnayan" class="block px-4 py-2 hover:bg-gray-700">The Barangays</Link>
                                <a href="/Attractions" class="block px-4 py-2 hover:bg-gray-700">Attractions</a>
                                <a href="/Awards&Recognition" class="block px-4 py-2 hover:bg-gray-700">Awards and Recognition</a>
                            </div>
                        </div>

                        <!-- Offices Button -->
                        <div class="relative group">
                            <button class="text-xs hover:text-blue-400 px-3 py-1 rounded transition-colors">
                                Offices
                            </button>
                            <div class="absolute top-full left-0 bg-gray-800 text-white text-xs rounded shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 min-w-[150px] z-50">
                                <a href="/Office-Executive" class="block px-4 py-2 hover:bg-gray-700">Executive</a>
                                <a href="/Office-Legislative" class="block px-4 py-2 hover:bg-gray-700">Legislative</a>
                            </div>
                        </div>

                        <!-- National Government Agencies Button -->
                        <div class="relative group">
                            <button class="text-xs hover:text-blue-400 px-3 py-1 rounded transition-colors">
                                National Government Agencies
                            </button>
                            <div class="absolute top-full left-0 bg-gray-800 text-white text-xs rounded shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 min-w-[200px] z-50">
                                <a href="/NGA-FireStation" class="block px-4 py-2 hover:bg-gray-700">Municipal Fire Station</a>
                                <a href="/NGA-PoliceStation" class="block px-4 py-2 hover:bg-gray-700">Police Station</a>
                                <a href="/NGA-Comelec" class="block px-4 py-2 hover:bg-gray-700">COMELEC</a>
                                <a href="/NGA-DepEd" class="block px-4 py-2 hover:bg-gray-700">Department of Education</a>
                                <a href="/NGA-DILG" class="block px-4 py-2 hover:bg-gray-700">DILG Municipal Operations Office</a>
                                <a href="/NGA-DTINegosyoCenter" class="block px-4 py-2 hover:bg-gray-700">DTI Negosyo Center</a>
                            </div>
                        </div>

                        <!-- Transparency Seal Button -->
                        <div class="relative group">
                            <button class="text-xs hover:text-blue-400 px-3 py-1 rounded transition-colors">
                                Transparency Seal
                            </button>
                            <div class="absolute top-full left-0 bg-gray-800 text-white text-xs rounded shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 min-w-[150px] z-50">
                                <a href="/TransparencyLanding" class="block px-4 py-2 hover:bg-gray-700">Transparency Seal</a>
                                <a href="/CertificateOfRegistration" class="block px-4 py-2 hover:bg-gray-700">Certificate of Registration</a>
                                <a href="/SafetySeal" class="block px-4 py-2 hover:bg-gray-700">Safety Seal</a>
                                <a href="/CitezensCharter" class="block px-4 py-2 hover:bg-gray-700">Citizen's Charter</a>
                                <a href="/Archives" class="block px-4 py-2 hover:bg-gray-700">Archives</a>
                            </div>
                        </div>

                        <!-- Products and Services Button -->
                        <div class="relative group">
                            <button class="text-xs hover:text-blue-400 px-3 py-1 rounded transition-colors">
                                Products and Services
                            </button>
                            <div class="absolute top-full left-0 bg-gray-800 text-white text-xs rounded shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 min-w-[200px] z-50">
                                <a href="/BusinessPermit" class="block px-4 py-2 hover:bg-gray-700">Business Permits</a>
                                <a href="/BuildingPermit" class="block px-4 py-2 hover:bg-gray-700">Building Permits</a>
                                <a href="/RealPropertyTax" class="block px-4 py-2 hover:bg-gray-700">Real Property Tax</a>
                                <a href="/HealthServices" class="block px-4 py-2 hover:bg-gray-700">Health Services</a>
                                <a href="/SocialServices" class="block px-4 py-2 hover:bg-gray-700">Social Services</a>
                                <a href="/EducationPrograms" class="block px-4 py-2 hover:bg-gray-700">Education Programs</a>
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
                        <Link href="/contact" class="text-xs hover:text-blue-400">
                            Contact Us
                        </Link>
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
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>

