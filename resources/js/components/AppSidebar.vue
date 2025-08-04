<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import {
    BookOpen,
    Briefcase,
    Building,
    Calendar,
    Camera,
    Download,
    FileText,
    Folder,
    Image,
    LayoutGrid,
    Settings,
    Shield,
    User,
    Users,
} from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';

const mainNavItems: NavItem[] = [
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
    {
        title: 'Gallery',
        href: '/admin/gallery',
        icon: Image,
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
        title: 'Downloads',
        href: '/admin/downloads',
        icon: Download,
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
    {
        title: 'Pages',
        href: '/admin/pages',
        icon: BookOpen,
    },
    {
        title: 'Media Manager',
        href: '/admin/media',
        icon: Camera,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Github Repo',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: Folder,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="route('admin.dashboard')">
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
