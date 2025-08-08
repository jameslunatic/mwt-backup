<template>
    <div>
        <!-- The Municipality Navigation Bar -->
        <div class="flex flex-wrap items-center gap-4 md:gap-12 lg:gap-48 justify-center py-4 bg-gray-50 rounded-lg">
            <!-- About Us -->
            <Link href="/TheMunicipality" class="px-4 py-2 rounded text-sm font-medium hover:text-blue-600 transition-colors">
                About Us
            </Link>
            <!-- Barangays -->
            <Link href="/BarangayLanding" class="px-4 py-2 rounded text-sm font-medium hover:text-blue-600 transition-colors">
                Barangays
            </Link>
            <!-- The Origin of Fiesta -->
            <Link href="/OriginFiesta" class="px-4 py-2 rounded text-sm font-medium hover:text-blue-600 transition-colors">
                The Origin of Fiesta
            </Link>
            <!-- History of Municipality -->
            <Link href="/HistoryMunicipality" class="px-4 py-2 rounded text-sm font-medium hover:text-blue-600 transition-colors">
                History of Municipality
            </Link>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>
