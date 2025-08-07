<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import RightSideBar from './sections/RightSideBar.vue';
import BackToTop from './sections/BackToTop.vue';
</script>

<template>
    <TopBar/>
    <MastHead/>

    <div class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-4 gap-8">
                <div class="lg:col-span-3">
                     <!-- Real Property Tax Header -->
                    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Real Property Tax</h2>
                        <div class="flex justify-center mb-8">
                            <div class="relative w-full h-full">
                                <img 
                                    src="/images/propertyTax.jpg" 
                                    alt="Real Property Tax" 
                                    class="w-full h-full object-cover rounded-lg"
                                />
                            </div>
                        </div> 

                        <div class="mb-4">
                            <h1 class="font-bold text-xl">  Step by step guide on how to pay Real Property Tax (RPT) Online.  </h1> 

                            <h2 class="font-meduim">Step 1. </h2>
                            <h3 class="font-normal pl-4">*Input Email Address and Mobile Number. </h3>
                            <h3 class="font-normal pl-4">*Then click Submit. </h3>
                            <h3 class="font-semibold pl-6">An OTP (6 digit code) will be sent to your Email and to your Mobile Number. </h3>

                            <h2 class="font-meduim">Step 2. </h2>
                            <h3 class="font-normal pl-4">*Input the 6 digit code sent to your Email or Mobile Number. </h3>
                            <h3 class="font-normal pl-4">*Then click Verify. </h3>
                            <h3 class="font-normal pl-4">*Then click Next. </h3>

                            <h2 class="font-meduim">Step 3. </h2>
                            <h3 class="font-normal pl-4">*Fill up the Billing Information</h3>
                            <h3 class="font-normal pl-6">-Bill No.</h3>
                            <h3 class="font-normal pl-6">-Bill Date</h3>
                            <h3 class="font-normal pl-6">-TD No.</h3>
                            <h3 class="font-normal pl-6">-PIN</h3>
                            <h3 class="font-normal pl-6">-Bill Period</h3>
                            <h3 class="font-normal pl-6">-Amount Due</h3>
                            <h3 class="font-normal pl-4">*Click Pay Option then select Quarter to be paid or Full Payment</h3>
                            
                            <h2 class="font-meduim">Step 4. </h2>
                            <h3 class="font-normal pl-4">*Fill up the:</h3>
                            <h3 class="font-normal pl-6">-Paid By Name</h3>
                            <h3 class="font-normal pl-6">-Paid By Address</h3> 
                            <h3 class="font-normal pl-6">-Bill No.</h3>
                            <h3 class="font-normal pl-4">*Then click Continue</h3>

                            <h2 class="font-meduim">Step 5. </h2>
                            <h3 class="font-normal pl-4">*Check the tick box that you agree to the Terms and Conditions.</h3>
                            
                            <h2 class="font-meduim">Step 6. </h2>
                            <h3 class="font-normal pl-4">*Then select Payment Method.</h3>


                            




                        
                        </div>
                    </div>

                        <div class="flex justify-center mb-4 ">
                            <a href="#">
                            <div class="bg-blue-600 text-white rounded-lg shadow-lg p-8 w-82 h-12 flex items-center hover:bg-blue-700 justify-center">
                                <p>Real Property Tax Online Payment</p>
                            </div>
                            </a>
                        </div>

                </div> 
                <RightSideBar/>
            </div>
        </div>   
    </div>
 

    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>

</template>