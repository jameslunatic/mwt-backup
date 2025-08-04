<template>
    <div>
        <!-- The Municipality Navigation Bar -->
        <div class="flex items-center space-x-48 justify-center py-4 bg-gray-50 rounded-lg">
    <!-- About Us -->
    <Link href="/about-us" class="px-4 py-2 rounded text-sm font-medium hover:text-blue-600 transition-colors">
        About Us
    </Link>
    <!-- The Origin of Fiesta -->
    <Link href="/origin-of-fiesta" class="px-4 py-2 rounded text-sm font-medium hover:text-blue-600 transition-colors">
        The Origin of Fiesta
    </Link>
    <!-- History of Municipality -->
    <Link href="/history-of-municipality" class="px-4 py-2 rounded text-sm font-medium hover:text-blue-600 transition-colors">
        History of Municipality
    </Link>
</div>

    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>