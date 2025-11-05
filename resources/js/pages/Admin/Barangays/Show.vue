<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Undo2 } from 'lucide-vue-next';
import { computed } from 'vue';

// Define the expected props structure (matching data passed from the controller)
const props = defineProps<{
    barangay: {
        id: number;
        name: string;
        description: string;
        contact_number: string;
        email: string;
        address: string;
        population: number;
        land_area: string;
        map_embed: string; // Will contain the 100% width/height iframe (due to accessor)
        image_path: string | null;
        brgy_captain: { name: string; profile_picture: string | null } | null;
        sk_chairman: { name: string; profile_picture: string | null } | null;
        brgy_councilors: { name: string; profile_picture: string | null }[];
        sk_councilors: { name: string; profile_picture: string | null }[];
        is_active: boolean;
    };
    storageUrl: string;
}>();

// --- COMPUTED PROPERTIES FOR DISPLAY ---

// Function to safely generate a profile picture URL
const getProfilePictureUrl = (path: string | null): string => {
    return path ? props.storageUrl + path : 'https://via.placeholder.com/150/0000FF/FFFFFF?text=No+Image'; // Placeholder for missing image
};

// Computed property for the main barangay image
const mainImageUrl = computed(() => {
    return getProfilePictureUrl(props.barangay.image_path);
});

// Computed property for the Captain's profile picture
const captainImageUrl = computed(() => {
    return props.barangay.brgy_captain
        ? getProfilePictureUrl(props.barangay.brgy_captain.profile_picture)
        : 'https://via.placeholder.com/150/0000FF/FFFFFF?text=No+Captain';
});

// Computed property for the Chairman's profile picture
const chairmanImageUrl = computed(() => {
    return props.barangay.sk_chairman
        ? getProfilePictureUrl(props.barangay.sk_chairman.profile_picture)
        : 'https://via.placeholder.com/150/0000FF/FFFFFF?text=No+Chairman';
});

// Computed property for the active status
const activeStatusText = computed(() => {
    return props.barangay.is_active ? 'Active' : 'Inactive';
});
</script>

<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: route('admin.dashboard') },
            { title: 'Barangays', href: route('admin.barangays.index') },
            { title: props.barangay.name, href: route('admin.barangays.show', props.barangay.id) },
        ]"
    >
        <PageHeader :title="props.barangay.name" subtitle="Details and officials of the barangay">
            <template #actions>
                <Link
                    :href="route('admin.barangays.index')"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Brangays
                </Link>
            </template>
        </PageHeader>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-8 sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="p-6">
                        <h2 class="mb-4 border-b pb-2 text-xl font-semibold text-gray-900 dark:text-white">General Information</h2>

                        <div class="mb-6">
                            <img :src="mainImageUrl" :alt="props.barangay.name + ' Image'" class="h-80 w-full rounded-lg object-cover shadow-md" />
                        </div>

                        <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Name</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ props.barangay.name }}</dd>
                            </div>
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                                <dd
                                    :class="[
                                        'mt-1 text-lg font-semibold',
                                        { 'text-green-500': props.barangay.is_active, 'text-red-500': !props.barangay.is_active },
                                    ]"
                                >
                                    {{ activeStatusText }}
                                </dd>
                            </div>
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Contact / Email</dt>
                                <dd class="mt-1 text-gray-900 dark:text-white">{{ props.barangay.contact_number }} / {{ props.barangay.email }}</dd>
                            </div>
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Population / Land Area</dt>
                                <dd class="mt-1 text-gray-900 dark:text-white">
                                    {{ props.barangay.population?.toLocaleString() }} / {{ props.barangay.land_area }}
                                </dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Address</dt>
                                <dd class="mt-1 text-gray-900 dark:text-white">{{ props.barangay.address }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Description</dt>
                                <dd class="prose dark:prose-invert mt-1 text-gray-900 dark:text-white" v-html="props.barangay.description"></dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="p-6">
                        <h2 class="mb-4 border-b pb-2 text-xl font-semibold text-gray-900 dark:text-white">Barangay Officials</h2>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="rounded-lg border p-4 dark:border-gray-700">
                                <h3 class="mb-2 text-lg font-bold text-indigo-600 dark:text-indigo-400">Barangay Captain</h3>
                                <div class="flex items-center space-x-4">
                                    <img
                                        :src="captainImageUrl"
                                        alt="Captain Profile"
                                        class="h-20 w-20 rounded-full border object-cover dark:border-gray-700"
                                    />
                                    <div>
                                        <p class="text-lg font-semibold text-gray-900 dark:text-white">
                                            {{ props.barangay.brgy_captain?.name ?? 'N/A' }}
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="mt-6 mb-2 text-lg font-bold text-indigo-600 dark:text-indigo-400">Barangay Councilors</h3>
                                    <div class="space-y-1">
                                        <div
                                            v-for="(councilor, index) in props.barangay.brgy_councilors"
                                            :key="index"
                                            class="flex items-center space-x-4 rounded-md p-2 transition hover:bg-gray-50 dark:hover:bg-gray-700"
                                        >
                                            <img
                                                :src="getProfilePictureUrl(councilor.profile_picture)"
                                                alt="Councilor Profile"
                                                class="h-15 w-15 rounded-full border object-cover dark:border-gray-700"
                                            />
                                            <p class="text-gray-900 dark:text-white">{{ councilor.name }}</p>
                                        </div>
                                        <p v-if="!props.barangay.brgy_councilors.length" class="text-gray-500 italic">
                                            No Barangay Councilors listed.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-lg border p-4 dark:border-gray-700">
                                <h3 class="mb-2 text-lg font-bold text-teal-600 dark:text-teal-400">SK Chairman</h3>
                                <div class="flex items-center space-x-4">
                                    <img
                                        :src="chairmanImageUrl"
                                        alt="Chairman Profile"
                                        class="h-20 w-20 rounded-full border object-cover dark:border-gray-700"
                                    />
                                    <div>
                                        <p class="text-lg font-semibold text-gray-900 dark:text-white">
                                            {{ props.barangay.sk_chairman?.name ?? 'N/A' }}
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="mt-6 mb-2 text-lg font-bold text-teal-600 dark:text-teal-400">SK Councilors</h3>
                                    <div class="space-y-1">
                                        <div
                                            v-for="(councilor, index) in props.barangay.sk_councilors"
                                            :key="index"
                                            class="flex items-center space-x-4 rounded-md p-2 transition hover:bg-gray-50 dark:hover:bg-gray-700"
                                        >
                                            <img
                                                :src="getProfilePictureUrl(councilor.profile_picture)"
                                                alt="SK Councilor Profile"
                                                class="h-14 w-14 rounded-full border object-cover dark:border-gray-700"
                                            />
                                            <p class="text-gray-900 dark:text-white">{{ councilor.name }}</p>
                                        </div>
                                        <p v-if="!props.barangay.sk_councilors.length" class="text-gray-500 italic">No SK Councilors listed.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="p-6">
                        <h2 class="mb-4 border-b pb-2 text-xl font-semibold text-gray-900 dark:text-white">Location Map</h2>

                        <div class="w-full" style="height: 500px">
                            <div
                                v-if="props.barangay.map_embed"
                                class="h-150 w-full overflow-hidden rounded-lg shadow-lg"
                                v-html="props.barangay.map_embed"
                            ></div>
                            <div v-else class="flex h-full w-full items-center justify-center rounded-lg border border-dashed text-gray-500">
                                No map embed code available.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
