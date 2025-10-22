<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import PhotoInput from '@/components/PhotoInput.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, FileText, Globe, ImageIcon, Mail, Save } from 'lucide-vue-next';
const settings = usePage().props.settings as any;
const form = useForm({
    site_title: settings.site_title || '',
    site_description: settings.site_description || '',
    site_keywords: settings.site_keywords || '',
    logo: settings.logo || '',
    contact_email: settings.contact_email || '',
    contact_phone: settings.contact_phone || '',
    contact_address: settings.contact_address || '',
    social_facebook: settings.social_facebook || '',
    social_twitter: settings.social_twitter || '',
    social_instagram: settings.social_instagram || '',
    //og_image: settings.og_image || '',
    footer_text: settings.footer_text || '',
    banner_image_1: settings.banner_image_1 || '',
    banner_image_2: settings.banner_image_2 || '',
    banner_image_3: settings.banner_image_3 || '',
    // Landing page content
    banner_slide_1_title: settings.banner_slide_1_title || 'Welcome to Camarines Sur',
    banner_slide_1_subtitle: settings.banner_slide_1_subtitle || 'Discover the beauty of our province',
    banner_slide_2_title: settings.banner_slide_2_title || 'Progressive Development',
    banner_slide_2_subtitle: settings.banner_slide_2_subtitle || 'Building a better future for our community',
    banner_slide_3_title: settings.banner_slide_3_title || 'Rich Culture & Heritage',
    banner_slide_3_subtitle: settings.banner_slide_3_subtitle || 'Experience our local traditions and history',
    // Masthead content
    agency_name: settings.agency_name || 'Municipality of Camarines Sur',
    agency_tagline: settings.agency_tagline || 'Province of Camarines Sur',
    // Content area
    mission: settings.mission,
    vision: settings.vision,
});

const handleSubmit = () => {
    const formData = new FormData();

    // all fields that must be sent to the backend
    const formFields = [
        'site_title',
        'site_description',
        'site_keywords',
        'logo',
        'contact_email',
        'contact_phone',
        'contact_address',
        'social_facebook',
        'social_twitter',
        'social_instagram',
        'footer_text',
        'banner_image_1',
        'banner_image_2',
        'banner_image_3',
        'banner_slide_1_title',
        'banner_slide_1_subtitle',
        'banner_slide_2_title',
        'banner_slide_2_subtitle',
        'banner_slide_3_title',
        'banner_slide_3_subtitle',
        'agency_name',
        'agency_tagline',
        'mission',
        'vision',
    ];

    // populating the formData object
    formFields.forEach((field) => {
        const value = (form as Record<string, any>)[field];

        if (value === undefined || value === null) return;

        // Special handling for PhotoInput fields (Files or URL strings)
        if (field.includes('image') || field.includes('logo')) {
            if (value instanceof File) {
                // New file upload: append the File object
                formData.append(field, value);
            } else if (value === '') {
                // Explicit clear: send empty string (to tell Laravel to delete the old image)
                formData.append(field, '');
            }
            // If value is a string (existing path), we skip appending it.
        } else {
            // All other values (text fields) are appended normally
            formData.append(field, String(value));
        }
    });

    // Append _method to tell Laravel to treat this POST as a PATCH
    formData.append('_method', 'PATCH');

    // Submit the form using form.transform and form.post
    form.transform(() => formData).post(`/admin/sitesettings`, {
        preserveScroll: true,
        // The file submission is now handled correctly by the POST request with FormData.
        onSuccess: () => console.log('Updated successfully'),
        onError: (errors) => console.error(errors),
    });
};

const breadcrumbs = [
    { title: 'Dashboard', href: '/admin' },
    { title: 'Site Settings', href: '/admin/sitesettings' },
    { title: 'Edit Settings', href: '#' },
];
</script>

<template>
    <AppLayout>
        <PageHeader
            :breadcrumbs="[
                { label: 'Dashboard', href: '/admin' },
                { label: 'Site Settings', href: '/admin/sitesettings' },
                { label: 'Edit Site Settings' },
            ]"
            title="Edit Site Settings"
            subtitle="Update your website configuration and branding"
        >
            <template #actions>
                <Link
                    href="/admin/sitesettings"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <ArrowLeft class="h-4 w-4" />
                    Back to Site Settings
                </Link>
            </template>
        </PageHeader>
        <!-- <template #header>
            <div class="flex items-center justify-between py-4">
                <div class="flex items-center gap-4">
                    <Link
                        href="/admin/sitesettings"
                        class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Settings
                    </Link>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Site Settings</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Update your website configuration and branding</p>
                    </div>
                </div>
            </div>
        </template> -->

        <form @submit.prevent="handleSubmit" class="mx-auto max-w-4xl space-y-6">
            <!-- General Info -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold text-gray-900 dark:text-white">
                    <FileText class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    General Information
                </h2>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="space-y-4 lg:col-span-2">
                        <div>
                            <label for="site_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300"
                                >Site Title <span class="text-red-500">*</span></label
                            >
                            <input
                                id="site_title"
                                v-model="form.site_title"
                                type="text"
                                required
                                placeholder="Municipality of Camarines Sur"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                            <div v-if="form.errors.site_title" class="mt-1 text-sm text-red-600">{{ form.errors.site_title }}</div>
                        </div>

                        <div>
                            <label for="site_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Site Description</label>
                            <textarea
                                id="site_description"
                                v-model="form.site_description"
                                rows="3"
                                placeholder="Official website of the municipality"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            ></textarea>
                            <div v-if="form.errors.site_description" class="mt-1 text-sm text-red-600">{{ form.errors.site_description }}</div>
                        </div>

                        <div>
                            <label for="site_keywords" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Site Keywords</label>
                            <input
                                id="site_keywords"
                                v-model="form.site_keywords"
                                type="text"
                                placeholder="municipality, government, local"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                            <div v-if="form.errors.site_keywords" class="mt-1 text-sm text-red-600">{{ form.errors.site_keywords }}</div>
                        </div>
                    </div>
                    <div class="lg:col-span-1">
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Logo</label>
                        <PhotoInput v-model="form.logo" class="h-52" />
                        <div v-if="form.errors.logo" class="mt-1 text-sm text-red-600">{{ form.errors.logo }}</div>
                    </div>
                </div>
            </div>

            <!-- Banner Images -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold text-gray-900 dark:text-white">
                    <ImageIcon class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    Banner Images
                </h2>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Banner Image 1</label>
                        <PhotoInput v-model="form.banner_image_1" />
                        <div v-if="form.errors.banner_image_1" class="mt-1 text-sm text-red-600">{{ form.errors.banner_image_1 }}</div>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Banner Image 2</label>
                        <PhotoInput v-model="form.banner_image_2" />
                        <div v-if="form.errors.banner_image_2" class="mt-1 text-sm text-red-600">{{ form.errors.banner_image_2 }}</div>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Banner Image 3</label>
                        <PhotoInput v-model="form.banner_image_3" />
                        <div v-if="form.errors.banner_image_3" class="mt-1 text-sm text-red-600">{{ form.errors.banner_image_3 }}</div>
                    </div>
                </div>
            </div>

            <!-- Banner Content -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold text-gray-900 dark:text-white">
                    <FileText class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    Banner Content
                </h2>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <!-- Slide 1 -->
                    <div class="space-y-4">
                        <h3 class="font-medium text-gray-900 dark:text-white">Slide 1</h3>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                            <input
                                v-model="form.banner_slide_1_title"
                                type="text"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Subtitle</label>
                            <input
                                v-model="form.banner_slide_1_subtitle"
                                type="text"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="space-y-4">
                        <h3 class="font-medium text-gray-900 dark:text-white">Slide 2</h3>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                            <input
                                v-model="form.banner_slide_2_title"
                                type="text"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Subtitle</label>
                            <input
                                v-model="form.banner_slide_2_subtitle"
                                type="text"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="space-y-4">
                        <h3 class="font-medium text-gray-900 dark:text-white">Slide 3</h3>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Title</label>
                            <input
                                v-model="form.banner_slide_3_title"
                                type="text"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Subtitle</label>
                            <input
                                v-model="form.banner_slide_3_subtitle"
                                type="text"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Masthead Content -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold text-gray-900 dark:text-white">
                    <Globe class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    Masthead Content
                </h2>

                <div class="space-y-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Agency Name</label>
                        <input
                            v-model="form.agency_name"
                            type="text"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Agency Tagline</label>
                        <input
                            v-model="form.agency_tagline"
                            type="text"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold text-gray-900 dark:text-white">
                    <FileText class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    Content Area
                </h2>

                <div class="space-y-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Mission</label>
                        <textarea
                            v-model="form.mission"
                            rows="3"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Vision</label>
                        <textarea
                            v-model="form.vision"
                            rows="3"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        ></textarea>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold text-gray-900 dark:text-white">
                    <Mail class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                    Contact Information
                </h2>

                <div class="space-y-4">
                    <div>
                        <label for="contact_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Contact Email</label>
                        <input
                            id="contact_email"
                            v-model="form.contact_email"
                            type="email"
                            placeholder="info@municipality.gov.ph"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                        <div v-if="form.errors.contact_email" class="mt-1 text-sm text-red-600">{{ form.errors.contact_email }}</div>
                    </div>

                    <div>
                        <label for="contact_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Contact Phone</label>
                        <input
                            id="contact_phone"
                            v-model="form.contact_phone"
                            type="tel"
                            placeholder="+63 123 456 7890"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                        <div v-if="form.errors.contact_phone" class="mt-1 text-sm text-red-600">{{ form.errors.contact_phone }}</div>
                    </div>

                    <div>
                        <label for="contact_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Contact Address</label>
                        <textarea
                            id="contact_address"
                            v-model="form.contact_address"
                            rows="3"
                            placeholder="Municipal Hall, Main Street, City"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        ></textarea>
                        <div v-if="form.errors.contact_address" class="mt-1 text-sm text-red-600">{{ form.errors.contact_address }}</div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="mx-auto flex max-w-4xl justify-end gap-3">
                <Link
                    href="/admin/sitesettings"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-6 py-3 text-gray-700 transition-all hover:bg-gray-50 hover:shadow-lg dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    Cancel
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-white transition-all hover:bg-blue-700 hover:shadow-lg disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                >
                    <Save class="h-4 w-4" />
                    {{ form.processing ? 'Saving...' : 'Save Settings' }}
                </button>
            </div>
        </form>
    </AppLayout>
</template>
