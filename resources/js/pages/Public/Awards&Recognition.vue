<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import { ref, onMounted, onUnmounted } from 'vue';
import BackToTop from './sections/BackToTop.vue';

const isVisible = ref(false)
const headerVisible = ref(false)
const contentVisible = ref(false)
const showBackToTop = ref(false)

const handleScroll = () => {
  if (window.scrollY > 400) {
    showBackToTop.value = true
  } else {
    showBackToTop.value = false
  }
}

const scrollToTop = () => {
  window.scrollTo({ top: 0, behavior: 'smooth' })
}


// Intersection Observer for scroll animations
onMounted(() => {
    window.addEventListener('scroll', handleScroll)

const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const target = entry.target as HTMLElement
        if (target.classList.contains('header-section')) headerVisible.value = true
        if (target.classList.contains('content-section')) contentVisible.value = true
      }
    })
  }, observerOptions)

  // Observe sections after component mounts
  setTimeout(() => {
    const sections = document.querySelectorAll('.animate-section')
    sections.forEach(section => observer.observe(section))
    isVisible.value = true
  }, 100)
})

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
})

// Type definitions
interface Award {
    title: string;
    category: string;
    date: string;
    description: string;
    image: string;
}

interface AwardsByYear {
    [key: number]: Award[];
}

// Reactive data for awards by year
const selectedYear = ref(2025);
const awardsData = ref<AwardsByYear>({
    2025: [
        {
            title: "Seal of Good Local Governance (SGLG) Award",
            category: "Governance Excellence",
            date: "December 2025",
            description: "Recognition for excellence in local governance, transparency, and public service delivery.",
            image: "/images/awards/sglg-2025.jpg"
        },
        {
            title: "Best Tourism Municipality",
            category: "Tourism Development",
            date: "November 2025",
            description: "Awarded for outstanding tourism initiatives and cultural preservation efforts.",
            image: "/images/awards/tourism-2025.jpg"
        },
        {
            title: "Environmental Protection Excellence",
            category: "Environmental Management",
            date: "October 2025",
            description: "Recognition for sustainable environmental practices and waste management programs.",
            image: "/images/awards/environment-2025.jpg"
        },
        {
            title: "Digital Transformation Award",
            category: "Technology Innovation",
            date: "September 2025",
            description: "Awarded for successful implementation of digital services and e-governance initiatives.",
            image: "/images/awards/digital-2025.jpg"
        }
    ],
    2024: [
        {
            title: "Child-Friendly Municipality",
            category: "Social Services",
            date: "December 2024",
            description: "Recognition for programs and policies that promote child welfare and development.",
            image: "/images/awards/child-friendly-2024.jpg"
        },
        {
            title: "Agricultural Development Excellence",
            category: "Agricultural Development",
            date: "November 2024",
            description: "Awarded for outstanding agricultural programs and support to local farmers.",
            image: "/images/awards/agriculture-2024.jpg"
        },
        {
            title: "Health Service Delivery Award",
            category: "Healthcare",
            date: "October 2024",
            description: "Recognition for excellent healthcare services and public health programs.",
            image: "/images/awards/health-2024.jpg"
        }
    ],
    2023: [
        {
            title: "Disaster Risk Reduction Excellence",
            category: "Disaster Management",
            date: "December 2023",
            description: "Awarded for effective disaster preparedness and response programs.",
            image: "/images/awards/disaster-2023.jpg"
        },
        {
            title: "Education Support Award",
            category: "Education",
            date: "November 2023",
            description: "Recognition for supporting educational programs and school infrastructure development.",
            image: "/images/awards/education-2023.jpg"
        },
        {
            title: "Infrastructure Development Award",
            category: "Infrastructure",
            date: "October 2023",
            description: "Awarded for successful completion of major infrastructure projects.",
            image: "/images/awards/infrastructure-2023.jpg"
        }
    ],
    2022: [
        {
            title: "Community Development Excellence",
            category: "Community Development",
            date: "December 2022",
            description: "Recognition for outstanding community development programs and initiatives.",
            image: "/images/awards/community-2022.jpg"
        },
        {
            title: "Cultural Preservation Award",
            category: "Cultural Heritage",
            date: "November 2022",
            description: "Awarded for efforts in preserving and promoting local cultural heritage.",
            image: "/images/awards/cultural-2022.jpg"
        }
    ],
    2021: [
        {
            title: "Community Development Excellence",
            category: "Community Development",
            date: "December 2021",
            description: "Recognition for outstanding community development programs and initiatives.",
            image: "/images/awards/community-2022.jpg"
        },
        {
            title: "Cultural Preservation Award",
            category: "Cultural Heritage",
            date: "November 2021",
            description: "Awarded for efforts in preserving and promoting local cultural heritage.",
            image: "/images/awards/cultural-2022.jpg"
        },
        {
            title: "Environmental Protection Excellence",
            category: "Environmental Management",
            date: "October 2021",
            description: "Recognition for sustainable environmental practices and waste management programs.",
            image: "/images/awards/environment-2021.jpg"
        },
    ],
    2020: [
        {
            title: "Community Development Excellence",
            category: "Community Development",
            date: "December 2020",
            description: "Recognition for outstanding community development programs and initiatives.",
            image: "/images/awards/community-2022.jpg"
        },
        {
            title: "Cultural Preservation Award",
            category: "Cultural Heritage",
            date: "November 2020",
            description: "Awarded for efforts in preserving and promoting local cultural heritage.",
            image: "/images/awards/cultural-2022.jpg"
        },
        {
            title: "Environmental Protection Excellence",
            category: "Environmental Management",
            date: "October 2020",
            description: "Recognition for sustainable environmental practices and waste management programs.",
            image: "/images/awards/environment-2021.jpg"
        }
    ],
    2019: [
        {
            title: "Community Development Excellence",
            category: "Community Development",
            date: "December 2020",
            description: "Recognition for outstanding community development programs and initiatives.",
            image: "/images/awards/community-2022.jpg"
        },
        {
            title: "Cultural Preservation Award",
            category: "Cultural Heritage",
            date: "November 2020",
            description: "Awarded for efforts in preserving and promoting local cultural heritage.",
            image: "/images/awards/cultural-2022.jpg"
        },
        {
            title: "Environmental Protection Excellence",
            category: "Environmental Management",
            date: "October 2020",
            description: "Recognition for sustainable environmental practices and waste management programs.",
            image: "/images/awards/environment-2021.jpg"
        }
    ],
    2018: [
        {
            title: "Community Development Excellence",
            category: "Community Development",
            date: "December 2020",
            description: "Recognition for outstanding community development programs and initiatives.",
            image: "/images/awards/community-2022.jpg"
        },
        {
            title: "Cultural Preservation Award",
            category: "Cultural Heritage",
            date: "November 2020",
            description: "Awarded for efforts in preserving and promoting local cultural heritage.",
            image: "/images/awards/cultural-2022.jpg"
        },
        {
            title: "Environmental Protection Excellence",
            category: "Environmental Management",
            date: "October 2020",
            description: "Recognition for sustainable environmental practices and waste management programs.",
            image: "/images/awards/environment-2021.jpg"
        }
    ]
});

const years = [2025, 2024, 2023, 2022, 2021, 2020, 2019, 2018];

const toggleYear = (year: number) => {
    selectedYear.value = selectedYear.value === year ? 0 : year;
};
</script>

<template>
    <TopBar/>
    <MastHead/>

    <!-- Main Content with Sidebar Layout -->
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Two Column Layout -->
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Main Content Area -->
                <div class="flex-1">
                    <!-- Page Header -->
                    <div class="text-center mb-12">
                        <h1 class="text-4xl font-bold text-gray-900 mb-4 header-section animate-section"
                            :class="[
                            'transition-all duration-800 delay-300 transform',
                            headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                            Awards & Recognition
                        </h1>
                        <p class="text-xl text-gray-800 max-w-3xl mx-auto"
                            :class="[
                            'transition-all duration-800 delay-500 transform',
                            headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                            Celebrating the achievements and excellence of our municipality through various recognitions and awards received over the years.
                        </p>
                    </div>

                    <!-- Yearly Awards Section -->
                    <div class="space-y-6">
                        <div v-for="year in years" :key="year" class="bg-white rounded-lg shadow-lg overflow-hidden">
                            <!-- Year Header (Clickable) -->
                            <button 
                                @click="toggleYear(year)"
                                class="w-full px-6 py-4 bg-gradient-to-r from-blue-700 to-blue-600 text-white hover:from-blue-700 hover:to-blue-800 transition-all duration-200 flex items-center justify-between"
                            >
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-xl font-bold header-section animate-section">{{ year }} Awards & Recognition</span>
                                </div>
                                <svg 
                                    class="w-5 h-5 transition-transform duration-200"
                                    :class="{ 'rotate-180': selectedYear === year }"
                                    fill="none" 
                                    stroke="currentColor" 
                                    viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- Awards Content (Collapsible) -->
                            <div 
                                v-show="selectedYear === year"
                                class="border-t border-gray-200"
                            >
                                <div class="p-6">
                                    <div v-if="awardsData[year] && awardsData[year].length > 0" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                                        <div 
                                            v-for="(award, index) in awardsData[year]" 
                                            :key="index"
                                            class="bg-gray-50 rounded-lg p-6 hover:shadow-md transition-shadow duration-200"
                                        >
                                            <!-- Award Image -->
                                            <div class="w-full h-48 bg-gray-200 rounded-lg mb-4 flex items-center justify-center">
                                                <div class="text-center">
                                                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                                    </svg>
                                                    <span class="text-sm text-gray-500">Award Image</span>
                                                </div>
                                            </div>

                                            <!-- Award Details -->
                                            <div class="space-y-3">
                                                <div class="flex items-center justify-between">
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        {{ award.category }}
                                                    </span>
                                                    <span class="text-sm text-gray-500">{{ award.date }}</span>
                                                </div>
                                                
                                                <h3 class="text-lg font-semibold text-gray-900 leading-tight">
                                                    {{ award.title }}
                                                </h3>
                                                
                                                <p class="text-sm text-gray-600 leading-relaxed">
                                                    {{ award.description }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div v-else class="text-center py-8">
                                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <p class="text-gray-500">No awards recorded for {{ year }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="lg:w-80 flex-shrink-0">
                    <RightSideBar/>
                </div>
            </div>
        </div>
    </div>
    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>
</template>