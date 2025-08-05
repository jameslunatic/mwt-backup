<script setup lang="ts">
import PublicLayout from './PublicLayout.vue';
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';

interface News {
    id: number;
    title: string;
    slug: string;
    excerpt: string;
    body: string;
    image: string;
    published_at: string;
    author?: {
        name: string;
    };
}

interface Props {
    news: News;
}

const props = defineProps<Props>();

const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
};
</script>

<template>
    <div>
        <TopBar />
        <MastHead />
        
        <!-- News Article Content -->
        <div class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto">
                    <!-- Breadcrumb -->
                    <nav class="mb-8">
                        <ol class="flex items-center space-x-2 text-sm text-gray-500">
                            <li>
                                <a href="/" class="hover:text-gray-700">Home</a>
                            </li>
                            <li>
                                <span class="mx-2">/</span>
                            </li>
                            <li>
                                <a href="/news" class="hover:text-gray-700">News</a>
                            </li>
                            <li>
                                <span class="mx-2">/</span>
                            </li>
                            <li class="text-gray-900">{{ news.title }}</li>
                        </ol>
                    </nav>

                    <!-- Article -->
                    <article class="bg-white rounded-lg shadow-lg overflow-hidden">
                        <!-- Article Header -->
                        <div class="p-8 border-b border-gray-200">
                            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ news.title }}</h1>
                            <div class="flex items-center text-sm text-gray-500 mb-4">
                                <span>Published: {{ formatDate(news.published_at) }}</span>
                                <span v-if="news.author" class="mx-2">•</span>
                                <span v-if="news.author">By {{ news.author.name }}</span>
                            </div>
                            <p v-if="news.excerpt" class="text-lg text-gray-600 leading-relaxed">{{ news.excerpt }}</p>
                        </div>

                        <!-- Article Image -->
                        <div v-if="news.image" class="w-full">
                            <img 
                                :src="(news.image || '/images/logo.png') + '?t=' + Date.now()" 
                                :alt="news.title"
                                class="w-full h-96 object-cover"
                                @error="$event.target.src = '/images/logo.png'"
                            />
                        </div>

                        <!-- Article Body -->
                        <div class="p-8">
                            <div class="prose max-w-none">
                                <div v-html="news.body"></div>
                            </div>
                        </div>

                        <!-- Article Footer -->
                        <div class="p-8 bg-gray-50 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <a href="/news" class="text-blue-600 hover:text-blue-800 font-medium">
                                        ← Back to News
                                    </a>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <span class="text-sm text-gray-500">Share:</span>
                                    <a href="#" class="text-gray-400 hover:text-gray-600">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                        </svg>
                                    </a>
                                    <a href="#" class="text-gray-400 hover:text-gray-600">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M6.59 12.83L4.4 15c-.63.63-1.71.19-1.71-.7V5.7c0-.89 1.08-1.33 1.71-.7L6.59 7.17c.39.39.39 1.02 0 1.41zM15.4 15l-2.19-2.17c-.39-.39-.39-1.02 0-1.41L15.4 9c.63-.63 1.71-.19 1.71.7v8.6c0 .89-1.08 1.33-1.71.7z"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>

        <AgencyFooter />
        <StandardFooter />
    </div>
</template> 