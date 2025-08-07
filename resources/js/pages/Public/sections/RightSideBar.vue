<template>
<!-- Right Sidebar (1 column) -->
<div class="lg:col-span-1">
    <div class="space-y-6">
        <!-- Four Content Boxes Section -->
        <div class="space-y-4">
            <!-- Transparency Seal -->
            <a href="/TransparencyLanding" class="block w-full">
                <img 
                    src="/images/transparency-seal.jpg" 
                    alt="Transparency Seal" 
                    class="w-68 h-68"
                    onerror="this.src='/images/placeholder-seal.jpg'"
                />
            </a>

            <!-- Certificate of Registration -->
            <a href="/CertificateOfRegistration" class="block w-full">
                <img 
                    src="/images/certificate-registration.jpg" 
                    alt="Certificate of Registration" 
                    class="w-68"
                    onerror="this.src='/images/placeholder-certificate.jpg'"
                />
            </a>

            <!-- Safety Seal -->
            <a href="/SafetySeal" class="block w-full">
                <img 
                    src="/images/Safety-seal.png" 
                    alt="Safety Seal" 
                    class="w-68"
                    onerror="this.src='/images/placeholder-safety.jpg'"
                />
            </a>

            <!-- Citizen's Charter -->
            <a href="/CitizensCharter" class="block w-full">
                <img 
                    src="/images/citizens-charter.png" 
                    alt="Citizen's Charter" 
                    class="w-68"
                    onerror="this.src='/images/placeholder-charter.jpg'"
                />
            </a>
        </div>

        <!-- Archives Dropdown -->
        <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900">Archives</h3>
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
            </div>

            <div class="mb-4">
                <label for="archive-month" class="block text-sm font-medium text-gray-700 mb-2">Select Month</label>
                <select 
                    id="archive-month" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-gray-500 text-sm"
                >
                    <option value="">Choose a month...</option>
                    <option value="2024-07">July 2024</option>
                    <option value="2024-06">June 2024</option>
                    <option value="2024-05">May 2024</option>
                    <option value="2024-04">April 2024</option>
                    <option value="2024-03">March 2024</option>
                    <option value="2024-02">February 2024</option>
                    <option value="2024-01">January 2024</option>
                    <option value="2023-12">December 2023</option>
                    <option value="2023-11">November 2023</option>
                    <option value="2023-10">October 2023</option>
                    <option value="2023-09">September 2023</option>
                    <option value="2023-08">August 2023</option>
                </select>
            </div>

            <div class="bg-white rounded-lg p-4 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="font-semibold text-gray-900 text-sm">Recent Archives</h4>
                    <span class="text-xs text-gray-500">Last updated: Today</span>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-gray-600">July 2024</span>
                        <span class="text-gray-500">15 documents</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-gray-600">June 2024</span>
                        <span class="text-gray-500">23 documents</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-gray-600">May 2024</span>
                        <span class="text-gray-500">18 documents</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</template>