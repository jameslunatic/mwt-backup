<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

interface OrderItem {
    id: number;
    title: string; // The full generated title (e.g., 'Administrative Order No. 01, Series of 2024')
    description: string;
    category: 'administrative' | 'executive';
    slug: string;
    published_at: string;
}

interface PaginationData<T> {
    data: T[];
    links: { url: string | null; label: string; active: boolean }[];
    total: number;
    // ... other pagination fields
}

interface Props {
    orders: PaginationData<OrderItem>;
    publishedYears: number[];
    activeYear: number;
}

const props = defineProps<Props>();
const page = usePage();

const activeCategory = computed(() => {
    const categoryParam = page.props.ziggy.query?.category;

    if (categoryParam === 'administrative') return 'administrative';
    if (categoryParam === 'executive') return 'executive';
});

const yearFilter = computed({
    get() {
        return props.activeYear.toString();
    },
    set(newYear: string | number) {
        const currentCategory = activeCategory.value; // Keep the current category

        // Navigate using Inertia with the new year filter
        router.get(
            route('public.orders.index'),
            { category: currentCategory, year: newYear },
            {
                preserveScroll: true,
                preserveState: true,
            },
        );
    },
});

// Utility to format the date
const formatDate = (dateString: string) => {
    if (!dateString) return 'N/A';
    try {
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
        });
    } catch (e) {
        return 'Invalid Date';
    }
};

// Function to handle changing the filter/category via Inertia visit
const changeCategory = (category: 'administrative' | 'executive') => {
    router.get(
        route('public.orders.index'),
        { category: category, year: yearFilter.value },
        {
            preserveScroll: true,
            preserveState: true,
        },
    );
};

const showAll = () => {
    router.get(
        route('public.orders.index'),
        {},
        {
            preserveScroll: true,
            preserveState: true,
        },
    );
};

// Group orders by year for display organization
const ordersByYear = computed(() => {
    const grouped = props.orders.data.reduce(
        (acc, order) => {
            const year = new Date(order.published_at).getFullYear().toString();

            if (!acc[year]) {
                acc[year] = [];
            }
            acc[year].push(order);
            return acc;
        },
        {} as Record<string, OrderItem[]>,
    );

    // Sort years descending
    const sortedYears = Object.keys(grouped).sort().reverse();

    return sortedYears.map((year) => ({ year, orders: grouped[year] }));
});
</script>

<template>
    <TopBar />
    <MastHead />

    <div class="grid gap-2 gap-6 bg-white px-4 py-16 md:gap-6 md:px-6 lg:grid-cols-4 lg:px-8">
        <div class="lg:col-span-3">
            <nav class="flex flex-wrap justify-center bg-gray-800 py-2">
                <a
                    @click.prevent="changeCategory('administrative')"
                    href="#"
                    class="px-6 py-2 text-sm font-semibold transition-colors duration-300 md:px-10 md:text-base lg:px-16"
                    :class="{
                        'bg-gray-700 text-white': activeCategory === 'administrative',
                        'bg-gray-800 text-white hover:bg-gray-700': activeCategory !== 'administrative',
                    }"
                >
                    Administrative Orders
                </a>
                <a
                    @click.prevent="changeCategory('executive')"
                    href="#"
                    class="px-6 py-2 text-sm font-semibold transition-colors duration-300 md:px-10 md:text-base lg:px-16"
                    :class="{
                        'bg-gray-700 text-white': activeCategory === 'executive',
                        'bg-gray-800 text-white hover:bg-gray-700': activeCategory !== 'executive',
                    }"
                >
                    Executive Orders
                </a>
                <div class="ml-auto flex items-center pr-4">
                    <label for="year-filter" class="mr-2 text-sm whitespace-nowrap text-white">View Year:</label>
                    <select
                        id="year-filter"
                        v-model="yearFilter"
                        class="rounded-md border border-gray-600 bg-gray-700 px-3 py-1.5 text-sm text-white focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option v-for="year in props.publishedYears" :key="year" :value="year">
                            {{ year }}
                        </option>
                    </select>
                </div>
            </nav>

            <section class="px-2 py-8 sm:px-4">
                <div v-if="props.orders.data.length" class="space-y-6">
                    <div v-for="{ year, orders: ordersInYear } in ordersByYear" :key="year" class="mb-8">
                        <h2 class="sticky top-0 z-10 mb-4 border-b-2 border-gray-200 bg-white pb-2 text-2xl font-extrabold text-gray-800">
                            {{ year }}
                        </h2>

                        <ul class="divide-y divide-gray-200">
                            <li v-for="order in ordersInYear" :key="order.id" class="py-4 transition-colors hover:bg-gray-50">
                                <div class="flex items-start justify-between">
                                    <div class="flex w-full flex-col pr-4">
                                        <Link
                                            :href="route('public.orders.show', order.slug)"
                                            class="text-lg font-bold text-gray-900 transition-colors hover:text-blue-600"
                                        >
                                            {{ order.title }}
                                        </Link>

                                        <p class="mt-0.5 line-clamp-2 text-sm text-gray-600">
                                            {{ order.description }}
                                        </p>
                                    </div>

                                    <div class="ml-4 min-w-[100px] flex-shrink-0 text-right">
                                        <span class="text-sm whitespace-nowrap text-gray-500">
                                            {{ formatDate(order.published_at) }}
                                        </span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div v-if="props.orders.links.length > 3" class="mt-8"></div>
                </div>
                <div v-else class="py-12 text-center text-gray-500 italic">
                    <p class="text-lg">No published Orders found for this category.</p>
                </div>
            </section>
        </div>

        <div class="lg:col-span-1">
            <RightSideBar />
        </div>
    </div>

    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
</template>
