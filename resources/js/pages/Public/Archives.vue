<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import { ref, computed } from 'vue';

// Type definitions
interface ArchiveDocument {
    title: string;
    date: string;
    type: string;
    size: string;
}

interface YearData {
    [category: string]: ArchiveDocument[];
}

interface ArchiveData {
    [year: string]: YearData;
}

// Reactive data for archives
const selectedYear = ref('2024');
const selectedCategory = ref('all');
const searchQuery = ref('');

const years = ['2024', '2023', '2022', '2021', '2020', '2019', '2018'];

const archiveData = ref<ArchiveData>({
    '2024': {
        'news': [
            { title: 'Municipal Development Projects 2024', date: 'December 2024', type: 'PDF', size: '2.1 MB' },
            { title: 'Annual Report 2024', date: 'November 2024', type: 'PDF', size: '3.5 MB' },
            { title: 'Budget Report 2024', date: 'October 2024', type: 'PDF', size: '1.8 MB' }
        ],
        'events': [
            { title: 'Municipal Fiesta 2024', date: 'September 2024', type: 'PDF', size: '1.2 MB' },
            { title: 'Barangay Assembly 2024', date: 'August 2024', type: 'PDF', size: '0.9 MB' }
        ],
        'ordinances': [
            { title: 'Municipal Ordinance No. 2024-001', date: 'July 2024', type: 'PDF', size: '0.8 MB' },
            { title: 'Municipal Ordinance No. 2024-002', date: 'June 2024', type: 'PDF', size: '1.1 MB' }
        ]
    },
    '2023': {
        'news': [
            { title: 'Municipal Development Projects 2023', date: 'December 2023', type: 'PDF', size: '2.0 MB' },
            { title: 'Annual Report 2023', date: 'November 2023', type: 'PDF', size: '3.2 MB' }
        ],
        'events': [
            { title: 'Municipal Fiesta 2023', date: 'September 2023', type: 'PDF', size: '1.1 MB' }
        ],
        'ordinances': [
            { title: 'Municipal Ordinance No. 2023-001', date: 'July 2023', type: 'PDF', size: '0.7 MB' }
        ]
    },
    '2022': {
        'news': [
            { title: 'Municipal Development Projects 2022', date: 'December 2022', type: 'PDF', size: '1.9 MB' },
            { title: 'Annual Report 2022', date: 'November 2022', type: 'PDF', size: '3.0 MB' }
        ],
        'events': [
            { title: 'Municipal Fiesta 2022', date: 'September 2022', type: 'PDF', size: '1.0 MB' }
        ]
    },
    '2021': {
        'news': [
            { title: 'Municipal Development Projects 2021', date: 'December 2021', type: 'PDF', size: '1.9 MB' },
            { title: 'Annual Report 2021', date: 'November 2021', type: 'PDF', size: '3.0 MB' }
        ],
        'events': [
            { title: 'Municipal Fiesta 2021', date: 'September 2021', type: 'PDF', size: '1.0 MB' }
        ]
    },
    '2020': {
        'news': [
            { title: 'Municipal Development Projects 2020', date: 'November 2020', type: 'PDF', size: '2.9 MB' },
            { title: 'Annual Report 2020', date: 'November 2020', type: 'PDF', size: '4.0 MB' }
        ],
        'eveordinances': [
            { title: 'Municipal Ordinance No. 2020-002', date: 'June 2020', type: 'PDF', size: '2.1 MB' }
        ]
    },
    '2019': {
        'news': [
            { title: 'Municipal Development Projects 2019', date: 'December 2019', type: 'PDF', size: '3.9 MB' },
            { title: 'Annual Report 2019', date: 'November 2019', type: 'PDF', size: '2.0 MB' }
        ],
        'eveordinances': [
            { title: 'Municipal Ordinance No. 2019-002', date: 'June 2019', type: 'PDF', size: '2.1 MB' }
        ]
    },'2018': {
        'news': [
            { title: 'Municipal Development Projects 2018', date: 'December 2018', type: 'PDF', size: '3.9 MB' },
            { title: 'Annual Report 2018', date: 'November 2018', type: 'PDF', size: '2.0 MB' }
        ],
        'eveordinances': [
            { title: 'Municipal Ordinance No. 2018-001', date: 'June 2018', type: 'PDF', size: '5.1 MB' },
            { title: 'Municipal Ordinance No. 2018-003', date: 'August 2018', type: 'PDF', size: '4.5 MB' }
        ]
    }
});

const categories = [
    { id: 'all', name: 'All Documents', icon: '📋' },
    { id: 'news', name: 'News & Reports', icon: '📰' },
    { id: 'events', name: 'Events', icon: '🎉' },
    { id: 'ordinances', name: 'Ordinances', icon: '⚖️' },
    { id: 'resolutions', name: 'Resolutions', icon: '📜' },
    { id: 'budget', name: 'Budget Reports', icon: '💰' }
];

const selectYear = (year: string) => {
    selectedYear.value = year;
};

const selectCategory = (categoryId: string) => {
    selectedCategory.value = categoryId;
};

const filteredDocuments = computed(() => {
    const yearData = archiveData.value[selectedYear.value] || {};
    let documents: any[] = [];
    
    Object.entries(yearData).forEach(([category, docs]) => {
        if (selectedCategory.value === 'all' || selectedCategory.value === category) {
            documents = documents.concat(docs);
        }
    });
    
    if (searchQuery.value) {
        documents = documents.filter(doc => 
            doc.title.toLowerCase().includes(searchQuery.value.toLowerCase())
        );
    }
    
    return documents;
});
</script>

<template>
    <TopBar/>
    <MastHead/>

    <div class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-4 gap-8">
                <div class="lg:col-span-3">
                    <!-- Archives Header -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Municipal Archives</h2>
                        <div class="flex justify-center mb-8">
                            <div class="relative w-full h-full">
                                <img 
                                    src="/images/Archive.webp" 
                                    alt="Municipal Archives" 
                                    class="w-full h-full object-cover rounded-lg"
                                />
                            </div>
                        </div>
                        
                        <!-- Archives Description -->
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <h3 class="text-xl font-bold text-black mb-4">About Our Archives</h3>
                            <p class="text-gray-800 leading-relaxed mb-4">
                                The Municipal Archives serves as the official repository of all municipal documents, records, and historical materials. 
                                Our archives contain valuable information about the municipality's development, governance, and community activities 
                                throughout the years.
                            </p>
                            <p class="text-gray-800 leading-relaxed">
                                Access to these archives promotes transparency, preserves our history, and provides researchers, students, and citizens 
                                with important information about our municipality's past and present.
                            </p>
                        </div>

                        <!-- Archive Features -->
                        <div class="grid md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-black mb-3">Historical Records</h4>
                                <ul class="text-gray-800 space-y-2 text-sm">
                                    <li>• Municipal ordinances and resolutions</li>
                                    <li>• Annual reports and budgets</li>
                                    <li>• Development project records</li>
                                    <li>• Community event documentation</li>
                                </ul>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-black mb-3">Digital Access</h4>
                                <ul class="text-gray-800 space-y-2 text-sm">
                                    <li>• Online document search</li>
                                    <li>• Downloadable PDF files</li>
                                    <li>• Yearly archive organization</li>
                                    <li>• Category-based filtering</li>
                                </ul>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-black mb-3">Research Support</h4>
                                <ul class="text-gray-800 space-y-2 text-sm">
                                    <li>• Academic research assistance</li>
                                    <li>• Genealogical inquiries</li>
                                    <li>• Legal document requests</li>
                                    <li>• Historical data access</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Year Selection -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Select Year</h3>
                        <div class="flex flex-wrap gap-3">
                            <button 
                                v-for="year in years" 
                                :key="year"
                                @click="selectYear(year)"
                                :class="[
                                    'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                                    selectedYear === year 
                                        ? 'bg-blue-600 text-white' 
                                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                                ]"
                            >
                                {{ year }}
                            </button>
                        </div>
                    </div>

                    <!-- Search and Filter -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Search Archives</h3>
                        
                        <!-- Search Bar -->
                        <div class="mb-6">
                            <input 
                                v-model="searchQuery"
                                type="text" 
                                placeholder="Search documents by title..."
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            />
                        </div>

                        <!-- Category Filter -->
                        <div class="flex flex-wrap gap-3 mb-6">
                            <button 
                                v-for="category in categories" 
                                :key="category.id"
                                @click="selectCategory(category.id)"
                                :class="[
                                    'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
                                    selectedCategory === category.id 
                                        ? 'bg-blue-600 text-white' 
                                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                                ]"
                            >
                                {{ category.icon }} {{ category.name }}
                            </button>
                        </div>

                        <!-- Documents Grid -->
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div 
                                v-for="(document, index) in filteredDocuments" 
                                :key="index"
                                class="bg-gray-50 rounded-lg p-4 hover:shadow-md transition-shadow cursor-pointer"
                            >
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex-1">
                                        <h4 class="text-sm font-semibold text-gray-900 mb-1">{{ document.title }}</h4>
                                        <p class="text-xs text-gray-500">{{ document.date }}</p>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ document.type }}</span>
                                        <span class="text-xs text-gray-500">{{ document.size }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <button class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                        View Document
                                    </button>
                                    <button class="text-xs text-green-600 hover:text-green-800 font-medium">
                                        Download
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- No Results Message -->
                        <div v-if="filteredDocuments.length === 0" class="text-center py-8">
                            <p class="text-gray-500">No documents found for the selected criteria.</p>
                        </div>
                    </div>

                    <!-- Archive Statistics -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Archive Statistics</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-blue-600 mb-2">7</div>
                                <div class="text-sm text-gray-600">Years of Records</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-green-600 mb-2">500+</div>
                                <div class="text-sm text-gray-600">Documents Stored</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-purple-600 mb-2">6</div>
                                <div class="text-sm text-gray-600">Document Categories</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-orange-600 mb-2">24/7</div>
                                <div class="text-sm text-gray-600">Online Access</div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Archive Services</h3>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Municipal Archives Office</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Email:</strong> archives@municipality.gov.ph</p>
                                    <p><strong>Phone:</strong> (054) 123-4575</p>
                                    <p><strong>Address:</strong> Municipal Hall, Archives Section</p>
                                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Request Archive Access</h4>
                                <p class="text-sm text-gray-600 mb-4">
                                    Need specific documents or research assistance? Contact our archives office for personalized support.
                                </p>
                                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                                    Request Access
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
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
                    </div>
                </div>
            </div>
        </div>
    </div>

    <AgencyFooter/>
    <StandardFooter/>
</template>