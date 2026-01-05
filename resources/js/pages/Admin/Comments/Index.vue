<script setup lang="ts">
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import {
    CheckCircle2,
    XCircle,
    AlertTriangle,
    Trash2,
    Edit,
} from 'lucide-vue-next';
import DataTable from '@/components/Admin/DataTable.vue';
import FilterComments from '@/components/Admin/Filters/FilterComments.vue';
import type { TableColumn, TableAction } from '@/types/table';
import { useToast } from '@/composables/useToast';
import { h } from 'vue';

interface User {
    id: number;
    name: string;
}

interface Post {
    id: number;
    title: string;
}

interface Comment {
    id: number;
    content: string;
    status: 'pending' | 'approved' | 'rejected' | 'spam';
    created_at: string;
    user: User | null;
    name: string | null;
    email: string | null;
    post: Post;
}

interface Props {
    comments: {
        data: Comment[];
        links: any;
        meta: any;
    };
    posts: Post[];
    filters: {
        status?: string;
        post_id?: string;
        search?: string;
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
        title: 'Comentários',
        href: '/admin/comments',
    },
];

const statusBadgeVariant = (status: string) => {
    switch (status) {
        case 'approved':
            return 'default';
        case 'pending':
            return 'secondary';
        case 'rejected':
            return 'destructive';
        case 'spam':
            return 'outline';
        default:
            return 'secondary';
    }
};

const statusLabel = (status: string) => {
    switch (status) {
        case 'approved':
            return 'Aprovado';
        case 'pending':
            return 'Pendente';
        case 'rejected':
            return 'Rejeitado';
        case 'spam':
            return 'Spam';
        default:
            return status;
    }
};

const approveComment = (comment: Comment) => {
    router.put(`/admin/comments/${comment.id}/approve`, {}, {
        preserveScroll: true,
        onSuccess: () => {
            success('Comentário aprovado com sucesso');
            router.reload({ only: ['comments'] });
        },
        onError: () => {
            error('Erro ao aprovar comentário');
        },
    });
};

const rejectComment = (comment: Comment) => {
    router.put(`/admin/comments/${comment.id}/reject`, {}, {
        preserveScroll: true,
        onSuccess: () => {
            success('Comentário rejeitado');
            router.reload({ only: ['comments'] });
        },
        onError: () => {
            error('Erro ao rejeitar comentário');
        },
    });
};

const markAsSpam = (comment: Comment) => {
    router.put(`/admin/comments/${comment.id}/spam`, {}, {
        preserveScroll: true,
        onSuccess: () => {
            success('Comentário marcado como spam');
            router.reload({ only: ['comments'] });
        },
        onError: () => {
            error('Erro ao marcar comentário como spam');
        },
    });
};

const deleteComment = (comment: Comment) => {
    if (confirm('Tem certeza que deseja excluir este comentário?')) {
        router.delete(`/admin/comments/${comment.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                success('Comentário excluído com sucesso');
                router.reload({ only: ['comments'] });
            },
            onError: () => {
                error('Erro ao excluir comentário');
            },
        });
    }
};

const columns: TableColumn[] = [
    {
        key: 'content',
        label: 'Comentário',
        sortable: true,
        render: (value, row: Comment) => {
            return h('div', [
                h('div', { class: 'font-medium' }, row.content.substring(0, 100) + (row.content.length > 100 ? '...' : '')),
                h('div', { class: 'text-sm text-muted-foreground mt-1' },
                    `por ${row.user?.name || row.name || 'Anônimo'} - ${row.post.title}`,
                ),
            ]);
        },
    },
    {
        key: 'status',
        label: 'Status',
        sortable: true,
        render: (value) => {
            return h(Badge, {
                variant: statusBadgeVariant(value as string),
            }, () => statusLabel(value as string));
        },
    },
    {
        key: 'created_at',
        label: 'Data',
        sortable: true,
        render: (value) => {
            return new Date(value as string).toLocaleDateString('pt-BR');
        },
    },
];

const actions: TableAction[] = [
    {
        label: 'Aprovar',
        icon: CheckCircle2,
        variant: 'ghost',
        onClick: (row: Comment) => approveComment(row),
        show: (row: Comment) => row.status !== 'approved',
    },
    {
        label: 'Rejeitar',
        icon: XCircle,
        variant: 'ghost',
        onClick: (row: Comment) => rejectComment(row),
        show: (row: Comment) => row.status !== 'rejected',
    },
    {
        label: 'Marcar como Spam',
        icon: AlertTriangle,
        variant: 'ghost',
        onClick: (row: Comment) => markAsSpam(row),
        show: (row: Comment) => row.status !== 'spam',
    },
    {
        label: 'Excluir',
        icon: Trash2,
        variant: 'destructive',
        onClick: (row: Comment) => deleteComment(row),
    },
];
</script>

<template>
    <Head title="Comentários - Gerenciamento" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold">Comentários</h1>
                    <p class="text-sm text-neutral-600 dark:text-neutral-400">
                        Gerencie os comentários do blog
                    </p>
                </div>
            </div>

            <!-- Filters -->
            <FilterComments :filters="filters" :posts="posts" />

            <!-- Comments Table -->
            <DataTable
                :data="comments.data"
                :columns="columns"
                :actions="actions"
                :pagination="comments.meta"
                :links="comments.links"
            />
        </div>
    </AppLayout>
</template>
