import { Head, usePage } from '@inertiajs/vue3';
import type { AppPageProps } from '@/types';

export type SeoData = {
    title?: string;
    description?: string;
    keywords?: string;
    ogTitle?: string;
    ogDescription?: string;
    ogImage?: string;
    ogUrl?: string;
    canonical?: string;
    schema?: Record<string, unknown>;
};

export function useSeo(data: SeoData) {
    const page = usePage<AppPageProps>();
    const appName = 'Agência de Desenvolvimento Web';
    const baseUrl = typeof window !== 'undefined' ? window.location.origin : '';

    const title = data.title ? `${data.title} - ${appName}` : appName;
    const description = data.description || 'Agência especializada em desenvolvimento web';
    const canonical = data.canonical || page.url;

    // Schema JSON-LD básico
    const organizationSchema = {
        '@context': 'https://schema.org',
        '@type': 'Organization',
        name: appName,
        url: baseUrl,
    };

    const breadcrumbSchema = {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
            {
                '@type': 'ListItem',
                position: 1,
                name: 'Home',
                item: baseUrl,
            },
        ],
    };

    return {
        Head,
        title,
        description,
        canonical,
        ogTitle: data.ogTitle || title,
        ogDescription: data.ogDescription || description,
        ogImage: data.ogImage || `${baseUrl}/og-image.jpg`,
        ogUrl: data.ogUrl || `${baseUrl}${canonical}`,
        schema: data.schema || organizationSchema,
        breadcrumbSchema,
    };
}

