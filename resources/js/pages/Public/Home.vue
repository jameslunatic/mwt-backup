<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import AgencyFooter from './sections/AgencyFooter.vue';
import BackToTop from './sections/BackToTop.vue';
import Banner from './sections/Banner.vue';
import ContentArea from './sections/ContentArea.vue';
import MastHead from './sections/MastHead.vue';
import StandardFooter from './sections/StandardFooter.vue';
import TopBar from './sections/TopBar.vue';

const page = usePage();
const events = page.props.events;
const news = page.props.news;
const downloads = page.props.downloads;
const orders = page.props.orders;
</script>

<template>
    <TopBar />
    <MastHead />
    <Banner />
    <ContentArea :events="events" :news="news" :downloads="downloads" :orders="orders" />
    <AgencyFooter />
    <StandardFooter />
    <BackToTop />
</template>
