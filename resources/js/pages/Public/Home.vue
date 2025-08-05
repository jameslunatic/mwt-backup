<script setup lang="ts">
import { defineProps } from 'vue';
import { usePage } from '@inertiajs/vue3';

import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import Banner from './sections/Banner.vue';
import ContentArea from './sections/ContentArea.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';

const { settings } = defineProps<{
  settings: Record<string, any>;
}>();

const page = usePage();
const events = page.props.events;
</script>

<template>
  <TopBar />

  <MastHead 
    :siteTitle="settings.site_title || ''"
    :siteTitleSmall="settings.site_title_small || ''"
    :siteTitleSmallBottom="settings.site_title_small_bottom || ''"
  />

  <Banner 
    :bannerImage1="settings.banner_image_1 || ''" 
    :bannerImage2="settings.banner_image_2 || ''" 
    :bannerImage3="settings.banner_image_3 || ''" 
  />

  <ContentArea :events="events" />

  <AgencyFooter />
  <StandardFooter />
</template>
