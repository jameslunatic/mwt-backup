import { PageProps as BasePageProps } from '@inertiajs/core';

// Export your custom types
export interface Category {
    id: number;
    name: string;
}

export interface Tag {
    id: number;
    name: string;
}

export interface NewsItem {
    id: number;
    title: string;
    excerpt?: string;
    body: string;
    status: 'draft' | 'published' | 'archived';
    created_at: string;
    updated_at: string;
    published_at: string | null;
    image?: string;
    author?: {
        id: number;
        name: string;
    };
    categories?: Category[];
    tags?: Tag[];
}

export interface PaginatedResponse<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
    links: Array<{
        url: string | null;
        label: string;
        active: boolean;
    }>;
    prev_page_url: string | null;
    next_page_url: string | null;
    first_page_url: string;
    last_page_url: string;
    path: string;
}

declare module '@inertiajs/core' {
    interface PageProps extends BasePageProps {
        props: {
            news: PaginatedResponse<NewsItem>;
            categories: Array<{ id: number; name: string }>;
            tags: Array<{ id: number; name: string }>;
            filters: {
                category?: number;
                tag?: number;
                search?: string;
                status?: string;
            };
            [key: string]: any;
        };
        name: string;
        quote?: string;
        auth: {
            user: {
                id: number;
                name: string;
                email: string;
                [key: string]: any;
            };
        };
        ziggy: {
            location: string;
            query: Record<string, any>;
            url: string;
            [key: string]: any;
        };
        sidebarOpen?: boolean;
    }
}
