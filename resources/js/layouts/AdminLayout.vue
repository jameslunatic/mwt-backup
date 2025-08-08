<template>
  <AppSidebarLayout :breadcrumbs="breadcrumbs">
    <template #header>
      <div class="flex items-center justify-between w-full">
        <div v-if="$slots.breadcrumb" class="flex-1">
          <slot name="breadcrumb" />
        </div>
        <div v-else-if="breadcrumbs && breadcrumbs.length > 0" class="flex-1">
          <Breadcrumbs :breadcrumbs="breadcrumbs" />
        </div>
        <div class="flex items-center">
          <UserMenu />
        </div>
      </div>
    </template>
    
    <div class="flex flex-col min-h-[calc(100vh-8rem)]">
      <div class="flex-1">
        <slot />
      </div>
      
      <!-- Pagination -->
      <div v-if="pagination && pagination.total > pagination.per_page" class="mt-8">
        <Pagination :pagination="pagination" />
      </div>
    </div>
  </AppSidebarLayout>
</template>

<script>
import { defineComponent, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import UserMenu from '@/components/UserMenu.vue';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import Pagination from '@/components/Pagination.vue';

export default defineComponent({
  name: 'AdminLayout',
  components: {
    AppSidebarLayout,
    UserMenu,
    Breadcrumbs,
    Pagination,
  },
  props: {
    breadcrumbs: {
      type: Array,
      default: () => [],
    },
    pagination: {
      type: Object,
      default: null,
    },
  },
  setup() {
    const page = usePage();
    
    // Auto-generate breadcrumbs from the current route if not provided
    const autoBreadcrumbs = computed(() => {
      const path = page.url.split('/').filter(Boolean);
      const breadcrumbs = [];
      let url = '';
      
      path.forEach((segment, index) => {
        url += `/${segment}`;
        breadcrumbs.push({
          title: segment.charAt(0).toUpperCase() + segment.slice(1).replace(/-/g, ' '),
          href: url,
        });
      });
      
      return breadcrumbs;
    });
    
    return {
      autoBreadcrumbs,
    };
  },
  computed: {
    // Use provided breadcrumbs or auto-generate them
    resolvedBreadcrumbs() {
      return this.breadcrumbs.length > 0 ? this.breadcrumbs : this.autoBreadcrumbs;
    },
  },
});
</script>
