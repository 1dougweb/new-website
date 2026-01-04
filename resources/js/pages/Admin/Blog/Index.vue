<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Badge } from '@/components/ui/badge';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Search, Plus, Edit, Trash2, Eye, Calendar } from 'lucide-vue-next';
import { ref } from 'vue';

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
    };
}

const props = defineProps<Props>();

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

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');

const handleSearch = () => {
    router.get('/admin/blog', {
        search: search.value || undefined,
        status: status.value || undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const handleDelete = (postId: number) => {
    if (confirm('Tem certeza que deseja deletar este post?')) {
        router.delete(`/admin/blog/${postId}`, {
            preserveScroll: true,
        });
    }
};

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
            <Card>
                <CardHeader>
                    <CardTitle>Filtros</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <div class="relative">
                                <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-400" />
                                <Input
                                    v-model="search"
                                    placeholder="Buscar posts..."
                                    class="pl-10"
                                    @keyup.enter="handleSearch"
                                />
                            </div>
                        </div>
                        <select
                            v-model="status"
                            class="h-9 rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs"
                            @change="handleSearch"
                        >
                            <option value="">Todos os status</option>
                            <option value="published">Publicado</option>
                            <option value="draft">Rascunho</option>
                            <option value="archived">Arquivado</option>
                        </select>
                        <Button @click="handleSearch">Buscar</Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Posts Table -->
            <Card>
                <CardContent class="p-0">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="border-b bg-neutral-50 dark:bg-neutral-900">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500">
                                        Título
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500">
                                        Categorias
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500">
                                        Publicado em
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-neutral-500">
                                        Tempo de leitura
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-neutral-500">
                                        Ações
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                                <tr
                                    v-for="post in posts.data"
                                    :key="post.id"
                                    class="hover:bg-neutral-50 dark:hover:bg-neutral-900"
                                >
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-neutral-900 dark:text-neutral-100">
                                            {{ post.title }}
                                        </div>
                                        <div class="text-sm text-neutral-500">
                                            por {{ post.user.name }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <Badge :variant="getStatusBadgeVariant(post.status)">
                                            {{ getStatusLabel(post.status) }}
                                        </Badge>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap gap-1">
                                            <Badge
                                                v-for="category in post.categories"
                                                :key="category.slug"
                                                variant="outline"
                                                class="text-xs"
                                            >
                                                {{ category.name }}
                                            </Badge>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-neutral-500">
                                        <div v-if="post.published_at" class="flex items-center gap-1">
                                            <Calendar class="h-4 w-4" />
                                            {{ new Date(post.published_at).toLocaleDateString('pt-BR') }}
                                        </div>
                                        <span v-else class="text-neutral-400">Não publicado</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-neutral-500">
                                        {{ post.reading_time ? `${post.reading_time} min` : '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <Button
                                                v-if="post.status === 'published'"
                                                variant="ghost"
                                                size="sm"
                                                as-child
                                            >
                                                <Link :href="`/blog/${post.slug}`" target="_blank">
                                                    <Eye class="h-4 w-4" />
                                                </Link>
                                            </Button>
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                as-child
                                            >
                                                <Link :href="`/admin/blog/${post.id}/edit`">
                                                    <Edit class="h-4 w-4" />
                                                </Link>
                                            </Button>
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                @click="handleDelete(post.id)"
                                            >
                                                <Trash2 class="h-4 w-4 text-destructive" />
                                            </Button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="posts.links.length > 3" class="border-t p-4">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-neutral-500">
                                Mostrando {{ posts.meta.from }} a {{ posts.meta.to }} de {{ posts.meta.total }} posts
                            </div>
                            <div class="flex gap-2">
                                <Button
                                    v-for="link in posts.links"
                                    :key="link.label"
                                    variant="outline"
                                    size="sm"
                                    :disabled="!link.url"
                                    @click="link.url && router.visit(link.url)"
                                    v-html="link.label"
                                />
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>

