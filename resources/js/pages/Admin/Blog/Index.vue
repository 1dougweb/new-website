<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Plus, Edit, Trash2, Eye, Calendar } from 'lucide-vue-next';
import DataTable from '@/components/Admin/DataTable.vue';
import FilterPosts from '@/components/Admin/Filters/FilterPosts.vue';
import type { TableColumn, TableAction } from '@/types/table';
import { useToast } from '@/composables/useToast';
import { h } from 'vue';

interface Post {
    id: number;
    title: string;
    slug: string;
    status: string;
    published_at: string | null;
    reading_time: number | null;
    user: {
        name: string;
    };
    categories: Array<{ name: string; slug: string }>;
    created_at: string;
}

interface Props {
    posts: {
        data: Post[];
        links: any;
        meta: any;
    };
    filters: {
        search?: string;
        status?: string;
        date_from?: string;
        date_to?: string;
    };
}

const props = defineProps<Props>();

const { success, error } = useToast();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Blog',
        href: '/admin/blog',
    },
];

const getStatusBadgeVariant = (status: string) => {
    switch (status) {
        case 'published':
            return 'default';
        case 'draft':
            return 'secondary';
        case 'archived':
            return 'outline';
        default:
            return 'secondary';
    }
};

const getStatusLabel = (status: string) => {
    switch (status) {
        case 'published':
            return 'Publicado';
        case 'draft':
            return 'Rascunho';
        case 'archived':
            return 'Arquivado';
        default:
            return status;
    }
};

const handleDelete = (post: Post) => {
    if (confirm('Tem certeza que deseja deletar este post?')) {
        router.delete(`/admin/blog/${post.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                success('Post excluído com sucesso');
            },
            onError: () => {
                error('Erro ao excluir post');
            },
        });
    }
};

const columns: TableColumn[] = [
    {
        key: 'title',
        label: 'Título',
        sortable: true,
        render: (value, row: Post) => {
            return h('div', [
                h('div', { class: 'font-medium' }, row.title),
                h('div', { class: 'text-sm text-muted-foreground' }, `por ${row.user.name}`),
            ]);
        },
    },
    {
        key: 'status',
        label: 'Status',
        sortable: true,
        render: (value) => {
            return h(Badge, {
                variant: getStatusBadgeVariant(value as string),
            }, () => getStatusLabel(value as string));
        },
    },
    {
        key: 'categories',
        label: 'Categorias',
        render: (value) => {
            const cats = value as Array<{ name: string; slug: string }>;
            if (!cats || cats.length === 0) return '-';
            return h('div', { class: 'flex flex-wrap gap-1' },
                cats.map((cat) =>
                    h(Badge, { variant: 'outline', class: 'text-xs' }, () => cat.name),
                ),
            );
        },
    },
    {
        key: 'published_at',
        label: 'Publicado em',
        sortable: true,
        render: (value) => {
            if (!value) return h('span', { class: 'text-muted-foreground' }, 'Não publicado');
            return h('div', { class: 'flex items-center gap-1 text-sm' }, [
                h(Calendar, { class: 'size-4' }),
                new Date(value as string).toLocaleDateString('pt-BR'),
            ]);
        },
    },
    {
        key: 'reading_time',
        label: 'Tempo de leitura',
        render: (value) => {
            return value ? `${value} min` : '-';
        },
    },
];

const actions: TableAction[] = [
    {
        label: 'Visualizar',
        icon: Eye,
        variant: 'ghost',
        onClick: (row: Post) => {
            if (row.status === 'published') {
                window.open(`/blog/${row.slug}`, '_blank');
            }
        },
        show: (row: Post) => row.status === 'published',
    },
    {
        label: 'Editar',
        icon: Edit,
        variant: 'ghost',
        onClick: (row: Post) => {
            router.visit(`/admin/blog/${row.id}/edit`);
        },
    },
    {
        label: 'Excluir',
        icon: Trash2,
        variant: 'destructive',
        onClick: (row: Post) => handleDelete(row),
    },
];
</script>

<template>
    <Head title="Blog - Gerenciamento" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold">Posts do Blog</h1>
                    <p class="text-sm text-neutral-600 dark:text-neutral-400">
                        Gerencie seus posts do blog
                    </p>
                </div>
                <Button as-child>
                    <Link href="/admin/blog/create">
                        <Plus class="h-4 w-4" />
                        Novo Post
                    </Link>
                </Button>
            </div>

            <!-- Filters -->
            <FilterPosts :filters="filters" />

            <!-- Posts Table -->
            <DataTable
                :data="posts.data"
                :columns="columns"
                :actions="actions"
                :pagination="posts.meta"
                :links="posts.links"
            />
        </div>
    </AppLayout>
</template>
