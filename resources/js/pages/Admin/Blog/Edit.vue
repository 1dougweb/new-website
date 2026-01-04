<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import PostForm from '@/components/Admin/Blog/PostForm.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';

interface Category {
    id: number;
    name: string;
    slug: string;
}

interface Tag {
    id: number;
    name: string;
    slug: string;
}

interface Post {
    id?: number;
    title: string;
    slug: string;
    excerpt: string | null;
    content: string;
    featured_image: string | null;
    published_at: string | null;
    status: string;
    categories?: Category[];
    tags?: Tag[];
    reading_time: number | null;
    meta_title?: string | null;
    meta_description?: string | null;
    og_title?: string | null;
    og_description?: string | null;
    og_image?: string | null;
    schema_json?: any;
    canonical_url?: string | null;
}

interface Props {
    post?: Post;
    categories: Category[];
    tags: Tag[];
    isEdit?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isEdit: true,
});

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Blog',
        href: '/admin/blog',
    },
    {
        title: props.post?.title || 'Editar Post',
        href: props.post?.id ? `/admin/blog/${props.post.id}/edit` : '/admin/blog',
    },
];
</script>

<template>
    <Head :title="`Editar Post - ${post?.title || 'Blog'}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div>
                <h1 class="text-2xl font-bold">Editar Post</h1>
                <p class="text-sm text-neutral-600 dark:text-neutral-400">
                    Edite as informações do post
                </p>
            </div>

            <PostForm v-if="post" :post="post" :categories="categories" :tags="tags" :is-edit="isEdit" />
        </div>
    </AppLayout>
</template>

