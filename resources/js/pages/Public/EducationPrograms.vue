<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import { ref } from 'vue';
import BackToTop from './sections/BackToTop.vue';

// Reactive data for education programs
const selectedProgram = ref('all');

const educationPrograms = ref([
    {
        id: 'scholarship-program',
        title: 'Municipal Scholarship Program',
        description: 'Financial assistance for deserving students pursuing higher education',
        icon: '🎓',
        requirements: ['High academic standing', 'Family income certificate', 'Barangay clearance', 'Enrollment certificate'],
        duration: '10-15 business days',
        amount: '₱10,000 - ₱25,000 per semester'
    },
    {
        id: 'technical-vocational',
        title: 'Technical-Vocational Training',
        description: 'Skills development programs for employment and entrepreneurship',
        icon: '🔧',
        requirements: ['Age 18-35 years old', 'High school graduate', 'Interest assessment', 'Barangay endorsement'],
        duration: '3-6 months training',
        amount: 'Free training with allowance'
    },
    {
        id: 'adult-literacy',
        title: 'Adult Literacy Program',
        description: 'Basic education for adults who missed formal schooling',
        icon: '📖',
        requirements: ['Age 18+ years old', 'No formal education', 'Willingness to learn', 'Barangay clearance'],
        duration: '6-12 months program',
        amount: 'Free education with materials'
    },
    {
        id: 'special-education',
        title: 'Special Education Support',
        description: 'Educational assistance for children with special needs',
        icon: '🌟',
        requirements: ['Medical assessment', 'Parent consent', 'Individual education plan', 'Barangay clearance'],
        duration: 'Ongoing support',
        amount: 'Free specialized education'
    },
    {
        id: 'computer-literacy',
        title: 'Computer Literacy Program',
        description: 'Basic computer skills training for all ages',
        icon: '💻',
        requirements: ['Age 12+ years old', 'Basic reading skills', 'Interest in technology', 'Registration'],
        duration: '2-3 months course',
        amount: 'Free training with certificate'
    },
    {
        id: 'distance-learning',
        title: 'Distance Learning Support',
        description: 'Support for students in remote areas and online learning',
        icon: '🌐',
        requirements: ['Enrollment in distance learning', 'Internet access', 'Device availability', 'Parent support'],
        duration: 'Academic year support',
        amount: 'Free learning materials and support'
    }
]);

const schoolFacilities = ref([
    {
        title: 'Elementary Schools',
        description: 'Primary education facilities serving young learners',
        icon: '🏫',
        count: '8 schools',
        students: '2,500+ students'
    },
    {
        title: 'High Schools',
        description: 'Secondary education institutions',
        icon: '🎒',
        count: '3 schools',
        students: '1,800+ students'
    },
    {
        title: 'Technical Schools',
        description: 'Vocational and technical training centers',
        icon: '🔧',
        count: '2 centers',
        students: '500+ students'
    },
    {
        title: 'Learning Centers',
        description: 'Community-based learning facilities',
        icon: '📚',
        count: '5 centers',
        students: '300+ learners'
    },
    {
        title: 'Computer Laboratories',
        description: 'Technology-enabled learning spaces',
        icon: '💻',
        count: '6 labs',
        students: 'All students'
    },
    {
        title: 'Library Facilities',
        description: 'Reading and research centers',
        icon: '📖',
        count: '4 libraries',
        students: 'All students'
    }
]);

const academicAchievements = ref([
    {
        title: 'Academic Excellence',
        description: 'High performance in national assessments',
        icon: '🏆',
        achievement: '95% passing rate'
    },
    {
        title: 'Scholarship Recipients',
        description: 'Students receiving educational support',
        icon: '🎓',
        achievement: '150+ scholars'
    },
    {
        title: 'Skills Development',
        description: 'Technical and vocational training graduates',
        icon: '🔧',
        achievement: '300+ graduates'
    },
    {
        title: 'Literacy Rate',
        description: 'Adult literacy program success',
        icon: '📖',
        achievement: '98% literacy rate'
    },
    {
        title: 'Employment Rate',
        description: 'Graduates employed after training',
        icon: '💼',
        achievement: '85% employment rate'
    },
    {
        title: 'Community Engagement',
        description: 'Educational outreach programs',
        icon: '🤝',
        achievement: '12 barangays served'
    }
]);

const selectProgram = (programId: string) => {
    selectedProgram.value = programId;
};
</script>

<template>
    <TopBar/>
    <MastHead/>

    <div class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-4 gap-8">
                <div class="lg:col-span-3">
                    <!-- Education Programs Header -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Municipal Education Programs</h2>
                        <div class="flex justify-center mb-8">
                            <div class="relative w-160 h-80">
                                <img 
                                    src="/images/education-programs.jpg" 
                                    alt="Education Programs" 
                                    class="w-full h-full object-cover rounded-lg"
                                />
                            </div>
                        </div>
                        
                        <!-- Education Programs Description -->
                        <div class="bg-blue-50 rounded-lg p-6 mb-6">
                            <h3 class="text-xl font-bold text-blue-900 mb-4">About Our Education Programs</h3>
                            <p class="text-blue-800 leading-relaxed mb-4">
                                The Municipal Education Office is committed to providing quality education and learning opportunities 
                                for all residents of our municipality. We believe that education is the foundation for personal 
                                development and community progress.
                            </p>
                            <p class="text-blue-800 leading-relaxed">
                                Our comprehensive education programs include formal schooling, technical-vocational training, 
                                adult literacy, and special education support, all designed to meet the diverse learning needs 
                                of our community.
                            </p>
                        </div>

                        <!-- Downloadable Forms -->
                        <div class="mt-8 text-center">
                            <a href="#" class="inline-block bg-blue-600 text-white rounded-lg shadow-lg px-6 py-3 hover:bg-blue-700 transition-colors">
                                Download Education Program Forms
                            </a>
                        </div>
                    </div>

                    <!-- Available Education Programs -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Available Education Programs</h3>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div 
                                v-for="program in educationPrograms" 
                                :key="program.id"
                                class="bg-gray-50 rounded-lg p-6 hover:shadow-md transition-shadow cursor-pointer"
                                @click="selectProgram(program.id)"
                            >
                                <div class="flex items-start space-x-4">
                                    <div class="text-3xl">{{ program.icon }}</div>
                                    <div class="flex-1">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ program.title }}</h4>
                                        <p class="text-gray-600 text-sm mb-3">{{ program.description }}</p>
                                        
                                        <div class="space-y-2 text-xs">
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Requirements:</span>
                                                <span class="text-gray-700">{{ program.requirements.join(', ') }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Duration:</span>
                                                <span class="text-gray-700">{{ program.duration }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Support Amount:</span>
                                                <span class="text-gray-700 font-medium">{{ program.amount }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- School Facilities -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">School Facilities & Infrastructure</h3>
                        
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div 
                                v-for="facility in schoolFacilities" 
                                :key="facility.title"
                                class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border border-blue-200"
                            >
                                <div class="flex items-center space-x-3 mb-3">
                                    <div class="text-2xl">{{ facility.icon }}</div>
                                    <div>
                                        <h4 class="font-semibold text-blue-900">{{ facility.title }}</h4>
                                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ facility.count }}</span>
                                    </div>
                                </div>
                                <p class="text-sm text-blue-800 mb-2">{{ facility.description }}</p>
                                <p class="text-xs text-blue-700"><strong>Students:</strong> {{ facility.students }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Academic Achievements -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Academic Achievements & Statistics</h3>
                        
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div 
                                v-for="achievement in academicAchievements" 
                                :key="achievement.title"
                                class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border border-green-200"
                            >
                                <div class="flex items-center space-x-3 mb-3">
                                    <div class="text-2xl">{{ achievement.icon }}</div>
                                    <div>
                                        <h4 class="font-semibold text-green-900">{{ achievement.title }}</h4>
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">{{ achievement.achievement }}</span>
                                    </div>
                                </div>
                                <p class="text-sm text-green-800">{{ achievement.description }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Application Process -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Application Process</h3>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">Step-by-Step Process</h4>
                                <ol class="space-y-3 text-sm text-gray-700">
                                    <li class="flex items-start">
                                        <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs mr-3 mt-0.5">1</span>
                                        <span>Visit the Municipal Education Office</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs mr-3 mt-0.5">2</span>
                                        <span>Submit required documents and application form</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs mr-3 mt-0.5">3</span>
                                        <span>Undergo assessment and interview</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs mr-3 mt-0.5">4</span>
                                        <span>Wait for approval and processing</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs mr-3 mt-0.5">5</span>
                                        <span>Receive educational support or enrollment</span>
                                    </li>
                                </ol>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">Required Documents</h4>
                                <ul class="space-y-2 text-sm text-gray-700">
                                    <li>• Valid government-issued ID</li>
                                    <li>• Certificate of enrollment or admission</li>
                                    <li>• Family income certificate</li>
                                    <li>• Academic records or transcript</li>
                                    <li>• Barangay clearance</li>
                                    <li>• Recent 2x2 ID picture</li>
                                    <li>• Medical certificate (if required)</li>
                                    <li>• Additional documents as required</li>
                                </ul>
                            </div>
                        </div>
                    </div>


                    <!-- Contact Information -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Contact Information</h3>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Municipal Education Office</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Address:</strong> Municipal Hall, Education Section</p>
                                    <p><strong>Phone:</strong> (054) 123-4569</p>
                                    <p><strong>Email:</strong> education@municipality.gov.ph</p>
                                    <p><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</p>
                                    <p><strong>Emergency:</strong> 24/7 Hotline Available</p>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-3">Education Personnel</h4>
                                <div class="space-y-2 text-sm text-gray-600">
                                    <p><strong>Municipal Education Officer:</strong> Ms. Maria Santos</p>
                                    <p><strong>Scholarship Coordinator:</strong> Mr. Juan Dela Cruz</p>
                                    <p><strong>Technical Training Officer:</strong> Ms. Ana Reyes</p>
                                    <p><strong>Special Education Coordinator:</strong> Mr. Pedro Martinez</p>
                                    <p><strong>Adult Education Officer:</strong> Ms. Rosa Garcia</p>
                                </div>
                            </div>
                        </div>

                        
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="lg:col-span-1">
                    <RightSideBar/>
                </div>
            </div>
        </div>
    </div>

    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>
</template>