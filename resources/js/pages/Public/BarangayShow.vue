<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';

import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

// Define the shape of the globally shared data
interface BarangayData {
    name: string;
    slug: string;
}

const props = defineProps<{
    barangay: {
        name: string;
        slug: string;
        description: string;
        contact_number: string;
        email: string;
        address: string;
        population: number | null;
        land_area: string | null;
        map_embed: string | null;
        image_path: string | null;
        brgy_captain: { name: string; profile_picture: string | null } | null;
        sk_chairman: { name: string; profile_picture: string | null } | null;
        brgy_councilors: { name: string; profile_picture: string | null }[];
        sk_councilors: { name: string; profile_picture: string | null }[];
        is_active: boolean;
    };
    storageUrl: string;
    // Access the globally shared data from AppServiceProvider
    activeBarangays: BarangayData[];
}>();

const headerVisible = ref(false);
const quickFactsVisible = ref(false);
const otherBarangaysVisible = ref(false);
const aboutVisible = ref(false);
const mapVisible = ref(false);
const officialsVisible = ref(false);

onMounted(() => {
    // Sequential Staggered Transition
    setTimeout(() => (headerVisible.value = true), 0);
    setTimeout(() => (quickFactsVisible.value = true), 100);
    setTimeout(() => (otherBarangaysVisible.value = true), 200);
    setTimeout(() => (aboutVisible.value = true), 300);
    setTimeout(() => (mapVisible.value = true), 400);
    setTimeout(() => (officialsVisible.value = true), 500);
});
// -----------------------

const getProfilePictureUrl = (path: string | null): string => {
    // Fallback placeholder image (you can replace this URL)
    const placeholder = 'https://via.placeholder.com/150/CCCCCC/808080?text=No+Image';
    return path ? props.storageUrl + path : placeholder;
};

// Filter the list to exclude the current barangay page being viewed
const otherActiveBarangays = computed(() => {
    return props.activeBarangays.filter((b) => b.slug !== props.barangay.slug);
});

const mainImageUrl = computed(() => getProfilePictureUrl(props.barangay.image_path));
const captainImageUrl = computed(() => getProfilePictureUrl(props.barangay.brgy_captain?.profile_picture ?? null));
const skChairmanImageUrl = computed(() => getProfilePictureUrl(props.barangay.sk_chairman?.profile_picture ?? null));

const responsiveMapEmbed = computed(() => {
    let html = props.barangay.map_embed;
    if (!html) return null;

    // Use a regular expression to replace width/height attributes in the iframe tag
    html = html.replace(/(width|height)=["'][^"']*["']/g, '$1="100%"');

    return html;
});
</script>

<template>
    <TopBar />
    <MastHead />

    <div class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <div class="grid gap-8 lg:grid-cols-4">
                <div class="space-y-8 lg:col-span-3">
                    <div
                        :class="['transform transition-all duration-800', headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0']"
                        class="relative overflow-hidden rounded-xl bg-white shadow-xl"
                    >
                        <img :src="mainImageUrl" :alt="`Image of Barangay ${props.barangay.name}`" class="h-96 w-full object-cover" />
                        <div class="absolute inset-0 flex items-end p-8">
                            <h1 class="text-5xl leading-tight font-extrabold text-gray-50" :style="{ 'text-shadow': '0 4px 6px rgba(0, 0, 0, 0.5)' }">
                                Barangay {{ props.barangay.name }}
                            </h1>
                        </div>
                    </div>

                    <div class="grid gap-8 lg:grid-cols-3">
                        <div class="space-y-8 lg:col-span-1">
                            <div
                                :class="[
                                    'transform transition-all duration-800',
                                    quickFactsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                                class="overflow-hidden rounded-xl bg-white p-6 shadow-xl"
                            >
                                <h2 class="mb-4 border-b pb-2 text-2xl font-semibold text-gray-900">Quick Facts</h2>
                                <dl class="space-y-3 text-gray-700">
                                    <div>
                                        <dt class="text-sm font-medium">Population</dt>
                                        <dd class="text-lg font-bold">
                                            {{ props.barangay.population ? props.barangay.population.toLocaleString() : 'N/A' }}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium">Land Area</dt>
                                        <dd class="text-lg font-bold">{{ props.barangay.land_area ?? 'N/A' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium">Contact Number</dt>
                                        <dd class="text-lg font-bold break-words">{{ props.barangay.contact_number ?? 'N/A' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium">Email Address</dt>
                                        <dd class="text-lg font-bold break-words">{{ props.barangay.email ?? 'N/A' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium">Address</dt>
                                        <dd class="text-lg font-bold">{{ props.barangay.address ?? 'N/A' }}</dd>
                                    </div>
                                </dl>
                            </div>

                            <div
                                :class="[
                                    'transform transition-all delay-100 duration-800',
                                    otherBarangaysVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                                class="overflow-hidden rounded-xl bg-white p-6 shadow-xl"
                            >
                                <h2 class="mb-4 border-b pb-2 text-2xl font-semibold text-gray-900">Other Barangays</h2>

                                <nav class="mb-4 max-h-60 space-y-2 overflow-y-auto">
                                    <Link
                                        v-for="b in otherActiveBarangays"
                                        :key="b.slug"
                                        :href="route('public.barangay.show', { slug: b.slug })"
                                        class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-blue-50 hover:text-blue-600"
                                    >
                                        Brgy {{ b.name }}
                                    </Link>
                                    <p v-if="!otherActiveBarangays.length" class="p-2 text-sm text-gray-500 italic">No other active barangays.</p>
                                </nav>

                                <Link
                                    :href="route('public.barangays.index')"
                                    class="mt-4 block w-full rounded-lg bg-blue-600 px-4 py-2 text-center text-sm font-semibold text-white transition-colors hover:bg-blue-700"
                                >
                                    View All Barangays
                                </Link>
                            </div>
                        </div>

                        <div class="space-y-8 lg:col-span-2">
                            <div
                                :class="[
                                    'transform transition-all delay-200 duration-800',
                                    aboutVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                                class="rounded-xl bg-white p-6 shadow-xl"
                            >
                                <h2 class="mb-4 border-b pb-2 text-2xl font-semibold text-gray-900">About the Barangay</h2>
                                <div class="prose max-w-none text-gray-900" v-html="props.barangay.description"></div>
                            </div>

                            <div
                                :class="[
                                    'transform transition-all delay-300 duration-800',
                                    mapVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                                class="rounded-xl bg-white p-6 shadow-xl"
                            >
                                <h2 class="mb-4 border-b pb-2 text-2xl font-semibold text-gray-900">Location Map</h2>
                                <div class="h-96 w-full">
                                    <div
                                        v-if="responsiveMapEmbed"
                                        class="h-full w-full overflow-hidden rounded-lg shadow-lg"
                                        v-html="responsiveMapEmbed"
                                    ></div>
                                    <div v-else class="flex h-full w-full items-center justify-center rounded-lg border border-dashed text-gray-500">
                                        No map embed code available.
                                    </div>
                                </div>
                            </div>

                            <div
                                :class="[
                                    'transform transition-all delay-400 duration-800',
                                    officialsVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                                class="rounded-xl bg-white p-6 shadow-xl"
                            >
                                <h2 class="mb-6 border-b pb-2 text-2xl font-semibold text-gray-900">Barangay Officials</h2>

                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                    <!-- Barangay Officials -->
                                    <div>
                                        <div class="flex items-center rounded-lg bg-gray-50 p-4 shadow-md">
                                            <img
                                                :src="captainImageUrl"
                                                alt="Captain Photo"
                                                class="mr-4 h-20 w-20 rounded-full border-2 border-blue-500 object-cover"
                                            />
                                            <div>
                                                <p class="text-sm font-medium text-gray-500">Barangay Captain</p>
                                                <p class="text-xl font-bold text-gray-900">{{ props.barangay.brgy_captain?.name ?? 'Not Listed' }}</p>
                                            </div>
                                        </div>
                                        <div>
                                            <h3 class="mt-8 mb-4 text-lg font-semibold text-gray-900">Barangay Councilors</h3>
                                            <div class="grid grid-cols-2 gap-4 sm:grid-cols-2">
                                                <div
                                                    v-for="councilor in props.barangay.brgy_councilors"
                                                    :key="councilor.name"
                                                    class="flex flex-col items-center text-center"
                                                >
                                                    <img
                                                        :src="getProfilePictureUrl(councilor.profile_picture)"
                                                        :alt="councilor.name"
                                                        class="mb-1 h-16 w-16 rounded-full border border-gray-300 object-cover"
                                                    />
                                                    <p class="text-sm text-gray-700">{{ councilor.name }}</p>
                                                </div>
                                                <p v-if="!props.barangay.brgy_councilors?.length" class="col-span-3 text-gray-500 italic">
                                                    No Barangay Councilors listed.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- SK MEMBERS -->
                                    <div>
                                        <div class="flex items-center rounded-lg bg-gray-50 p-4 shadow-md">
                                            <img
                                                :src="skChairmanImageUrl"
                                                alt="SK Chairman Photo"
                                                class="mr-4 h-20 w-20 rounded-full border-2 border-red-500 object-cover"
                                            />
                                            <div>
                                                <p class="text-sm font-medium text-gray-500">SK Chairman</p>
                                                <p class="text-xl font-bold text-gray-900">{{ props.barangay.sk_chairman?.name ?? 'Not Listed' }}</p>
                                            </div>
                                        </div>
                                        <div>
                                            <h3 class="mt-8 mb-4 text-lg font-semibold text-gray-900">SK Councilors</h3>
                                            <div class="grid grid-cols-2 gap-4 sm:grid-cols-2">
                                                <div
                                                    v-for="councilor in props.barangay.sk_councilors"
                                                    :key="councilor.name"
                                                    class="flex flex-col items-center text-center"
                                                >
                                                    <img
                                                        :src="getProfilePictureUrl(councilor.profile_picture)"
                                                        :alt="councilor.name"
                                                        class="mb-1 h-16 w-16 rounded-full border border-gray-300 object-cover"
                                                    />
                                                    <p class="text-sm text-gray-700">{{ councilor.name }}</p>
                                                </div>
                                                <p v-if="!props.barangay.sk_councilors?.length" class="col-span-3 text-gray-500 italic">
                                                    No SK Councilors listed.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <RightSideBar class="lg:col-span-1" />
            </div>
        </div>
    </div>

    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
</template>

<style scoped>
/*
 * Custom CSS for the staggered slide-up effect.
 * The animation classes are applied via the template's :class binding.
 */

/* The BarangayShow.vue style uses a translate-y-8 to translate-y-0 transition. */
.section-animate {
    transition:
        opacity 0.8s ease,
        transform 0.8s ease;
}
</style>
