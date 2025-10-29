<template>
    <div>
        <!-- The Municipality Navigation Bar -->
        <div class="flex flex-wrap items-center justify-center gap-4 bg-gray-100 py-4 md:gap-12 lg:gap-48">
            <!-- About Us -->
            <Link href="/TheMunicipality" class="rounded px-4 py-2 text-sm font-medium text-gray-400 transition-colors hover:text-blue-600">
                About Us
            </Link>
            <!-- The Origin of Fiesta -->
            <Link href="/OriginFiesta" class="rounded px-4 py-2 text-sm font-medium text-gray-400 transition-colors hover:text-blue-600">
                The Origin of Fiesta
            </Link>
            <!-- History of Municipality -->
            <Link href="/HistoryMunicipality" class="rounded px-4 py-2 text-sm font-medium text-gray-400 transition-colors hover:text-blue-600">
                History of Municipality
            </Link>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>
