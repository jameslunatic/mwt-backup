<script setup lang="ts">
import PublicLayout from './PublicLayout.vue';
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import Banner from './sections/Banner.vue';
import ContentArea from './sections/ContentArea.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import { usePage } from '@inertiajs/vue3';
import BackToTop from './sections/BackToTop.vue';

const page = usePage();
const events = page.props.events;
</script>

<template>
        <TopBar/>
        <MastHead/>
        <Banner/>
        <ContentArea :events="events"/>
        <AgencyFooter/>
        <StandardFooter/>
        <BackToTop/>
</template>