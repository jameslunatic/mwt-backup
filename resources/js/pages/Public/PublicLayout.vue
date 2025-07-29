<template>
    <Head>
        <title>{{ metaTitle }}</title>
        <meta name="description" :content="metaDescription" />
        <meta name="keywords" :content="metaKeywords" />
        <meta property="og:title" :content="metaTitle" />
        <meta property="og:description" :content="metaDescription" />
        <meta property="og:image" :content="ogImage" />
        <meta property="og:type" content="website" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="metaTitle" />
        <meta name="twitter:description" :content="metaDescription" />
        <meta name="twitter:image" :content="ogImage" />
    </Head>
    <div class="flex min-h-screen flex-col bg-white">
        <!-- Accessibility Bar -->
        <div class="flex justify-end gap-4 bg-blue-900 px-4 py-2 text-xs text-white">
            <button class="hover:underline" aria-label="Increase font size">A+</button>
            <button class="hover:underline" aria-label="Decrease font size">A-</button>
            <button class="hover:underline" aria-label="Toggle high contrast">Contrast</button>
        </div>
        <!-- Compliance Banner -->
        <div v-if="!page.props.hidePrivacyBanner" class="bg-yellow-100 px-4 py-2 text-center text-xs text-yellow-900">
            This website is compliant with the Data Privacy Act (RA 10173).
            <button class="ml-2 underline" @click="page.props.hidePrivacyBanner = true">Dismiss</button>
        </div>
        <!-- Transparency Seal Badge -->
        <a
            href="/transparency-seal"
            class="fixed right-4 bottom-4 z-50 flex items-center gap-2 rounded-full border border-yellow-400 bg-white p-2 shadow-lg hover:bg-yellow-50"
        >
            <img src="/transparency-seal.png" alt="Transparency Seal" class="h-8 w-8" />
            <span class="text-xs font-bold text-yellow-700">Transparency Seal</span>
        </a>
        <header class="bg-primary-700 text-white shadow">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <slot name="header">
                    <h1 class="text-lg font-bold">Municipality of Camarines Sur</h1>
                </slot>
            </div>
        </header>
        <main class="flex-1">
            <slot />
        </main>
        <footer class="bg-gray-100 py-4 text-center text-xs text-gray-600">
            <div class="mb-2 flex flex-wrap justify-center gap-4">
                <a href="/privacy-policy" class="hover:underline">Privacy Policy</a>
                <a href="/foi" class="hover:underline">FOI</a>
                <a href="/feedback" class="hover:underline">Feedback</a>
            </div>
            &copy; {{ new Date().getFullYear() }} Municipality CMS Template
        </footer>
    </div>
</template>

<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
// Public layout logic (if any)
const page = usePage();
const settings = page.props.siteSettings || {};
const metaTitle = page.props.metaTitle || settings.site_title || 'Municipality of Camarines Sur';
const metaDescription = page.props.metaDescription || settings.site_description || 'Official website of the municipality.';
const metaKeywords = settings.site_keywords || 'municipality, camarines sur, lgu, government';
const ogImage = page.props.metaImage || settings.og_image || '/favicon.png';
</script>
