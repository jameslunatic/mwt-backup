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
    image: string;
    published_at: string;
    author?: {
        name: string;
    };
}

interface Props {
    news: {
        data: News[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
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
        
        <!-- News Listing Content -->
        <div class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <!-- Page Header -->
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">Latest News & Updates</h1>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        Stay updated with the latest news, announcements, and developments from the Municipality of Camarines Sur.
                    </p>
                </div>

                <!-- News Grid -->
                <div v-if="news.data.length === 0" class="text-center py-12">
                    <div class="text-gray-500 text-lg">No news articles available at the moment.</div>
                </div>
                
                <div v-else class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    <div 
                        v-for="article in news.data" 
                        :key="article.id"
                        class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300"
                    >
                        <!-- Article Image -->
                        <div class="h-48 overflow-hidden">
                            <img 
                                :src="(article.image || '/images/logo.png') + '?t=' + Date.now()" 
                                :alt="article.title"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                                @error="$event.target.src = '/images/logo.png'"
                            />
                        </div>
                        
                        <!-- Article Content -->
                        <div class="p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2">
                                {{ article.title }}
                            </h2>
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                {{ article.excerpt }}
                            </p>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500">{{ formatDate(article.published_at) }}</span>
                                <a 
                                    :href="`/news/${article.slug}`" 
                                    class="text-blue-600 hover:text-blue-800 font-medium text-sm"
                                >
                                    Read More →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div v-if="news.last_page > 1" class="flex justify-center">
                    <nav class="flex items-center space-x-2">
                        <!-- Previous Page -->
                        <a 
                            v-if="news.current_page > 1"
                            :href="`/news?page=${news.current_page - 1}`"
                            class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                        >
                            Previous
                        </a>
                        
                        <!-- Page Numbers -->
                        <template v-for="page in news.last_page" :key="page">
                            <a 
                                v-if="page === 1 || page === news.last_page || (page >= news.current_page - 2 && page <= news.current_page + 2)"
                                :href="`/news?page=${page}`"
                                :class="[
                                    'px-4 py-2 text-sm font-medium rounded-lg',
                                    page === news.current_page
                                        ? 'bg-blue-600 text-white'
                                        : 'text-gray-500 bg-white border border-gray-300 hover:bg-gray-50'
                                ]"
                            >
                                {{ page }}
                            </a>
                            <span 
                                v-else-if="page === news.current_page - 3 || page === news.current_page + 3"
                                class="px-4 py-2 text-sm text-gray-500"
                            >
                                ...
                            </span>
                        </template>
                        
                        <!-- Next Page -->
                        <a 
                            v-if="news.current_page < news.last_page"
                            :href="`/news?page=${news.current_page + 1}`"
                            class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                        >
                            Next
                        </a>
                    </nav>
                </div>
            </div>
        </div>

        <AgencyFooter />
        <StandardFooter />
    </div>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style> 