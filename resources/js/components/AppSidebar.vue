<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import {
    BookOpen,
    Briefcase,
    Building,
    Calendar,
    Download,
    FileArchive,
    FileText,
    LayoutGrid,
    Settings,
    Shield,
    Trophy,
    User,
    Users,
} from 'lucide-vue-next';
import { computed } from 'vue';
import AppLogo from './AppLogo.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);

// Define admin navigation items
const adminNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: '/admin',
        icon: LayoutGrid,
    },
    {
        title: 'News',
        href: '/admin/news',
        icon: FileText,
    },
    {
        title: 'Events',
        href: '/admin/events',
        icon: Calendar,
    },
    // {
    //     title: 'Gallery',
    //     href: '/admin/gallery',
    //     icon: Image,
    // },
    {
        title: 'Awards',
        href: '/admin/awards',
        icon: Trophy,
    },
    {
        title: 'Officials',
        href: '/admin/officials',
        icon: Users,
    },
    {
        title: 'Departments',
        href: '/admin/departments',
        icon: Building,
    },
    {
        title: 'Bids',
        href: '/admin/bids',
        icon: Briefcase,
    },
    {
        title: 'Transparency Docs',
        href: '/admin/transparencydocs',
        icon: Shield,
    },
    {
        title: 'AO & EO',
        href: '/admin/orders',
        icon: FileArchive,
    },
    {
        title: 'Downloads',
        href: '/admin/downloads',
        icon: Download,
    },
    {
        title: 'Barangays',
        href: '/admin/barangays',
        icon: Building,
    },

    {
        title: 'NGA Pages',
        href: '/admin/pages',
        icon: BookOpen,
    },
    {
        title: 'Site Settings',
        href: '/admin/sitesettings',
        icon: Settings,
    },
    {
        title: 'User Management',
        href: '/admin/users',
        icon: User,
    },
    // {
    //     title: 'Media Manager',
    //     href: '/admin/media',
    //     icon: Camera,
    // },
];

// Define editor navigation items
const editorNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: '/admin',
        icon: LayoutGrid,
    },
    {
        title: 'News',
        href: '/admin/news',
        icon: FileText,
    },
    {
        title: 'Events',
        href: '/admin/events',
        icon: Calendar,
    },
    // {
    //     title: 'Gallery',
    //     href: '/admin/gallery',
    //     icon: Image,
    // },
    {
        title: 'Awards',
        href: '/admin/awards',
        icon: Trophy,
    },
    {
        title: 'Officials',
        href: '/admin/officials',
        icon: Users,
    },
    {
        title: 'Departments',
        href: '/admin/departments',
        icon: Building,
    },
    {
        title: 'Transparency Docs',
        href: '/admin/transparencydocs',
        icon: Shield,
    },
    {
        title: 'AO & EO',
        href: '/admin/orders',
        icon: FileArchive,
    },
    {
        title: 'Downloads',
        href: '/admin/downloads',
        icon: Download,
    },
    {
        title: 'Barangays',
        href: '/admin/barangays',
        icon: Building,
    },
    {
        title: 'Pages',
        href: '/admin/pages',
        icon: BookOpen,
    },
    // {
    //     title: 'Media Manager',
    //     href: '/admin/media',
    //     icon: Camera,
    // },
];

// Get navigation items based on user role
const mainNavItems = computed(() => {
    if (!user.value) return [];

    if (user.value.role === 'admin') {
        return adminNavItems;
    } else if (user.value.role === 'editor') {
        return editorNavItems;
    }

    // Default return empty array for other roles
    return [];
});

const footerNavItems: NavItem[] = [];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link href="/admin">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
