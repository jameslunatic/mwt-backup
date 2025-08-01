<template>
    <div class="ContentArea">
        <!-- Content Area - Two Column Layout -->
        <div class="py-16 bg-gray-50 dark:bg-gray-900">
            <div class="container mx-auto px-4">
                <div class="grid lg:grid-cols-4 gap-8">
                    <!-- Main Content Area (3 columns) -->
                    <div class="lg:col-span-3">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
                            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">
                                Welcome to Municipality of Camarines Sur
                            </h2>
                            
                            <div class="prose max-w-none dark:prose-invert">
                                <p class="text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                                    Welcome to the official website of the Municipality of Camarines Sur. We are committed to providing 
                                    efficient and transparent public service to our constituents. Our municipality is dedicated to 
                                    fostering sustainable development, preserving our rich cultural heritage, and improving the quality 
                                    of life for all our residents.
                                </p>
                                
                                <!-- Mission & Vision Section -->
                                <div class="grid md:grid-cols-2 gap-6 mb-8">
                                    <div class="bg-blue-50 dark:bg-blue-900/20 p-6 rounded-lg border border-blue-200 dark:border-blue-800">
                                        <h3 class="text-xl font-semibold text-blue-900 dark:text-blue-100 mb-3">Our Mission</h3>
                                        <p class="text-blue-800 dark:text-blue-200">
                                            To provide excellent public service and promote sustainable development for a progressive 
                                            and resilient community.
                                        </p>
                                    </div>
                                    <div class="bg-green-50 dark:bg-green-900/20 p-6 rounded-lg border border-green-200 dark:border-green-800">
                                        <h3 class="text-xl font-semibold text-green-900 dark:text-green-100 mb-3">Our Vision</h3>
                                        <p class="text-green-800 dark:text-green-200">
                                            A model municipality known for good governance, economic prosperity, and environmental 
                                            sustainability.
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- Latest News Section -->
                                <div class="mb-8">
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Latest News & Updates</h3>
                                    <p class="text-gray-600 dark:text-gray-400">Stay updated with the latest news and announcements from our municipality.</p>
                                </div>
                                
                                <!-- Administrative Orders Section -->
                                <div class="mb-8">
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Administrative Orders & Executive Orders</h3>
                                    <p class="text-gray-600 dark:text-gray-400">Access official documents and administrative orders.</p>
                                </div>
                                
                                <!-- Online Services Section -->
                                <div class="mb-8">
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Online Services</h3>
                                    <p class="text-gray-600 dark:text-gray-400">Access various municipal services online.</p>
                                    </div>
                                    
                                <!-- Transparency Section -->
                                <div class="mb-8">
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Transparency</h3>
                                    <p class="text-gray-600 dark:text-gray-400">View transparency reports and public documents.</p>
                                 </div>
                                 
                                <!-- Events Section -->
                                <div class="mb-8">
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Upcoming Events</h3>
                                    <p class="text-gray-600 dark:text-gray-400">Discover upcoming events and community activities.</p>
                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sidebar (1 column) -->
                    <div class="lg:col-span-1">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Quick Links</h3>
                                <div class="space-y-3">
                                <a href="/news" class="block text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">News & Updates</a>
                                <a href="/events" class="block text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">Events</a>
                                <a href="/officials" class="block text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">Local Officials</a>
                                <a href="/departments" class="block text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">Departments</a>
                                <a href="/transparency" class="block text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">Transparency</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
// Component logic can be added here if needed
</script>