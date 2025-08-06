<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import { ref } from 'vue'

const form = ref({
    firstName: '',
    lastName: '',
    email: '',
    phone: '',
    subject: '',
    message: ''
})

const isSubmitting = ref(false)

const submitForm = async () => {
    isSubmitting.value = true
    
    try {
        // Here you would typically send the form data to your backend
        // For now, we'll just simulate a submission
        await new Promise(resolve => setTimeout(resolve, 1000))
        
        // Reset form
        form.value = {
            firstName: '',
            lastName: '',
            email: '',
            phone: '',
            subject: '',
            message: ''
        }
        
        alert('Thank you for your message! We will get back to you soon.')
    } catch (error) {
        alert('There was an error sending your message. Please try again.')
    } finally {
        isSubmitting.value = false
    }
}
</script>

<template>
    <TopBar/>
    <MastHead/>
    <div class="Contact">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
            <div class="container mx-auto px-4">
                <div class="text-center">
                    <h1 class="text-4xl font-bold mb-4">Contact Us</h1>
                    <p class="text-xl text-blue-100">Get in touch with the Municipality of Camarines Sur</p>
                </div>
            </div>
        </div>

        <!-- Contact Content -->
        <div class="py-16 bg-gray-50 ">
            <div class="container mx-auto px-4">
                <div class="flex justify-center items-center min-h-[500px]">
                    <div class="bg-white rounded-lg shadow-lg p-8 w-full max-w-xl">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Send us a Message</h2>
                        <form @submit.prevent="submitForm" class="space-y-6">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label for="firstName" class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                    <input 
                                        type="text" 
                                        id="firstName" 
                                        v-model="form.firstName"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        required
                                    />
                                </div>
                                <div>
                                    <label for="lastName" class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                    <input 
                                        type="text" 
                                        id="lastName" 
                                        v-model="form.lastName"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        required
                                    />
                                </div>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    v-model="form.email"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required
                                />
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    v-model="form.phone"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                />
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                                <select 
                                    id="subject" 
                                    v-model="form.subject"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required
                                >
                                    <option value="">Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="business">Business Permit</option>
                                    <option value="building">Building Permit</option>
                                    <option value="tax">Tax Related</option>
                                    <option value="health">Health Services</option>
                                    <option value="social">Social Services</option>
                                    <option value="complaint">Complaint</option>
                                    <option value="suggestion">Suggestion</option>
                                </select>
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                                <textarea 
                                    id="message" 
                                    v-model="form.message"
                                    rows="5"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Please describe your inquiry or concern..."
                                    required
                                ></textarea>
                            </div>

                            <button 
                                type="submit" 
                                class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-blue-700 transition-colors"
                                :disabled="isSubmitting"
                            >
                                <span v-if="isSubmitting">Sending...</span>
                                <span v-else>Send Message</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>
</template>