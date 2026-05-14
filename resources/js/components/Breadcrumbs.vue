<script setup lang="ts">
import { Breadcrumb, BreadcrumbItem, BreadcrumbLink, BreadcrumbList, BreadcrumbPage, BreadcrumbSeparator } from '@/components/ui/breadcrumb';
import { Link } from '@inertiajs/vue3';

interface BreadcrumbItemType {
    title: string;
    href?: string;
}

const props = defineProps<{
    breadcrumbs: BreadcrumbItemType[];
}>();

const truncateBreadcrumbLabel = (label: string, maxLength = 32): string => {
    if (label.length <= maxLength) {
        return label;
    }

    const half = Math.floor((maxLength - 1) / 2);
    return `${label.slice(0, half)}…${label.slice(label.length - half)}`;
};
</script>

<template>
    <Breadcrumb class="min-w-0">
        <BreadcrumbList>
            <template v-for="(item, index) in props.breadcrumbs" :key="index">
                <BreadcrumbItem class="min-w-0">
                    <template v-if="index === props.breadcrumbs.length - 1">
                        <BreadcrumbPage class="truncate-text max-w-full" :title="item.title">
                            {{ truncateBreadcrumbLabel(item.title) }}
                        </BreadcrumbPage>
                    </template>
                    <template v-else>
                        <BreadcrumbLink as-child>
                            <Link :href="item.href ?? '#'" class="truncate-text max-w-full" :title="item.title">
                                {{ truncateBreadcrumbLabel(item.title) }}
                            </Link>
                        </BreadcrumbLink>
                    </template>
                </BreadcrumbItem>
                <BreadcrumbSeparator v-if="index !== props.breadcrumbs.length - 1" />
            </template>
        </BreadcrumbList>
    </Breadcrumb>
</template>
