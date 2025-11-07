<script setup lang="ts">
import TopBar from './sections/TopBar.vue';
import MastHead from './sections/MastHead.vue';
import Banner from './sections/Banner.vue';
import ContentArea from './sections/ContentArea.vue';
import AgencyFooter from './sections/AgencyFooter.vue';
import StandardFooter from './sections/StandardFooter.vue';
import { usePage } from '@inertiajs/vue3';
import BackToTop from './sections/BackToTop.vue';

const page = usePage();
const events = ((page.props as any).events as any[]) || [];
const news = ((page.props as any).news as any[]) || [];
</script>

<template>
    <TopBar/>
    <MastHead/>
    <Banner/>
    <ContentArea :events="events" :news="news"/>
    <AgencyFooter/>
    <StandardFooter/>
    <BackToTop/>
</template>