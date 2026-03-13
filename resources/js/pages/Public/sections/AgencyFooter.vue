<template>
    <div class="AgencyFooter">
        <!-- 5. Agency Footer - Directory of Agencies -->
        <div class="bg-gray-900 py-12 text-white">
            <div class="container mx-auto px-4">
                <div class="mb-8 text-center">
                    <h2 class="mb-4 text-3xl font-bold">Directory of Agencies</h2>
                    <p class="text-lg text-gray-400">Government agencies and departments serving the Municipality of Camarines Sur</p>
                </div>

                <div class="grid gap-8 md:grid-cols-3 lg:grid-cols-4">
                    <!-- National Government Agencies -->
                    <div>
                        <h4 class="mb-4 text-lg font-semibold text-blue-400">National Government</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="https://dilg.gov.ph" class="hover:text-white">Department of Interior and Local Government (DILG)</a></li>
                            <li>
                                <a href="https://www.dswd.gov.ph" class="hover:text-white">Department of Social Welfare and Development (DSWD)</a>
                            </li>
                            <li><a href="https://doh.gov.ph" class="hover:text-white">Department of Health (DOH)</a></li>
                            <li><a href="https://www.deped.gov.ph" class="hover:text-white">Department of Education (DepEd)</a></li>
                            <li><a href="https://www.da.gov.ph" class="hover:text-white">Department of Agriculture (DA)</a></li>
                            <li>
                                <a href="https://www.dpwh.gov.ph/dpwh/" class="hover:text-white">Department of Public Works and Highways (DPWH)</a>
                            </li>
                            <li><a href="https://pnp.gov.ph" class="hover:text-white">Philippine National Police (PNP)</a></li>
                            <li><a href="https://bfp.gov.ph" class="hover:text-white">Bureau of Fire Protection (BFP)</a></li>
                        </ul>
                    </div>

                    <!-- Provincial Government -->
                    <div>
                        <h4 class="mb-4 text-lg font-semibold text-green-400">Provincial Government</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="#" class="hover:text-white">Provincial Governor's Office</a></li>
                            <li><a href="#" class="hover:text-white">Provincial Board</a></li>
                            <li><a href="#" class="hover:text-white">Provincial Health Office</a></li>
                            <li><a href="#" class="hover:text-white">Provincial Social Welfare Office</a></li>
                            <li><a href="#" class="hover:text-white">Provincial Agriculture Office</a></li>
                            <li><a href="#" class="hover:text-white">Provincial Engineering Office</a></li>
                            <li><a href="#" class="hover:text-white">Provincial Environment Office</a></li>
                            <li><a href="#" class="hover:text-white">Provincial Tourism Office</a></li>
                        </ul>
                    </div>

                    <!-- Municipal Government -->
                    <div>
                        <h4 class="mb-4 text-lg font-semibold text-yellow-400">Municipal Government</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="#" class="hover:text-white">Municipal Mayor's Office</a></li>
                            <li><a href="#" class="hover:text-white">Municipal Vice Mayor's Office</a></li>
                            <li><a href="#" class="hover:text-white">Sangguniang Bayan</a></li>
                            <li><a href="#" class="hover:text-white">Municipal Health Office</a></li>
                            <li><a href="#" class="hover:text-white">Municipal Social Welfare Office</a></li>
                            <li><a href="#" class="hover:text-white">Municipal Agriculture Office</a></li>
                            <li><a href="#" class="hover:text-white">Municipal Engineering Office</a></li>
                            <li><a href="#" class="hover:text-white">Municipal Treasurer's Office</a></li>
                            <li><a href="#" class="hover:text-white">Municipal Assessor's Office</a></li>
                            <li><a href="#" class="hover:text-white">Municipal Civil Registrar</a></li>
                        </ul>
                    </div>

                    <!-- Contact Information -->
                    <div>
                        <h4 class="mb-4 text-lg font-semibold text-purple-400">Contact Information</h4>
                        <div class="space-y-3 text-gray-400">
                            <div class="flex items-start space-x-3">
                                <svg class="mt-1 h-5 w-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                                    ></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <div>
                                    <p class="font-medium">Municipal Hall</p>
                                    <p class="text-sm">Municipality of Camarines Sur</p>
                                    <p class="text-sm">Province of Camarines Sur</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <svg class="mt-1 h-5 w-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                                    ></path>
                                </svg>
                                <div>
                                    <p class="font-medium">Emergency Hotlines</p>
                                    <p class="text-sm">Police: 911</p>
                                    <p class="text-sm">Fire: 911</p>
                                    <p class="text-sm">Ambulance: 911</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <svg class="mt-1 h-5 w-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                    ></path>
                                </svg>
                                <div>
                                    <p class="font-medium">Email</p>
                                    <p class="text-sm">info@municipality.gov.ph</p>
                                    <p class="text-sm">mayor@municipality.gov.ph</p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <svg class="mt-1 h-5 w-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                    ></path>
                                </svg>
                                <div>
                                    <p class="font-medium">Office Hours</p>
                                    <p class="text-sm">Monday - Friday</p>
                                    <p class="text-sm">8:00 AM - 5:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
