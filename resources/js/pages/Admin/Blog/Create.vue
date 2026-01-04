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

interface Props {
    categories: Category[];
    tags: Tag[];
}

defineProps<Props>();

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
        title: 'Criar Post',
        href: '/admin/blog/create',
    },
];
</script>

<template>
    <Head title="Criar Post - Blog" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div>
                <h1 class="text-2xl font-bold">Criar Novo Post</h1>
                <p class="text-sm text-neutral-600 dark:text-neutral-400">
                    Adicione um novo post ao blog
                </p>
            </div>

            <PostForm :categories="categories" :tags="tags" />
        </div>
    </AppLayout>
</template>

