<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import MastHead from './sections/MastHead.vue';
import RightSideBar from './sections/RightSideBar.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TheMunicipalityNavBar from './sections/TheMunicipalityNavBar.vue';
import TopBar from './sections/TopBar.vue';

const page = usePage();
const history = computed(() => page.props.history || {});
const timeline = computed(() => {
    const t = history.value.historical_timeline || [];
    return t.length && Array.isArray(t[0]) ? t[0] : t;
});

// Animation state management
const isVisible = ref(false);
const headerVisible = ref(false);
const earlyVisible = ref(false);
const spanishVisible = ref(false);
const americanVisible = ref(false);
const postIndepVisible = ref(false);
const modernVisible = ref(false);
const culturalVisible = ref(false);
const timelineVisible = ref(false);
const conclusionVisible = ref(false);
const showBackToTop = ref(false);

const handleScroll = () => {
    if (window.scrollY > 400) {
        showBackToTop.value = true;
    } else {
        showBackToTop.value = false;
    }
};

const scrollToTop = () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

// Intersection Observer for scroll animations
onMounted(() => {
    window.addEventListener('scroll', handleScroll);

    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px',
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const target = entry.target as HTMLElement;
                if (target.classList.contains('header-section')) headerVisible.value = true;
                if (target.classList.contains('early-section')) earlyVisible.value = true;
                if (target.classList.contains('spanish-section')) spanishVisible.value = true;
                if (target.classList.contains('american-section')) americanVisible.value = true;
                if (target.classList.contains('post-indep-section')) postIndepVisible.value = true;
                if (target.classList.contains('modern-section')) modernVisible.value = true;
                if (target.classList.contains('cultural-section')) culturalVisible.value = true;
                if (target.classList.contains('timeline-section')) timelineVisible.value = true;
                if (target.classList.contains('conclusion-section')) conclusionVisible.value = true;
            }
        });
    }, observerOptions);

    // Observe sections after component mounts
    setTimeout(() => {
        const sections = document.querySelectorAll('.animate-section');
        sections.forEach((section) => observer.observe(section));
        isVisible.value = true;
    }, 100);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});
</script>

<template>
    <TopBar />
    <MastHead />

    <TheMunicipalityNavBar />

    <!-- History Content Area -->
    <div class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <div class="grid gap-8 lg:grid-cols-4">
                <!-- Main Content Area -->
                <div class="lg:col-span-3">
                    <div class="rounded-lg bg-white p-8 shadow-lg">
                        <!-- Page Header -->
                        <div class="header-section animate-section mb-12 text-center">
                            <h1
                                :class="[
                                    'mb-4 transform text-4xl font-bold text-gray-900 transition-all duration-800',
                                    headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                            >
                                History of Our Municipality
                            </h1>

                            <div
                                class="mx-auto mb-6 h-1 w-24 bg-gradient-to-r from-blue-500 to-yellow-500"
                                :class="[
                                    'mb-4 transform text-4xl font-bold text-gray-900 transition-all duration-800',
                                    headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                            ></div>
                            <p
                                :class="[
                                    'mx-auto max-w-3xl transform text-xl leading-relaxed text-gray-600 transition-all delay-200 duration-800',
                                    headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                            >
                                Discover the rich heritage and remarkable journey of our municipality from its humble beginnings to the thriving
                                community it is today.
                            </p>
                        </div>

                        <!-- Hero Image -->
                        <div
                            :class="[
                                'mb-12 transform transition-all delay-400 duration-800',
                                headerVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                            ]"
                        >
                            <div class="relative overflow-hidden rounded-lg shadow-xl">
                                <img
                                    :src="history.primary_image?.image || '/images/History-image1.webp'"
                                    :alt="history.primary_image?.title || 'Historical view of the municipality'"
                                    class="h-96 w-full object-cover"
                                />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                                <div class="absolute bottom-6 left-6 text-white">
                                    <h3 class="mb-2 text-2xl font-bold">{{ history.primary_image?.title || 'A Legacy of Progress' }}</h3>
                                    <p class="text-lg opacity-90">
                                        {{ history.primary_image?.excerpt || 'From agricultural roots to modern development' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="prose max-w-none">
                            <!-- Early Beginnings Section -->
                            <div class="early-section animate-section mb-16">
                                <h2
                                    :class="[
                                        'mb-8 flex transform items-center text-3xl font-bold text-gray-900 transition-all duration-800',
                                        earlyVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <span class="mr-4 inline-block h-8 w-1 bg-blue-600"></span>
                                    Early Beginnings
                                    {{
                                        history.early_beginnings && history.early_beginnings.length
                                            ? history.early_beginnings[0].time_period || ''
                                            : 'Early Beginnings'
                                    }}
                                </h2>

                                <div
                                    :class="[
                                        'mb-8 grid transform gap-8 transition-all delay-200 duration-800 md:grid-cols-2',
                                        earlyVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <div>
                                        <img
                                            :src="
                                                history.early_beginnings && history.early_beginnings.length && history.early_beginnings[0].image
                                                    ? history.early_beginnings[0].image
                                                    : '/images/History-image2.jpg'
                                            "
                                            alt="Early settlement"
                                            class="mb-4 h-64 w-full rounded-lg object-cover shadow-md"
                                        />
                                        <p class="text-center text-sm text-gray-500 italic">
                                            {{
                                                history.early_beginnings && history.early_beginnings.length
                                                    ? history.early_beginnings[0].image_excerpt || ''
                                                    : ''
                                            }}
                                        </p>
                                    </div>
                                    <div class="flex flex-col justify-center">
                                        <p class="mb-6 leading-relaxed text-gray-700">
                                            {{
                                                history.early_beginnings && history.early_beginnings.length
                                                    ? history.early_beginnings[0].description || ''
                                                    : 'Our municipality traces its origins back to the early 1800s.'
                                            }}
                                        </p>
                                    </div>
                                </div>

                                <div
                                    :class="[
                                        'transform rounded-r-lg border-l-4 border-blue-500 bg-blue-50 p-6 transition-all delay-400 duration-800',
                                        earlyVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <h4 class="mb-3 text-lg font-semibold text-blue-900">Historical Milestone</h4>
                                    <p class="text-blue-800">
                                        <strong
                                            >{{
                                                history.historical_milestone && history.historical_milestone.length
                                                    ? history.historical_milestone[0].year
                                                    : '1847'
                                            }}:</strong
                                        >
                                        {{
                                            history.historical_milestone && history.historical_milestone.length
                                                ? history.historical_milestone[0].description || ''
                                                : 'The first permanent settlement was established by Spanish colonizers, marking the beginning of organized community life in the area.'
                                        }}
                                    </p>
                                </div>
                            </div>

                            <!-- Spanish Colonial Period -->
                            <div class="spanish-section animate-section mb-16">
                                <h2
                                    :class="[
                                        'mb-8 flex transform items-center text-3xl font-bold text-gray-900 transition-all duration-800',
                                        spanishVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <span class="mr-4 inline-block h-8 w-1 bg-amber-600"></span>
                                    Spanish Colonial Period (1847 - 1898)
                                </h2>

                                <div
                                    :class="[
                                        'mb-8 grid transform gap-6 transition-all delay-200 duration-800 md:grid-cols-3',
                                        spanishVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <div class="md:col-span-2">
                                        <div
                                            class="mb-6 leading-relaxed text-gray-700"
                                            v-if="history.spanish_period && history.spanish_period.description"
                                        >
                                            <p>{{ history.spanish_period.description }}</p>
                                        </div>
                                        <div v-else>
                                            <p class="mb-6 leading-relaxed text-gray-700">
                                                During the Spanish colonial period, our municipality experienced significant transformation. The
                                                colonial government established a formal administrative structure, with appointed local officials
                                                overseeing governance and tax collection. The introduction of the encomienda system brought both
                                                opportunities and challenges to the local population.
                                            </p>
                                        </div>
                                    </div>
                                    <div>
                                        <img
                                            :src="history.spanish_period?.image || '/images/History-Image3.jpg'"
                                            :alt="history.spanish_period?.image_excerpt || 'Spanish colonial church'"
                                            class="mb-4 h-80 w-full rounded-lg object-cover shadow-md"
                                        />
                                        <p class="text-center text-sm text-gray-500 italic">
                                            {{ history.spanish_period?.image_excerpt || 'The historic church built in 1863' }}
                                        </p>
                                    </div>
                                </div>

                                <div
                                    :class="[
                                        'grid transform gap-6 transition-all delay-400 duration-800 md:grid-cols-2',
                                        spanishVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <div class="rounded-lg bg-amber-50 p-6">
                                        <h4 class="mb-3 text-lg font-semibold text-amber-900">Key Developments</h4>
                                        <ul class="space-y-2 text-amber-800">
                                            <li
                                                v-if="
                                                    !(
                                                        history.spanish_period &&
                                                        history.spanish_period.key_developments &&
                                                        history.spanish_period.key_developments.length
                                                    )
                                                "
                                                class="flex items-start"
                                            >
                                                <span class="mt-2 mr-3 inline-block h-2 w-2 rounded-full bg-amber-600"></span>
                                                No key developments available.
                                            </li>
                                            <li
                                                v-for="(dev, idx) in history.spanish_period?.key_developments || []"
                                                :key="idx"
                                                class="flex items-start"
                                            >
                                                <span class="mt-2 mr-3 inline-block h-2 w-2 rounded-full bg-amber-600"></span>
                                                {{ dev.description }}{{ dev.year ? ` (${dev.year})` : '' }}
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="rounded-lg bg-gray-50 p-6">
                                        <h4 class="mb-3 text-lg font-semibold text-gray-900">Cultural Impact</h4>
                                        <p class="text-sm leading-relaxed text-gray-700">
                                            {{
                                                history.spanish_period?.cultural_impact ||
                                                "The Spanish colonial period left an indelible mark on our municipality's culture."
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- American Period -->
                            <div class="american-section animate-section mb-16">
                                <h2
                                    :class="[
                                        'mb-8 flex transform items-center text-3xl font-bold text-gray-900 transition-all duration-800',
                                        americanVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <span class="mr-4 inline-block h-8 w-1 bg-red-600"></span>
                                    American Period (1898 - 1946)
                                </h2>

                                <div
                                    :class="[
                                        'mb-8 grid transform gap-8 transition-all delay-200 duration-800 md:grid-cols-2',
                                        americanVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <div class="flex flex-col justify-center">
                                        <p class="mb-6 leading-relaxed text-gray-700">
                                            The arrival of American colonial administration brought significant changes to our municipality. The
                                            Americans introduced a new educational system, establishing the first public schools and promoting English
                                            as the medium of instruction. This period saw rapid modernization and infrastructure development.
                                        </p>
                                        <p class="mb-6 leading-relaxed text-gray-700">
                                            Democratic governance was introduced, with the first elected municipal mayor taking office in 1902. The
                                            American period also brought improvements in healthcare, with the establishment of the first municipal
                                            health center in 1915.
                                        </p>
                                        <p class="leading-relaxed text-gray-700">
                                            World War II brought tremendous challenges to our community. Despite the hardships of Japanese occupation
                                            from 1942-1945, the resilient spirit of our people shone through as they supported the resistance movement
                                            and helped liberate the Philippines.
                                        </p>
                                    </div>
                                    <div>
                                        <img
                                            :src="history.american_period?.image || '/images/History-image4.jpg'"
                                            :alt="history.american_period?.image_excerpt || 'American period school'"
                                            class="mb-4 h-64 w-full rounded-lg object-cover shadow-md"
                                        />
                                        <p class="text-center text-sm text-gray-500 italic">
                                            {{ history.american_period?.image_excerpt || 'First public school established in 1903' }}
                                        </p>
                                    </div>
                                </div>

                                <div
                                    :class="[
                                        'transform rounded-lg border border-red-200 bg-red-50 p-6 transition-all delay-400 duration-800',
                                        americanVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <h4 class="mb-4 text-lg font-semibold text-red-900">World War II Memorial</h4>
                                    <p class="mb-4 text-red-800">
                                        We honor the brave men and women of our municipality who fought for freedom during World War II. Their
                                        sacrifice and courage continue to inspire our community today.
                                    </p>
                                    <div class="text-sm text-red-700">
                                        <strong>Liberation Day:</strong> March 15, 1945 - The day our municipality was liberated from Japanese
                                        occupation by combined Filipino and American forces.
                                    </div>
                                </div>
                            </div>

                            <!-- Post-Independence Era -->
                            <div class="post-indep-section animate-section mb-16">
                                <h2
                                    :class="[
                                        'mb-8 flex transform items-center text-3xl font-bold text-gray-900 transition-all duration-800',
                                        postIndepVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <span class="mr-4 inline-block h-8 w-1 bg-green-600"></span>
                                    Post-Independence Era (1946 - 1980s)
                                </h2>

                                <p
                                    :class="[
                                        'mb-8 transform leading-relaxed text-gray-700 transition-all delay-200 duration-800',
                                        postIndepVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    Following Philippine independence in 1946, our municipality embarked on a journey of reconstruction and
                                    development. The post-war years were marked by community solidarity and determination to rebuild what was lost
                                    during the war. Infrastructure projects, including roads, bridges, and public buildings, were prioritized to
                                    support economic recovery.
                                </p>

                                <div
                                    :class="[
                                        'mb-8 grid transform gap-6 transition-all delay-400 duration-800 md:grid-cols-3',
                                        postIndepVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <div
                                        v-if="
                                            !(
                                                history.post_independence &&
                                                history.post_independence.highlights &&
                                                history.post_independence.highlights.length
                                            )
                                        "
                                        class="rounded-lg bg-green-50 p-6 text-center"
                                    >
                                        <div class="mb-2 text-3xl font-bold text-green-600">N/A</div>
                                        <h4 class="mb-2 font-semibold text-green-900">No highlights</h4>
                                    </div>
                                    <div
                                        v-for="(h, idx) in history.post_independence?.highlights || []"
                                        :key="idx"
                                        class="rounded-lg bg-green-50 p-6 text-center"
                                    >
                                        <div class="mb-2 text-3xl font-bold text-green-600">{{ h.year || '' }}</div>
                                        <h4 class="mb-2 font-semibold text-green-900">{{ h.feat || '' }}</h4>
                                        <p class="text-sm text-green-800">{{ h.excerpt || '' }}</p>
                                    </div>
                                </div>

                                <p
                                    :class="[
                                        'transform leading-relaxed text-gray-700 transition-all delay-600 duration-800',
                                        postIndepVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    The 1960s and 1970s saw significant agricultural development with the introduction of modern farming techniques
                                    and the Green Revolution. Rice production increased dramatically, making our municipality one of the leading rice
                                    producers in the province. The establishment of cooperatives and farmers' associations helped improve the
                                    livelihood of agricultural workers.
                                </p>
                            </div>

                            <!-- Modern Development -->
                            <div class="modern-section animate-section mb-16">
                                <h2
                                    :class="[
                                        'mb-8 flex transform items-center text-3xl font-bold text-gray-900 transition-all duration-800',
                                        modernVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <span class="mr-4 inline-block h-8 w-1 bg-purple-600"></span>
                                    Modern Development (1990s - Present)
                                </h2>

                                <div
                                    :class="[
                                        'mb-8 grid transform gap-8 transition-all delay-200 duration-800 md:grid-cols-2',
                                        modernVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <div>
                                        <img
                                            :src="history.modern_developments?.image || '/images/Munispyo2.jpg'"
                                            :alt="history.modern_developments?.image_excerpt || 'Modern municipal hall'"
                                            class="mb-4 h-64 w-full rounded-lg object-cover shadow-md"
                                        />
                                        <p class="text-center text-sm text-gray-500 italic">
                                            {{ history.modern_developments?.image_excerpt || 'Modern municipal complex' }}
                                        </p>
                                    </div>
                                    <div class="flex flex-col justify-center">
                                        <p class="mb-6 leading-relaxed text-gray-700">
                                            The last three decades have witnessed unprecedented growth and modernization in our municipality. The
                                            implementation of the Local Government Code in 1991 granted greater autonomy to local governments,
                                            enabling more responsive and efficient public service delivery.
                                        </p>
                                        <p class="leading-relaxed text-gray-700">
                                            Today, our municipality stands as a model of sustainable development, balancing economic progress with
                                            environmental conservation. We continue to honor our rich history while embracing innovation and
                                            technology to serve our constituents better.
                                        </p>
                                    </div>
                                </div>

                                <div
                                    :class="[
                                        'mb-8 grid transform gap-4 transition-all delay-400 duration-800 md:grid-cols-2 lg:grid-cols-4',
                                        modernVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <div
                                        v-if="
                                            !(
                                                history.modern_developments &&
                                                history.modern_developments.highlights &&
                                                history.modern_developments.highlights.length
                                            )
                                        "
                                        class="rounded-lg bg-purple-50 p-4 text-center"
                                    >
                                        <div class="mb-1 text-2xl font-bold text-purple-600">N/A</div>
                                        <p class="text-sm font-medium text-purple-800">No highlights</p>
                                    </div>
                                    <div
                                        v-for="(h, idx) in history.modern_developments?.highlights || []"
                                        :key="idx"
                                        class="rounded-lg bg-purple-50 p-4 text-center"
                                    >
                                        <div class="mb-1 text-2xl font-bold text-purple-600">{{ h.year || '' }}</div>
                                        <p class="text-sm font-medium text-purple-800">{{ h.feat || '' }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Cultural Heritage -->
                            <div class="cultural-section animate-section mb-16">
                                <h2
                                    :class="[
                                        'mb-8 flex transform items-center text-3xl font-bold text-gray-900 transition-all duration-800',
                                        culturalVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <span class="mr-4 inline-block h-8 w-1 bg-orange-600"></span>
                                    Cultural Heritage & Traditions
                                </h2>

                                <div
                                    :class="[
                                        'mb-8 grid transform gap-6 transition-all delay-200 duration-800 md:grid-cols-3',
                                        culturalVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <div
                                        v-if="
                                            !(
                                                history.heritage_traditions &&
                                                history.heritage_traditions.highlights &&
                                                history.heritage_traditions.highlights.length
                                            )
                                        "
                                        class="overflow-hidden rounded-lg border border-gray-200 bg-white p-4 shadow-md"
                                    >
                                        <p class="text-sm text-gray-600">No heritage highlights available.</p>
                                    </div>
                                    <div
                                        v-for="(item, idx) in history.heritage_traditions?.highlights || []"
                                        :key="idx"
                                        class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-md"
                                    >
                                        <img
                                            :src="item.image || '/images/Cultural-image1.webp'"
                                            :alt="item.title || 'Heritage'"
                                            class="h-48 w-full object-cover"
                                        />
                                        <div class="p-4">
                                            <h4 class="mb-2 font-semibold text-gray-900">{{ item.title || '' }}</h4>
                                            <p class="text-sm text-gray-600">{{ item.description || '' }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    :class="[
                                        'transform rounded-r-lg border-l-4 border-orange-500 bg-orange-50 p-6 transition-all delay-400 duration-800',
                                        culturalVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <h4 class="mb-3 text-lg font-semibold text-orange-900">Living Heritage</h4>
                                    <p class="leading-relaxed text-orange-800">
                                        Our municipality takes pride in preserving and promoting our cultural heritage. Through community programs,
                                        cultural education, and heritage conservation efforts, we ensure that future generations will continue to
                                        appreciate and celebrate our rich traditions and customs.
                                    </p>
                                </div>
                            </div>

                            <!-- Timeline Summary -->
                            <div class="timeline-section animate-section mb-16">
                                <h2
                                    :class="[
                                        'mb-8 transform text-center text-3xl font-bold text-gray-900 transition-all duration-800',
                                        timelineVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    Historical Timeline
                                </h2>

                                <div
                                    :class="[
                                        'relative transform transition-all delay-200 duration-800',
                                        timelineVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                    ]"
                                >
                                    <!-- Timeline line -->
                                    <div class="absolute left-1/2 h-full w-0.5 -translate-x-px transform bg-gray-300"></div>

                                    <div class="space-y-12">
                                        <div v-if="!(timeline && timeline.length)" class="py-6 text-center text-gray-600">
                                            No timeline data available.
                                        </div>

                                        <div v-for="(item, idx) in timeline || []" :key="idx" class="relative flex w-full items-center">
                                            <div class="flex-1 px-8">
                                                <div v-if="idx % 2 === 0" class="rounded-lg bg-blue-100 p-4 text-right">
                                                    <h4 class="font-bold text-blue-900">{{ item.year || '' }}</h4>
                                                    <p class="text-sm text-blue-800">{{ item.event || '' }}</p>
                                                </div>
                                            </div>

                                            <div
                                                class="absolute left-1/2 z-10 h-4 w-4 -translate-x-1/2 transform rounded-full border-4 border-white shadow"
                                                :class="idx % 2 === 0 ? 'bg-blue-600' : 'bg-amber-600'"
                                            ></div>

                                            <div class="flex-1 px-8">
                                                <div v-if="idx % 2 !== 0" class="rounded-lg bg-amber-100 p-4 text-left">
                                                    <h4 class="font-bold text-amber-900">{{ item.year || '' }}</h4>
                                                    <p class="text-sm text-amber-800">{{ item.event || '' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Conclusion -->
                        <div class="conclusion-section animate-section">
                            <div
                                :class="[
                                    'transform rounded-lg bg-gradient-to-r from-blue-50 to-purple-50 p-8 text-center transition-all duration-800',
                                    conclusionVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                                ]"
                            >
                                <h2 class="mb-6 text-3xl font-bold text-gray-900">Our Continuing Journey</h2>
                                <p class="mx-auto mb-6 max-w-4xl text-xl leading-relaxed text-gray-700">
                                    From a small Spanish settlement to a thriving modern municipality, our journey has been marked by resilience,
                                    progress, and an unwavering commitment to serving our people. As we look toward the future, we remain dedicated to
                                    preserving our heritage while embracing innovation and sustainable development.
                                </p>
                                <p class="mx-auto max-w-3xl text-lg text-gray-600">
                                    Our history is not just a record of the past—it is the foundation upon which we build our future. Together, we
                                    continue to write new chapters in the remarkable story of our municipality.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="lg:col-span-1">
                    <div
                        :class="[
                            'sticky top-8 transform transition-all delay-700 duration-800',
                            isVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0',
                        ]"
                    >
                        <RightSideBar />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <AgencyFooter />
    <StandardFooter />

    <!-- Back to Top Button -->
    <transition name="fade">
        <button
            v-if="showBackToTop"
            @click="scrollToTop"
            class="fixed right-8 bottom-8 z-50 transform rounded-full bg-blue-600 p-3 text-white shadow-lg transition-transform hover:scale-110 hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
            aria-label="Go to top"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
        </button>
    </transition>
</template>

<style>
/* Back to Top button transitions */
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
