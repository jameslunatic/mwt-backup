<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import TopBar from './sections/TopBar.vue'
import MastHead from './sections/MastHead.vue'
import AgencyFooter from './sections/AgencyFooter.vue'
import StandardFooter from './sections/StandardFooter.vue'
import RightSideBar from './sections/RightSideBar.vue'
import TheMunicipalityNavBar from './sections/TheMunicipalityNavBar.vue'

// Animation state management
const isVisible = ref(false)
const headerVisible = ref(false)
const earlyVisible = ref(false)
const spanishVisible = ref(false)
const americanVisible = ref(false)
const postIndepVisible = ref(false)
const modernVisible = ref(false)
const culturalVisible = ref(false)
const timelineVisible = ref(false)
const conclusionVisible = ref(false)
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
        if (target.classList.contains('early-section')) earlyVisible.value = true
        if (target.classList.contains('spanish-section')) spanishVisible.value = true
        if (target.classList.contains('american-section')) americanVisible.value = true
        if (target.classList.contains('post-indep-section')) postIndepVisible.value = true
        if (target.classList.contains('modern-section')) modernVisible.value = true
        if (target.classList.contains('cultural-section')) culturalVisible.value = true
        if (target.classList.contains('timeline-section')) timelineVisible.value = true
        if (target.classList.contains('conclusion-section')) conclusionVisible.value = true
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
</script>

<template>
    <TopBar/>
    <MastHead/>

    <TheMunicipalityNavBar/>

    <!-- History Content Area -->
    <div class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-4 gap-8">
                <!-- Main Content Area -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <!-- Page Header -->
                        <div class="header-section animate-section text-center mb-12">
                            <h1 :class="[
                                'text-4xl font-bold text-gray-900 mb-4 transition-all duration-800 transform',
                                headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">History of Our Municipality</h1>
                            
                            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-yellow-500 mx-auto mb-6" 
                                :class="[
                                'text-4xl font-bold text-gray-900 mb-4 transition-all duration-800 transform',
                                headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]"></div>
                            <p :class="[
                                'text-xl text-gray-600 leading-relaxed max-w-3xl mx-auto transition-all duration-800 delay-200 transform',
                                headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                                Discover the rich heritage and remarkable journey of our municipality from its humble beginnings
                                to the thriving community it is today.
                            </p>
                        </div>

                        <!-- Hero Image -->
                        <div :class="[
                            'mb-12 transition-all duration-800 delay-400 transform',
                            headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                            <div class="relative rounded-lg overflow-hidden shadow-xl">
                                <img 
                                    src="/images/History-image1.webp" 
                                    alt="Historical view of the municipality" 
                                    class="w-full h-96 object-cover"
                                />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 text-white">
                                    <h3 class="text-2xl font-bold mb-2">A Legacy of Progress</h3>
                                    <p class="text-lg opacity-90">From agricultural roots to modern development</p>
                                </div>
                            </div>
                        </div>

                        <div class="prose max-w-none">
                            <!-- Early Beginnings Section -->
                            <div class="early-section animate-section mb-16">
                                <h2 :class="[
                                    'text-3xl font-bold text-gray-900 mb-8 flex items-center transition-all duration-800 transform',
                                    earlyVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <span class="inline-block w-1 h-8 bg-blue-600 mr-4"></span>
                                    Early Beginnings (1800s - 1900s)
                                </h2>
                                
                                <div :class="[
                                    'grid md:grid-cols-2 gap-8 mb-8 transition-all duration-800 delay-200 transform',
                                    earlyVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <div>
                                        <img 
                                            src="/images/History-image2.jpg" 
                                            alt="Early settlement" 
                                            class="w-full h-64 object-cover rounded-lg shadow-md mb-4"
                                        />
                                        <p class="text-sm text-gray-500 text-center italic">Early settlement in the 1800s</p>
                                    </div>
                                    <div class="flex flex-col justify-center">
                                        <p class="text-gray-700 leading-relaxed mb-6">
                                            Our municipality traces its origins back to the early 1800s when Spanish colonizers 
                                            first established settlements in this fertile region of Camarines Sur. The area was 
                                            initially inhabited by indigenous communities who lived harmoniously with the land, 
                                            practicing sustainable agriculture and fishing.
                                        </p>
                                        <p class="text-gray-700 leading-relaxed">
                                            The name of our municipality is derived from the local term meaning "place of abundance," 
                                            reflecting the rich natural resources and fertile soil that attracted early settlers. 
                                            Spanish missionaries arrived in the mid-1800s, establishing the first church and 
                                            introducing Christianity to the local population.
                                        </p>
                                    </div>
                                </div>

                                <div :class="[
                                    'bg-blue-50 border-l-4 border-blue-500 p-6 rounded-r-lg transition-all duration-800 delay-400 transform',
                                    earlyVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <h4 class="text-lg font-semibold text-blue-900 mb-3">Historical Milestone</h4>
                                    <p class="text-blue-800">
                                        <strong>1847:</strong> The first permanent settlement was established by Spanish colonizers, 
                                        marking the beginning of organized community life in the area.
                                    </p>
                                </div>
                            </div>

                            <!-- Spanish Colonial Period -->
                            <div class="spanish-section animate-section mb-16">
                                <h2 :class="[
                                    'text-3xl font-bold text-gray-900 mb-8 flex items-center transition-all duration-800 transform',
                                    spanishVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <span class="inline-block w-1 h-8 bg-amber-600 mr-4"></span>
                                    Spanish Colonial Period (1847 - 1898)
                                </h2>
                                
                                <div :class="[
                                    'grid md:grid-cols-3 gap-6 mb-8 transition-all duration-800 delay-200 transform',
                                    spanishVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <div class="md:col-span-2">
                                        <p class="text-gray-700 leading-relaxed mb-6">
                                            During the Spanish colonial period, our municipality experienced significant transformation. 
                                            The colonial government established a formal administrative structure, with appointed 
                                            local officials overseeing governance and tax collection. The introduction of the 
                                            encomienda system brought both opportunities and challenges to the local population.
                                        </p>
                                        <p class="text-gray-700 leading-relaxed mb-6">
                                            Agriculture flourished during this period, with the introduction of new crops such as 
                                            tobacco, sugarcane, and various vegetables. The Spanish also established trade routes 
                                            that connected our municipality to larger commercial centers, facilitating economic growth 
                                            and cultural exchange.
                                        </p>
                                        <p class="text-gray-700 leading-relaxed">
                                            The construction of the first stone church in 1863 became a central landmark and 
                                            gathering place for the community. This church, parts of which still stand today, 
                                            represents the enduring faith and resilience of our people.
                                        </p>
                                    </div>
                                    <div>
                                        <img 
                                            src="/images/History-Image3.jpg" 
                                            alt="Spanish colonial church" 
                                            class="w-full h-80 object-cover rounded-lg shadow-md mb-4"
                                        />
                                        <p class="text-sm text-gray-500 text-center italic">The historic church built in 1863</p>
                                    </div>
                                </div>

                                <div :class="[
                                    'grid md:grid-cols-2 gap-6 transition-all duration-800 delay-400 transform',
                                    spanishVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <div class="bg-amber-50 p-6 rounded-lg">
                                        <h4 class="text-lg font-semibold text-amber-900 mb-3">Key Developments</h4>
                                        <ul class="text-amber-800 space-y-2">
                                            <li class="flex items-start">
                                                <span class="inline-block w-2 h-2 bg-amber-600 rounded-full mt-2 mr-3"></span>
                                                Establishment of formal local government (1850)
                                            </li>
                                            <li class="flex items-start">
                                                <span class="inline-block w-2 h-2 bg-amber-600 rounded-full mt-2 mr-3"></span>
                                                Construction of the first stone church (1863)
                                            </li>
                                            <li class="flex items-start">
                                                <span class="inline-block w-2 h-2 bg-amber-600 rounded-full mt-2 mr-3"></span>
                                                Introduction of public education (1875)
                                            </li>
                                            <li class="flex items-start">
                                                <span class="inline-block w-2 h-2 bg-amber-600 rounded-full mt-2 mr-3"></span>
                                                Development of trade routes (1880s)
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="bg-gray-50 p-6 rounded-lg">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Cultural Impact</h4>
                                        <p class="text-gray-700 text-sm leading-relaxed">
                                            The Spanish colonial period left an indelible mark on our municipality's culture. 
                                            Many of our traditional festivals, architectural styles, and religious practices 
                                            trace their origins to this era. The fusion of indigenous and Spanish cultures 
                                            created a unique local identity that continues to define our community today.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- American Period -->
                            <div class="american-section animate-section mb-16">
                                <h2 :class="[
                                    'text-3xl font-bold text-gray-900 mb-8 flex items-center transition-all duration-800 transform',
                                    americanVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <span class="inline-block w-1 h-8 bg-red-600 mr-4"></span>
                                    American Period (1898 - 1946)
                                </h2>
                                
                                <div :class="[
                                    'grid md:grid-cols-2 gap-8 mb-8 transition-all duration-800 delay-200 transform',
                                    americanVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <div class="flex flex-col justify-center">
                                        <p class="text-gray-700 leading-relaxed mb-6">
                                            The arrival of American colonial administration brought significant changes to our 
                                            municipality. The Americans introduced a new educational system, establishing the 
                                            first public schools and promoting English as the medium of instruction. This period 
                                            saw rapid modernization and infrastructure development.
                                        </p>
                                        <p class="text-gray-700 leading-relaxed mb-6">
                                            Democratic governance was introduced, with the first elected municipal mayor taking 
                                            office in 1902. The American period also brought improvements in healthcare, with 
                                            the establishment of the first municipal health center in 1915.
                                        </p>
                                        <p class="text-gray-700 leading-relaxed">
                                            World War II brought tremendous challenges to our community. Despite the hardships 
                                            of Japanese occupation from 1942-1945, the resilient spirit of our people shone 
                                            through as they supported the resistance movement and helped liberate the Philippines.
                                        </p>
                                    </div>
                                    <div>
                                        <img 
                                            src="/images/History-image4.jpg" 
                                            alt="American period school" 
                                            class="w-full h-64 object-cover rounded-lg shadow-md mb-4"
                                        />
                                        <p class="text-sm text-gray-500 text-center italic">First public school established in 1903</p>
                                    </div>
                                </div>

                                <div :class="[
                                    'bg-red-50 border border-red-200 rounded-lg p-6 transition-all duration-800 delay-400 transform',
                                    americanVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <h4 class="text-lg font-semibold text-red-900 mb-4">World War II Memorial</h4>
                                    <p class="text-red-800 mb-4">
                                        We honor the brave men and women of our municipality who fought for freedom during 
                                        World War II. Their sacrifice and courage continue to inspire our community today.
                                    </p>
                                    <div class="text-sm text-red-700">
                                        <strong>Liberation Day:</strong> March 15, 1945 - The day our municipality was 
                                        liberated from Japanese occupation by combined Filipino and American forces.
                                    </div>
                                </div>
                            </div>

                            <!-- Post-Independence Era -->
                            <div class="post-indep-section animate-section mb-16">
                                <h2 :class="[
                                    'text-3xl font-bold text-gray-900 mb-8 flex items-center transition-all duration-800 transform',
                                    postIndepVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <span class="inline-block w-1 h-8 bg-green-600 mr-4"></span>
                                    Post-Independence Era (1946 - 1980s)
                                </h2>
                                
                                <p :class="[
                                    'text-gray-700 leading-relaxed mb-8 transition-all duration-800 delay-200 transform',
                                    postIndepVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    Following Philippine independence in 1946, our municipality embarked on a journey of 
                                    reconstruction and development. The post-war years were marked by community solidarity 
                                    and determination to rebuild what was lost during the war. Infrastructure projects, 
                                    including roads, bridges, and public buildings, were prioritized to support economic recovery.
                                </p>

                                <div :class="[
                                    'grid md:grid-cols-3 gap-6 mb-8 transition-all duration-800 delay-400 transform',
                                    postIndepVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <div class="bg-green-50 p-6 rounded-lg text-center">
                                        <div class="text-3xl font-bold text-green-600 mb-2">1952</div>
                                        <h4 class="font-semibold text-green-900 mb-2">Municipal Hall</h4>
                                        <p class="text-green-800 text-sm">Construction of the current municipal hall building</p>
                                    </div>
                                    <div class="bg-green-50 p-6 rounded-lg text-center">
                                        <div class="text-3xl font-bold text-green-600 mb-2">1965</div>
                                        <h4 class="font-semibold text-green-900 mb-2">Rural Electrification</h4>
                                        <p class="text-green-800 text-sm">First electric power lines installed in the poblacion</p>
                                    </div>
                                    <div class="bg-green-50 p-6 rounded-lg text-center">
                                        <div class="text-3xl font-bold text-green-600 mb-2">1978</div>
                                        <h4 class="font-semibold text-green-900 mb-2">Water System</h4>
                                        <p class="text-green-800 text-sm">Municipal water system established</p>
                                    </div>
                                </div>

                                <p :class="[
                                    'text-gray-700 leading-relaxed transition-all duration-800 delay-600 transform',
                                    postIndepVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    The 1960s and 1970s saw significant agricultural development with the introduction of 
                                    modern farming techniques and the Green Revolution. Rice production increased dramatically, 
                                    making our municipality one of the leading rice producers in the province. The establishment 
                                    of cooperatives and farmers' associations helped improve the livelihood of agricultural workers.
                                </p>
                            </div>

                            <!-- Modern Development -->
                            <div class="modern-section animate-section mb-16">
                                <h2 :class="[
                                    'text-3xl font-bold text-gray-900 mb-8 flex items-center transition-all duration-800 transform',
                                    modernVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <span class="inline-block w-1 h-8 bg-purple-600 mr-4"></span>
                                    Modern Development (1990s - Present)
                                </h2>
                                
                                <div :class="[
                                    'grid md:grid-cols-2 gap-8 mb-8 transition-all duration-800 delay-200 transform',
                                    modernVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <div>
                                        <img 
                                            src="/images/Munispyo2.jpg" 
                                            alt="Modern municipal hall" 
                                            class="w-full h-64 object-cover rounded-lg shadow-md mb-4"
                                        />
                                        <p class="text-sm text-gray-500 text-center italic">Modern municipal complex</p>
                                    </div>
                                    <div class="flex flex-col justify-center">
                                        <p class="text-gray-700 leading-relaxed mb-6">
                                            The last three decades have witnessed unprecedented growth and modernization in our 
                                            municipality. The implementation of the Local Government Code in 1991 granted greater 
                                            autonomy to local governments, enabling more responsive and efficient public service delivery.
                                        </p>
                                        <p class="text-gray-700 leading-relaxed">
                                            Today, our municipality stands as a model of sustainable development, balancing 
                                            economic progress with environmental conservation. We continue to honor our rich 
                                            history while embracing innovation and technology to serve our constituents better.
                                        </p>
                                    </div>
                                </div>

                                <div :class="[
                                    'grid md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8 transition-all duration-800 delay-400 transform',
                                    modernVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                                        <div class="text-2xl font-bold text-purple-600 mb-1">1995</div>
                                        <p class="text-purple-800 text-sm font-medium">Digital Infrastructure</p>
                                    </div>
                                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                                        <div class="text-2xl font-bold text-purple-600 mb-1">2005</div>
                                        <p class="text-purple-800 text-sm font-medium">Healthcare Expansion</p>
                                    </div>
                                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                                        <div class="text-2xl font-bold text-purple-600 mb-1">2015</div>
                                        <p class="text-purple-800 text-sm font-medium">Tourism Development</p>
                                    </div>
                                    <div class="bg-purple-50 p-4 rounded-lg text-center">
                                        <div class="text-2xl font-bold text-purple-600 mb-1">2020</div>
                                        <p class="text-purple-800 text-sm font-medium">Digital Governance</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Cultural Heritage -->
                            <div class="cultural-section animate-section mb-16">
                                <h2 :class="[
                                    'text-3xl font-bold text-gray-900 mb-8 flex items-center transition-all duration-800 transform',
                                    culturalVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <span class="inline-block w-1 h-8 bg-orange-600 mr-4"></span>
                                    Cultural Heritage & Traditions
                                </h2>
                                
                                <div :class="[
                                    'grid md:grid-cols-3 gap-6 mb-8 transition-all duration-800 delay-200 transform',
                                    culturalVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-md">
                                        <img 
                                            src="/images/Cultural-image1.webp" 
                                            alt="Traditional festival" 
                                            class="w-full h-48 object-cover"
                                        />
                                        <div class="p-4">
                                            <h4 class="font-semibold text-gray-900 mb-2">Annual Town Fiesta</h4>
                                            <p class="text-gray-600 text-sm">Celebrating our patron saint with colorful parades, traditional dances, and community festivities.</p>
                                        </div>
                                    </div>
                                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-md">
                                        <img 
                                            src="/images/Cultural-image2.jpg" 
                                            alt="Traditional crafts" 
                                            class="w-full h-48 object-cover"
                                        />
                                        <div class="p-4">
                                            <h4 class="font-semibold text-gray-900 mb-2">Traditional Crafts</h4>
                                            <p class="text-gray-600 text-sm">Preserving ancestral skills in weaving, pottery, and woodcarving passed down through generations.</p>
                                        </div>
                                    </div>
                                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-md">
                                        <img 
                                            src="/images/Cultural-image3.jpg" 
                                            alt="Local cuisine" 
                                            class="w-full h-48 object-cover"
                                        />
                                        <div class="p-4">
                                            <h4 class="font-semibold text-gray-900 mb-2">Culinary Heritage</h4>
                                            <p class="text-gray-600 text-sm">Unique local dishes that reflect our multicultural history and abundant natural resources.</p>
                                        </div>
                                    </div>
                                </div>

                                <div :class="[
                                    'bg-orange-50 border-l-4 border-orange-500 p-6 rounded-r-lg transition-all duration-800 delay-400 transform',
                                    culturalVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <h4 class="text-lg font-semibold text-orange-900 mb-3">Living Heritage</h4>
                                    <p class="text-orange-800 leading-relaxed">
                                        Our municipality takes pride in preserving and promoting our cultural heritage. 
                                        Through community programs, cultural education, and heritage conservation efforts, 
                                        we ensure that future generations will continue to appreciate and celebrate our 
                                        rich traditions and customs.
                                    </p>
                                </div>
                            </div>

                            <!-- Timeline Summary -->
                            <div class="timeline-section animate-section mb-16">
                                <h2 :class="[
                                    'text-3xl font-bold text-gray-900 mb-8 text-center transition-all duration-800 transform',
                                    timelineVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">Historical Timeline</h2>
                                
                                <div :class="[
                                    'relative transition-all duration-800 delay-200 transform',
                                    timelineVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                    <!-- Timeline line -->
                                    <div class="absolute left-1/2 transform -translate-x-px h-full w-0.5 bg-gray-300"></div>
                                    
                                    <!-- Timeline items -->
                                    <div class="space-y-12">
                                        <div class="relative flex items-center">
                                            <div class="flex-1 text-right pr-8">
                                                <div class="bg-blue-100 p-4 rounded-lg">
                                                    <h4 class="font-bold text-blue-900">1847</h4>
                                                    <p class="text-blue-800 text-sm">Spanish Settlement Established</p>
                                                </div>
                                            </div>
                                            <div class="absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-blue-600 rounded-full border-4 border-white shadow"></div>
                                            <div class="flex-1 pl-8"></div>
                                        </div>
                                        
                                        <div class="relative flex items-center">
                                            <div class="flex-1 pr-8"></div>
                                            <div class="absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-amber-600 rounded-full border-4 border-white shadow"></div>
                                            <div class="flex-1 pl-8">
                                                <div class="bg-amber-100 p-4 rounded-lg">
                                                    <h4 class="font-bold text-amber-900">1863</h4>
                                                    <p class="text-amber-800 text-sm">First Stone Church Built</p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="relative flex items-center">
                                            <div class="flex-1 text-right pr-8">
                                                <div class="bg-red-100 p-4 rounded-lg">
                                                    <h4 class="font-bold text-red-900">1902</h4>
                                                    <p class="text-red-800 text-sm">First Elected Mayor</p>
                                                </div>
                                            </div>
                                            <div class="absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-red-600 rounded-full border-4 border-white shadow"></div>
                                            <div class="flex-1 pl-8"></div>
                                        </div>
                                        
                                        <div class="relative flex items-center">
                                            <div class="flex-1 pr-8"></div>
                                            <div class="absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-green-600 rounded-full border-4 border-white shadow"></div>
                                            <div class="flex-1 pl-8">
                                                <div class="bg-green-100 p-4 rounded-lg">
                                                    <h4 class="font-bold text-green-900">1946</h4>
                                                    <p class="text-green-800 text-sm">Philippine Independence</p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="relative flex items-center">
                                            <div class="flex-1 text-right pr-8">
                                                <div class="bg-purple-100 p-4 rounded-lg">
                                                    <h4 class="font-bold text-purple-900">1991</h4>
                                                    <p class="text-purple-800 text-sm">Local Government Code</p>
                                                </div>
                                            </div>
                                            <div class="absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-purple-600 rounded-full border-4 border-white shadow"></div>
                                            <div class="flex-1 pl-8"></div>
                                        </div>
                                        
                                        <div class="relative flex items-center">
                                            <div class="flex-1 pr-8"></div>
                                            <div class="absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-indigo-600 rounded-full border-4 border-white shadow"></div>
                                            <div class="flex-1 pl-8">
                                                <div class="bg-indigo-100 p-4 rounded-lg">
                                                    <h4 class="font-bold text-indigo-900">2025</h4>
                                                    <p class="text-indigo-800 text-sm">Digital Transformation Era</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </div>

                            <!-- Conclusion -->
                            <div class="conclusion-section animate-section">
                                <div :class="[
                                    'text-center bg-gradient-to-r from-blue-50 to-purple-50 p-8 rounded-lg transition-all duration-800 transform',
                                    conclusionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                                ]">
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Continuing Journey</h2>
                                <p class="text-xl text-gray-700 leading-relaxed max-w-4xl mx-auto mb-6">
                                    From a small Spanish settlement to a thriving modern municipality, our journey has been 
                                    marked by resilience, progress, and an unwavering commitment to serving our people. 
                                    As we look toward the future, we remain dedicated to preserving our heritage while 
                                    embracing innovation and sustainable development.
                                </p>
                                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                                    Our history is not just a record of the past—it is the foundation upon which we build 
                                    our future. Together, we continue to write new chapters in the remarkable story of our municipality.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Sidebar -->
                <div class="lg:col-span-1">
                    <div :class="[
                        'sticky top-8 transition-all duration-800 delay-700 transform',
                        isVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                    ]">
                        <RightSideBar />
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <AgencyFooter/>
    <StandardFooter/>

      <!-- Back to Top Button -->
  <transition name="fade">
    <button
      v-if="showBackToTop"
      @click="scrollToTop"
      class="fixed bottom-8 right-8 z-50 p-3 bg-blue-600 text-white rounded-full shadow-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-transform transform hover:scale-110"
      aria-label="Go to top"
    >
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
      </svg>
    </button>
  </transition>
</template>

<style>
/* Back to Top button transitions */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

</style>
