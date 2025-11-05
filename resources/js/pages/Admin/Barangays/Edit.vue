<template>
    <AppLayout
        :breadcrumbs="[
            { title: 'Dashboard', href: route('admin.dashboard') },
            { title: 'Barangays', href: route('admin.barangays.index') },
            { title: `Edit ${barangay.name}`, href: route('admin.barangays.edit', barangay.id) },
        ]"
    >
        <PageHeader :title="`Edit Barangay: ${barangay.name}`" subtitle="Update the barangay details">
            <template #actions>
                <Link
                    :href="route('admin.barangays.index')"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                >
                    <Undo2 class="mr-2 -ml-1 h-4 w-4" />
                    Back to Barangays
                </Link>
            </template>
        </PageHeader>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit">
                            <h1 class="pb-6 text-3xl font-bold text-gray-700 dark:text-white">Barangay Details</h1>
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                                    <input
                                        type="text"
                                        id="name"
                                        v-model="form.name"
                                        class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    />
                                    <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
                                </div>

                                <div>
                                    <label for="contact_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300"
                                        >Contact Number</label
                                    >
                                    <input
                                        type="text"
                                        id="contact_number"
                                        v-model="form.contact_number"
                                        class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    />
                                    <div v-if="form.errors.contact_number" class="mt-1 text-sm text-red-600">{{ form.errors.contact_number }}</div>
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                                    <input
                                        type="email"
                                        id="email"
                                        v-model="form.email"
                                        class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    />
                                    <div v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</div>
                                </div>

                                <div>
                                    <label for="population" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Population</label>
                                    <input
                                        type="number"
                                        id="population"
                                        v-model="form.population"
                                        class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    />
                                    <div v-if="form.errors.population" class="mt-1 text-sm text-red-600">{{ form.errors.population }}</div>
                                </div>

                                <div>
                                    <label for="land_area" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Land Area</label>
                                    <input
                                        type="text"
                                        id="land_area"
                                        v-model="form.land_area"
                                        class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    />
                                    <div v-if="form.errors.land_area" class="mt-1 text-sm text-red-600">{{ form.errors.land_area }}</div>
                                </div>

                                <div>
                                    <label for="is_active" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                                    <select
                                        id="is_active"
                                        v-model="form.is_active"
                                        class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    >
                                        <option :value="true">Active</option>
                                        <option :value="false">Inactive</option>
                                    </select>
                                    <div v-if="form.errors.is_active" class="mt-1 text-sm text-red-600">{{ form.errors.is_active }}</div>
                                </div>

                                <div class="md:col-span-2">
                                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Address</label>
                                    <textarea
                                        id="address"
                                        v-model="form.address"
                                        rows="2"
                                        class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    ></textarea>
                                    <div v-if="form.errors.address" class="mt-1 text-sm text-red-600">{{ form.errors.address }}</div>
                                </div>

                                <div class="md:col-span-2">
                                    <label for="map_embed" class="block text-sm font-medium text-gray-700 dark:text-gray-300"
                                        >Google Map Embed Code</label
                                    >
                                    <textarea
                                        id="map_embed"
                                        v-model="form.map_embed"
                                        rows="3"
                                        placeholder="Paste the iframe embed code here (e.g., from Google Maps 'Share' -> 'Embed a map')"
                                        class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                    ></textarea>
                                    <div v-if="form.errors.map_embed" class="mt-1 text-sm text-red-600">{{ form.errors.map_embed }}</div>
                                </div>

                                <div class="md:col-span-2">
                                    <label for="main_image" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                                        >Main Image (Image Path)</label
                                    >
                                    <div class="flex items-center gap-3">
                                        <div v-if="form.mainImagePreview" class="flex-shrink-0">
                                            <img
                                                :src="form.mainImagePreview"
                                                alt="Preview"
                                                class="h-16 w-16 rounded-lg border border-gray-300 object-cover dark:border-gray-600"
                                            />
                                        </div>
                                        <label
                                            for="main_image"
                                            class="inline-flex cursor-pointer items-center rounded-full border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                                        >
                                            {{ form.main_image ? 'Change File' : 'Choose File' }}
                                            <input
                                                id="main_image"
                                                type="file"
                                                @change="(event) => handleMainImageUpload(event)"
                                                accept="image/*"
                                                class="sr-only"
                                            />
                                        </label>
                                        <span v-if="form.mainImageName" class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ form.mainImageName }}
                                        </span>
                                        <span v-else class="text-sm text-gray-400 dark:text-gray-500"> No file chosen </span>
                                    </div>
                                    <div v-if="form.errors.main_image" class="mt-1 text-sm text-red-600">
                                        {{ form.errors.main_image }}
                                    </div>
                                </div>

                                <div class="md:col-span-2">
                                    <label for="description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-white">
                                        Description
                                    </label>
                                    <RichTextEditor v-model="form.description" :compact="true" placeholder="Write your article content here..." />
                                    <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
                                </div>
                            </div>

                            <span class="mx-auto my-10 block h-[1px] w-full max-w-[100%] bg-gray-500 text-center"></span>

                            <h1 class="pb-6 text-3xl font-bold text-gray-700 dark:text-white">Barangay Officials</h1>
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div class="space-y-4">
                                    <h2 class="text-xl font-semibold text-gray-600 dark:text-gray-200">Barangay Captain</h2>
                                    <div>
                                        <label :for="`brgy_captain_name`" class="block text-sm font-medium text-gray-700 dark:text-white">
                                            Name
                                        </label>
                                        <input
                                            type="text"
                                            :id="`brgy_captain_name`"
                                            v-model="form.brgy_captain_name"
                                            class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                        />
                                    </div>
                                    <div>
                                        <label :for="`brgy_captain_file`" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                                            >Profile Picture</label
                                        >
                                        <div class="flex items-center gap-3">
                                            <div v-if="form.brgy_captain_preview" class="flex-shrink-0">
                                                <img
                                                    :src="form.brgy_captain_preview"
                                                    alt="Preview"
                                                    class="h-10 w-10 rounded-full border border-gray-300 object-cover dark:border-gray-600"
                                                />
                                            </div>
                                            <label
                                                :for="`brgy_captain_file`"
                                                class="inline-flex cursor-pointer items-center rounded-full border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                                            >
                                                {{ form.brgy_captain_file ? 'Change File' : 'Choose File' }}
                                                <input
                                                    :id="`brgy_captain_file`"
                                                    type="file"
                                                    @change="(event) => handleOfficialImageUpload('brgy_captain', event)"
                                                    accept="image/*"
                                                    class="sr-only"
                                                />
                                            </label>
                                            <span v-if="form.brgy_captain_fileName" class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ form.brgy_captain_fileName }}
                                            </span>
                                            <span v-else class="text-sm text-gray-400 dark:text-gray-500"> No file chosen </span>
                                        </div>
                                        <div v-if="form.errors.brgy_captain_file" class="mt-1 text-sm text-red-600">
                                            {{ form.errors.brgy_captain_file }}
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <h2 class="text-xl font-semibold text-gray-600 dark:text-gray-200">SK Chairman</h2>
                                    <div>
                                        <label :for="`sk_chairman_name`" class="block text-sm font-medium text-gray-700 dark:text-white">
                                            Name
                                        </label>
                                        <input
                                            type="text"
                                            :id="`sk_chairman_name`"
                                            v-model="form.sk_chairman_name"
                                            class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                        />
                                    </div>
                                    <div>
                                        <label :for="`sk_chairman_file`" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"
                                            >Profile Picture</label
                                        >
                                        <div class="flex items-center gap-3">
                                            <div v-if="form.sk_chairman_preview" class="flex-shrink-0">
                                                <img
                                                    :src="form.sk_chairman_preview"
                                                    alt="Preview"
                                                    class="h-10 w-10 rounded-full border border-gray-300 object-cover dark:border-gray-600"
                                                />
                                            </div>
                                            <label
                                                :for="`sk_chairman_file`"
                                                class="inline-flex cursor-pointer items-center rounded-full border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                                            >
                                                {{ form.sk_chairman_file ? 'Change File' : 'Choose File' }}
                                                <input
                                                    :id="`sk_chairman_file`"
                                                    type="file"
                                                    @change="(event) => handleOfficialImageUpload('sk_chairman', event)"
                                                    accept="image/*"
                                                    class="sr-only"
                                                />
                                            </label>
                                            <span v-if="form.sk_chairman_fileName" class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ form.sk_chairman_fileName }}
                                            </span>
                                            <span v-else class="text-sm text-gray-400 dark:text-gray-500"> No file chosen </span>
                                        </div>
                                        <div v-if="form.errors.sk_chairman_file" class="mt-1 text-sm text-red-600">
                                            {{ form.errors.sk_chairman_file }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div class="rounded-lg border p-4 dark:border-gray-700">
                                    <h2 class="mb-4 text-xl font-semibold text-gray-600 dark:text-gray-200">Barangay Councilors</h2>

                                    <div
                                        v-for="(councilor, index) in form.brgy_councilors"
                                        :key="`brgy-${index}`"
                                        class="relative mb-4 rounded-md border p-3 dark:border-gray-600"
                                    >
                                        <button
                                            type="button"
                                            @click="removeBrgyCouncilor(index)"
                                            class="absolute top-1 right-1 z-10 text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-600"
                                            aria-label="Remove Councilor"
                                        >
                                            <X class="h-4 w-4" />
                                        </button>
                                        <h3 class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Councilor #{{ index + 1 }}</h3>

                                        <div class="grid grid-cols-5 items-start gap-3">
                                            <div class="col-span-3">
                                                <label :for="`brgy_councilor_name_${index}`" class="sr-only"> Name </label>
                                                <input
                                                    type="text"
                                                    :id="`brgy_councilor_name_${index}`"
                                                    v-model="councilor.name"
                                                    placeholder="Councilor Name"
                                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                                />
                                            </div>

                                            <div class="col-span-2 flex items-center justify-end gap-2">
                                                <div v-if="councilor.preview" class="flex-shrink-0">
                                                    <img
                                                        :src="councilor.preview"
                                                        alt="Preview"
                                                        class="h-10 w-10 rounded-full border border-gray-300 object-cover dark:border-gray-600"
                                                    />
                                                </div>
                                                <label
                                                    :for="`brgy_councilor_image_${index}`"
                                                    :class="[
                                                        'inline-flex cursor-pointer items-center rounded-md border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600',
                                                        { 'px-3 py-2': !councilor.file && !councilor.preview },
                                                    ]"
                                                >
                                                    {{ councilor.file || councilor.preview ? 'Change' : 'Choose File' }}
                                                    <input
                                                        :id="`brgy_councilor_image_${index}`"
                                                        type="file"
                                                        @change="(event) => handleBrgyCouncilorImageUpload(index, event)"
                                                        accept="image/*"
                                                        class="sr-only"
                                                    />
                                                </label>
                                            </div>

                                            <div class="col-span-5">
                                                <div v-if="form.errors[`brgy_councilors.${index}.file`]" class="mt-1 text-sm text-red-600">
                                                    {{ form.errors[`brgy_councilors.${index}.file`] }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <button
                                        type="button"
                                        @click="addBrgyCouncilor"
                                        class="mt-4 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                                    >
                                        <Plus class="mr-2 -ml-1 h-4 w-4" />
                                        Add Barangay Councilor
                                    </button>
                                    <div v-if="form.errors.brgy_councilors" class="mt-2 text-sm text-red-600">{{ form.errors.brgy_councilors }}</div>
                                </div>

                                <div class="rounded-lg border p-4 dark:border-gray-700">
                                    <h2 class="mb-4 text-xl font-semibold text-gray-600 dark:text-gray-200">SK Councilors</h2>

                                    <div
                                        v-for="(councilor, index) in form.sk_councilors"
                                        :key="`sk-${index}`"
                                        class="relative mb-4 rounded-md border p-3 dark:border-gray-600"
                                    >
                                        <button
                                            type="button"
                                            @click="removeSkCouncilor(index)"
                                            class="absolute top-1 right-1 z-10 text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-600"
                                            aria-label="Remove Councilor"
                                        >
                                            <X class="h-4 w-4" />
                                        </button>
                                        <h3 class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Councilor #{{ index + 1 }}</h3>

                                        <div class="grid grid-cols-5 items-start gap-3">
                                            <div class="col-span-3">
                                                <label :for="`sk_councilor_name_${index}`" class="sr-only"> Name </label>
                                                <input
                                                    type="text"
                                                    :id="`sk_councilor_name_${index}`"
                                                    v-model="councilor.name"
                                                    placeholder="Councilor Name"
                                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                                                />
                                            </div>

                                            <div class="col-span-2 flex items-center justify-end gap-2">
                                                <div v-if="councilor.preview" class="flex-shrink-0">
                                                    <img
                                                        :src="councilor.preview"
                                                        alt="Preview"
                                                        class="h-10 w-10 rounded-full border border-gray-300 object-cover dark:border-gray-600"
                                                    />
                                                </div>
                                                <label
                                                    :for="`sk_councilor_image_${index}`"
                                                    :class="[
                                                        'inline-flex cursor-pointer items-center rounded-md border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600',
                                                        { 'px-3 py-2': !councilor.file && !councilor.preview },
                                                    ]"
                                                >
                                                    {{ councilor.file || councilor.preview ? 'Change' : 'Choose File' }}
                                                    <input
                                                        :id="`sk_councilor_image_${index}`"
                                                        type="file"
                                                        @change="(event) => handleSkCouncilorImageUpload(index, event)"
                                                        accept="image/*"
                                                        class="sr-only"
                                                    />
                                                </label>
                                            </div>

                                            <div class="col-span-5">
                                                <div v-if="form.errors[`sk_councilors.${index}.file`]" class="mt-1 text-sm text-red-600">
                                                    {{ form.errors[`sk_councilors.${index}.file`] }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <button
                                        type="button"
                                        @click="addSkCouncilor"
                                        class="mt-4 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600"
                                    >
                                        <Plus class="mr-2 -ml-1 h-4 w-4" />
                                        Add SK Councilor
                                    </button>
                                    <div v-if="form.errors.sk_councilors" class="mt-2 text-sm text-red-600">{{ form.errors.sk_councilors }}</div>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center justify-end space-x-3">
                                <Link
                                    :href="route('admin.barangays.index')"
                                    class="inline-flex items-center rounded-md border border-transparent bg-gray-300 px-4 py-2 text-xs font-semibold tracking-widest text-gray-700 uppercase transition duration-150 ease-in-out hover:bg-gray-400 focus:bg-gray-400 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 focus:outline-none active:bg-gray-500"
                                >
                                    Cancel
                                </Link>
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out hover:bg-blue-700 focus:bg-blue-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none active:bg-blue-900"
                                >
                                    {{ form.processing ? 'Updating...' : 'Update Barangay' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import RichTextEditor from '@/components/RichTextEditor.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { Plus, Undo2, X } from 'lucide-vue-next';

// Define the structure for a single councilor
interface Councilor {
    name: string;
    file: File | null;
    preview: string | null;
    original_picture_path?: string | null;
}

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
        map_embed: string;
        image_path: string | null;
        brgy_captain: { name: string; profile_picture: string | null } | null;
        sk_chairman: { name: string; profile_picture: string | null } | null;
        brgy_councilors: { name: string; profile_picture: string | null }[];
        sk_councilors: { name: string; profile_picture: string | null }[];
        is_active: boolean;
    };
    storageUrl: string;
}>();

// --- Helper Functions for Data Initialization ---
const getInitialCouncilors = (councilorArray: any[]): Councilor[] => {
    // Files are never pre-filled, user must re-upload to change.
    // We pre-fill the preview and original path for display/retention.
    return councilorArray.map((c) => ({
        name: c.name,
        file: null,
        preview: c.profile_picture ? props.storageUrl + c.profile_picture : null,
        original_picture_path: c.profile_picture,
    }));
};

const getOfficialPreview = (official: any): string | null => {
    return official?.profile_picture ? props.storageUrl + official.profile_picture : null;
};

// --- Form Initialization ---
const form = useForm({
    // Basic fields
    name: props.barangay.name,
    description: props.barangay.description,
    contact_number: props.barangay.contact_number,
    email: props.barangay.email,
    address: props.barangay.address,
    population: props.barangay.population,
    land_area: props.barangay.land_area,
    map_embed: props.barangay.map_embed,
    is_active: props.barangay.is_active,

    // Main Image
    main_image: null as File | null,
    mainImagePreview: props.barangay.image_path ? props.storageUrl + props.barangay.image_path : null,
    mainImageName: props.barangay.image_path ? props.barangay.image_path.split('/').pop() : '',

    // Barangay Captain
    brgy_captain_name: props.barangay.brgy_captain?.name || '',
    brgy_captain_file: null as File | null,
    brgy_captain_preview: getOfficialPreview(props.barangay.brgy_captain),
    brgy_captain_fileName: props.barangay.brgy_captain?.profile_picture ? props.barangay.brgy_captain.profile_picture.split('/').pop() : '',

    // SK Chairman
    sk_chairman_name: props.barangay.sk_chairman?.name || '',
    sk_chairman_file: null as File | null,
    sk_chairman_preview: getOfficialPreview(props.barangay.sk_chairman),
    sk_chairman_fileName: props.barangay.sk_chairman?.profile_picture ? props.barangay.sk_chairman.profile_picture.split('/').pop() : '',

    // Dynamic arrays for councilors
    brgy_councilors: getInitialCouncilors(props.barangay.brgy_councilors || []) as Councilor[],
    sk_councilors: getInitialCouncilors(props.barangay.sk_councilors || []) as Councilor[],
});

// --- Image Handlers ---

const handleMainImageUpload = (event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0];
    if (file) {
        form.main_image = file;
        form.mainImageName = file.name;
        const reader = new FileReader();
        reader.onload = (e) => {
            form.mainImagePreview = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    } else {
        form.main_image = null;
        // Revert to original name and preview if input is cleared
        form.mainImageName = props.barangay.image_path ? props.barangay.image_path.split('/').pop() : ''; // <--- CHANGE THIS LINE
        form.mainImagePreview = props.barangay.image_path ? props.storageUrl + props.barangay.image_path : null;
    }
};

const handleOfficialImageUpload = (official: 'brgy_captain' | 'sk_chairman', event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0];
    const officialData = official === 'brgy_captain' ? props.barangay.brgy_captain : props.barangay.sk_chairman;

    if (file) {
        const fileKey = `${official}_file` as 'brgy_captain_file' | 'sk_chairman_file';
        const previewKey = `${official}_preview` as 'brgy_captain_preview' | 'sk_chairman_preview';
        const fileNameKey = `${official}_fileName` as 'brgy_captain_fileName' | 'sk_chairman_fileName';

        form[fileKey] = file;
        form[fileNameKey] = file.name;
        const reader = new FileReader();
        reader.onload = (e) => {
            form[previewKey] = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    } else {
        form[`${official}_file` as 'brgy_captain_file' | 'sk_chairman_file'] = null;
        form[`${official}_fileName` as 'brgy_captain_fileName' | 'sk_chairman_fileName'] = officialData?.profile_picture
            ? officialData.profile_picture.split('/').pop()
            : ''; // <--- CHANGE THIS LINE
        form[`${official}_preview` as 'brgy_captain_preview' | 'sk_chairman_preview'] = getOfficialPreview(officialData);
    }
};

const addBrgyCouncilor = () => {
    form.brgy_councilors.push({ name: '', file: null, preview: null, original_picture_path: null });
};

const removeBrgyCouncilor = (index: number) => {
    form.brgy_councilors.splice(index, 1);
    // Note: Deletion of the file on the backend relies on the file not being in the submitted array.
};

const handleBrgyCouncilorImageUpload = (index: number, event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0];
    if (file) {
        form.brgy_councilors[index].file = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            form.brgy_councilors[index].preview = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
};

const addSkCouncilor = () => {
    form.sk_councilors.push({ name: '', file: null, preview: null, original_picture_path: null });
};

const removeSkCouncilor = (index: number) => {
    form.sk_councilors.splice(index, 1);
};

const handleSkCouncilorImageUpload = (index: number, event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0];
    if (file) {
        form.sk_councilors[index].file = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            form.sk_councilors[index].preview = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
};

// --- Form Submission ---

const submit = () => {
    // 1. Prepare JSON objects for Captain and Chairman
    const brgy_captain_data = form.brgy_captain_name
        ? {
              name: form.brgy_captain_name,
              // Pass the EXISTING path to ensure it's not lost if no new file is uploaded
              profile_picture: props.barangay.brgy_captain?.profile_picture || '',
          }
        : null;

    const sk_chairman_data = form.sk_chairman_name
        ? {
              name: form.sk_chairman_name,
              profile_picture: props.barangay.sk_chairman?.profile_picture || '',
          }
        : null;

    // 2. Prepare dynamic councilor arrays for submission
    const brgy_councilors_for_submission = form.brgy_councilors.map((c) => ({
        name: c.name,
        file: c.file,
        // Pass the original path ONLY if no new file is uploaded.
        // The controller uses this to determine if it should keep the old file.
        profile_picture: c.file ? '' : c.original_picture_path,
    }));

    const sk_councilors_for_submission = form.sk_councilors.map((c) => ({
        name: c.name,
        file: c.file,
        profile_picture: c.file ? '' : c.original_picture_path,
    }));

    form.transform((data) => ({
        ...data,
        // Override the simple profile_picture string with the full object
        brgy_captain: brgy_captain_data,
        sk_chairman: sk_chairman_data,

        // Pass the clean array structures
        brgy_councilors: brgy_councilors_for_submission,
        sk_councilors: sk_councilors_for_submission,

        // Pass the file objects
        main_image: data.main_image,
        brgy_captain_file: data.brgy_captain_file,
        sk_chairman_file: data.sk_chairman_file,

        _method: 'put', // CRITICAL for Laravel's update route
    })).post(route('admin.barangays.update', props.barangay.id), {
        forceFormData: true,
        onError: (errors) => {
            console.error('Inertia Form Submission Errors:', errors);
        },
    });
};
</script>
