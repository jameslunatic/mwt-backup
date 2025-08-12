<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import { ref, onMounted, onUnmounted } from 'vue';


const isVisible = ref(false)
const headerVisible = ref(false)
const executiveVisible = ref(false)
const departmentVisible = ref(false)
const mayorVisible = ref(false)
const head1Visible = ref(false)
const head2Visible = ref(false)
const head3Visible = ref(false)
const CMOVisible = ref(false)
const CMO1Visible = ref(false)
const CMO2Visible = ref(false)
const CMO3Visible = ref(false)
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
        if (target.classList.contains('department-section')) departmentVisible.value = true
        if (target.classList.contains('mayor-section')) mayorVisible.value = true
        if (target.classList.contains('executive-section')) executiveVisible.value = true
        if (target.classList.contains('head1-section')) head1Visible.value = true
        if (target.classList.contains('head2-section')) head2Visible.value = true
        if (target.classList.contains('head2-section')) head3Visible.value = true
        if (target.classList.contains('CMO1-section')) CMO1Visible.value = true
        if (target.classList.contains('CMO2-section')) CMO2Visible.value = true
        if (target.classList.contains('CMO3-section')) CMO3Visible.value = true
        if (target.classList.contains('CMO-section')) CMOVisible.value = true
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

            <!-- Title of Executive -->
            <div class="h-[55px] bg-gray-900 text-white flex items-center justify-center font-semibold rounded-md shadow-sm tracking-wide executive-section animate-section"
                :class="[
                'transition-all duration-800 delay-300 transform',
                executiveVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                ]">
                LEGISLATIVE
            </div>
                       <div class="py-8">
                <!-- Mayor (Top Center) -->
                <div class="flex justify-center mb-8">
                    <div class="text-center">
                        <div class="w-60 h-60 bg-gray-200  mx-auto mb-4 flex items-center justify-center shadow-lg mayor-section animate-section" 
                           :class="[
                            'transition-all duration-800 transform',
                            executiveVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]" >
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-60 h-60 object-cover"
                        />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2 mayor-section animate-section"
                            :class="[
                            'transition-all duration-800 delay-150 transform',
                            executiveVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">Mayor's Name</h3>
                        <p class="text-gray-600 font-medium mayor-section animate-section" 
                            :class="[
                            'transition-all duration-800 delay-250 transform',
                            executiveVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">Municipality Mayor</p>
                    </div>
                </div>

                          <!-- Title of Department Heads -->
            <div class="h-[55px] bg-gray-900 text-white flex items-center justify-center font-semibold rounded-md shadow-sm tracking-wide department-section animate-section" 
                :class="[
                'transition-all duration-800 delay-400 transform',
                departmentVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                ]">
                DEPARTMENT HEADS
            </div>

                <!-- Department Heads (3x3 Grid) -->
                <div class="grid grid-cols-3 gap-6 max-w-4xl mx-auto">
                    <!-- Department Head 1 -->
                    <div class="text-center head1-section animate-section"
                        :class="[
                        'transition-all duration-800 delay-400 transform',
                        head1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                            'transition-all duration-800 delay-500 transform',
                            head1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">Department Head Name 1</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        head1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head</p>
                    </div>

                    <!-- Department Head 2 -->
                    <div class="text-center head1-section animate-section" 
                        :class="[
                        'transition-all duration-800 delay-400 transform',
                        head1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        head1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head Name 2</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        head1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head</p>
                    </div>

                    <!-- Department Head 3 -->
                    <div class="text-center head1-section animate-section"
                        :class="[
                        'transition-all duration-800 delay-400 transform',
                        head1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        head1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head Name 3</h4>
                        <p class="text-xs text-gray-600"
                        :class="[
                        'transition-all duration-800 delay-600 transform',
                        head1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head</p>
                    </div>

                    <!-- CDepartment Head 4 -->
                    <div class="text-center head2-section animate-section"
                        :class="[
                        'transition-all duration-800 delay-400 transform',
                        head2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        head2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head Name 4</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        head2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head</p>
                    </div>

                    <!-- Department Head 5 -->
                    <div class="text-center head2-section animate-section">
                        <div class=" mx-auto mb-3 flex items-center justify-center "
                            :class="[
                            'transition-all duration-800 delay-400 transform',
                            head2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        head2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head 5</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600  transform',
                        head2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head</p>
                    </div>

                    <!-- Department Head 6 -->
                    <div class="text-center head2-section animate-section">
                        <div class=" mx-auto mb-3 flex items-center justify-center"
                            :class="[
                            'transition-all duration-800 delay-400 transform',
                            head2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        head2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head 6</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        head2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head</p>
                    </div>

                    <!-- Department Head 7 -->
                    <div class="text-center head3-section animate-section"
                        :class="[
                        'transition-all duration-800 delay-400 transform',
                        head3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        head3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head 7</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        head3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head</p>
                    </div>

                    <!-- Department Head 8 -->
                    <div class="text-center head3-section animate-section">
                        <div class=" mx-auto mb-3 flex items-center justify-center"
                            :class="[
                            'transition-all duration-800 delay-400 transform',
                            head3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                            ]">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        head3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head 8</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        head3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head</p>
                    </div>

                    <!-- Department Head 9 -->
                    <div class="text-center head3-section animate-section"
                        :class="[
                        'transition-all duration-800 delay-400  transform',
                        head3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        head3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head 9</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        head3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">Department Head</p>
                    </div>
                </div>
            </div>

                        <!-- Title of CMO Division/Unit Heads -->
                        <div class="h-[55px] bg-gray-900 text-white flex items-center justify-center font-semibold rounded-md shadow-sm tracking-wide CMO-section animate-section"
                            :class="[
                        'transition-all duration-800 delay-400 transform',
                        CMOVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                            CMO DIVISION/UNIT HEADS
                        </div> 
                        
                <!-- CMO Division/Unit Heads -->
                <div class="grid grid-cols-3 gap-6 max-w-4xl mx-auto">
                    <!-- CMO Division/Unit Head 1 --> 
                    <div class="text-center CMO1-section animate-section" >
                        <div class=" mx-auto mb-3 flex items-center justify-center":class="[
                        'transition-all duration-800 delay-400  transform',
                        CMO1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1 "
                            :class="[
                        'transition-all duration-800 delay-500  transform',
                        CMO1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head Name 1</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600  transform',
                        CMOVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit 2 -->
                    <div class="text-center CMO1-section animate-section" >
                        <div class=" mx-auto mb-3 flex items-center justify-center"
                            :class="[
                        'transition-all duration-800 delay-400  transform',
                        CMO1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        CMO1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Name 2</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        CMO1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 3 -->
                <div class="text-center CMO1Visible-section animate-section">
                        <div class=" mx-auto mb-3 flex items-center justify-center"
                            :class="[
                        'transition-all duration-800 delay-400 transform',
                        CMO1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        CMO1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Name 3</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        CMO1Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 4 -->
                    <div class="text-center CMO2-section animate-section">
                        <div class=" mx-auto mb-3 flex items-center justify-center"
                            :class="[
                        'transition-all duration-800 delay-400 transform',
                        CMO2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        CMO2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head Name 4</h4>
                        <p class="text-xs text-gray-600"
                        :class="[
                        'transition-all duration-800 delay-600 transform',
                        CMO2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 5 -->
                    <div class="text-center CMO2-section animate-section">
                        <div class=" mx-auto mb-3 flex items-center justify-center"
                            :class="[
                        'transition-all duration-800 delay-400 transform',
                        CMO2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        CMO2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head 5</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        CMO2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 6 -->
                    <div class="text-center CMO2-section animate-section">
                        <div class=" mx-auto mb-3 flex items-center justify-center"
                            :class="[
                        'transition-all duration-800 delay-400 transform',
                        CMO2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        CMO2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head 6</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        CMO2Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 7 -->
                    <div class="text-center CMO3-section animate-section">
                        <div class=" mx-auto mb-3 flex items-center justify-center"
                            :class="[
                        'transition-all duration-800 delay-400 transform',
                        CMO3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        CMO3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head 7</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        CMO3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 8 -->
                    <div class="text-center CMO3-section animate-section">
                        <div class=" mx-auto mb-3 flex items-center justify-center"
                            :class="[
                        'transition-all duration-800 delay-400 transform',
                        CMO3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        CMO3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head 8</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        CMO3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 9 -->
                    <div class="text-center CMO3-section animate-section">
                        <div class=" mx-auto mb-3 flex items-center justify-center"
                            :class="[
                        'transition-all duration-800 delay-400 transform',
                        CMO3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1"
                            :class="[
                        'transition-all duration-800 delay-500 transform',
                        CMO3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head 9</h4>
                        <p class="text-xs text-gray-600"
                            :class="[
                        'transition-all duration-800 delay-600 transform',
                        CMO3Visible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'
                        ]">CMO Division/Unit Head</p>
                    </div>
                    <div></div>
                </div>
            
    
    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>

</template>