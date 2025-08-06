<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import BackToTop from './sections/BackToTop.vue';
</script>

<template>
    <TopBar/>
    <MastHead/>

            <!-- Title of Executive -->
            <div class="h-[55px] bg-gray-900 text-white flex items-center justify-center font-semibold rounded-md shadow-sm tracking-wide">
                LEGISLATVIVE
            </div>
                       <div class="py-8">
                <!-- Mayor (Top Center) -->
                <div class="flex justify-center mb-8">
                    <div class="text-center">
                        <div class="w-60 h-60 bg-gray-200  mx-auto mb-4 flex items-center justify-center shadow-lg">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-60 h-60 object-cover"
                        />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Mayor's Name</h3>
                        <p class="text-gray-600 font-medium">Municipality Mayor</p>
                    </div>
                </div>

                          <!-- Title of Department Heads -->
            <div class="h-[55px] bg-gray-900 text-white flex items-center justify-center font-semibold rounded-md shadow-sm tracking-wide">
                DEPARTMENT HEADS
            </div>

                <!-- Department Heads (3x3 Grid) -->
                <div class="grid grid-cols-3 gap-6 max-w-4xl mx-auto">
                    <!-- Department Head 1 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Department Head Name 1</h4>
                        <p class="text-xs text-gray-600">Department Headr</p>
                    </div>

                    <!-- Department Head 2 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Department Head Name 2</h4>
                        <p class="text-xs text-gray-600">Department Head</p>
                    </div>

                    <!-- Department Head 3 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Department Head Name 3</h4>
                        <p class="text-xs text-gray-600">Department Head</p>
                    </div>

                    <!-- CDepartment Head 4 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Department Head Name 4</h4>
                        <p class="text-xs text-gray-600">Department Head</p>
                    </div>

                    <!-- Department Head 5 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Department Head 5</h4>
                        <p class="text-xs text-gray-600">Department Head</p>
                    </div>

                    <!-- Department Head 6 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Department Head 6</h4>
                        <p class="text-xs text-gray-600">Department Head</p>
                    </div>

                    <!-- Department Head 7 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Department Head 7</h4>
                        <p class="text-xs text-gray-600">Department Head</p>
                    </div>

                    <!-- Department Head 8 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Department Head 8</h4>
                        <p class="text-xs text-gray-600">Department Head</p>
                    </div>

                    <!-- Department Head 9 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Department Head 9</h4>
                        <p class="text-xs text-gray-600">Department Head</p>
                    </div>
                </div>
            </div>

                        <!-- Title of CMO Division/Unit Heads -->
                        <div class="h-[55px] bg-gray-900 text-white flex items-center justify-center font-semibold rounded-md shadow-sm tracking-wide">
                            CMO DIVISION/UNIT HEADS
                        </div> 
                        
                <!-- CMO Division/Unit Heads (3x3 Grid) -->
                <div class="grid grid-cols-3 gap-6 max-w-4xl mx-auto">
                    <!-- CMO Division/Unit Head 1 --> 
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">CMO Division/Unit Head Name 1</h4>
                        <p class="text-xs text-gray-600">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit 2 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">CMO Division/Unit Name 2</h4>
                        <p class="text-xs text-gray-600">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 3 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">CMO Division/Unit Name 3</h4>
                        <p class="text-xs text-gray-600">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 4 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">CMO Division/Unit Head Name 4</h4>
                        <p class="text-xs text-gray-600">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 5 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">CMO Division/Unit Head 5</h4>
                        <p class="text-xs text-gray-600">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 6 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">CMO Division/Unit Head 6</h4>
                        <p class="text-xs text-gray-600">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 7 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">CMO Division/Unit Head 7</h4>
                        <p class="text-xs text-gray-600">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 8 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">CMO Division/Unit Head 8</h4>
                        <p class="text-xs text-gray-600">CMO Division/Unit Head</p>
                    </div>

                    <!-- CMO Division/Unit Head 9 -->
                    <div class="text-center">
                        <div class=" mx-auto mb-3 flex items-center justify-center">
                            <img 
                            src="/images/mayor.jpg"
                            alt="Agency Logo"
                            class="w-50 h-50 object-cover"
                        />
                        </div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">CMO Division/Unit Head 9</h4>
                        <p class="text-xs text-gray-600">CMO Division/Unit Head</p>
                    </div>
                    <div></div>
                </div>
            
    
    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>
</template>