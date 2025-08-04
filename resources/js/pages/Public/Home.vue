<script setup lang="ts">
import { defineProps } from 'vue';
import PublicLayout from './PublicLayout.vue';
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import Banner from './sections/Banner.vue';
import ContentArea from './sections/ContentArea.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';

const props = defineProps({
  settings: {
    type: Object,
    default: () => ({})
  }
});
</script>

<template>
        <TopBar/>
        <MastHead 
          :siteTitle="props.settings?.site_title || ''"
          :siteTitleSmall="props.settings?.site_title_small || ''"
          :siteTitleSmallBottom="props.settings?.site_title_small_bottom || ''"
        />
        <Banner 
          :bannerImage1="props.settings?.banner_image_1 || ''" 
          :bannerImage2="props.settings?.banner_image_2 || ''" 
          :bannerImage3="props.settings?.banner_image_3 || ''" 
        />
        <ContentArea/>
        <AgencyFooter/>
        <StandardFooter/>
</template>
