<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Badge } from '@/components/ui/badge';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Plus, Edit, Trash2, Tag as TagIcon, Search } from 'lucide-vue-next';
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';

interface Tag {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    posts_count?: number;
}

interface Props {
    tags?: {
        data: Tag[];
        links: any;
        meta?: {
            total?: number;
            from?: number;
            to?: number;
        };
    };
    filters?: {
        search?: string;
    };
}

const props = withDefaults(defineProps<Props>(), {
    tags: () => ({
        data: [],
        links: [],
        meta: {
            total: 0,
            from: 0,
            to: 0,
        },
    }),
    filters: () => ({}),
});

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Tags',
        href: '/admin/tags',
    },
];

const showCreateModal = ref(false);
const editingTag = ref<Tag | null>(null);
const search = ref(props.filters?.search || '');

const form = useForm({
    name: '',
    slug: '',
    description: '',
});

const openCreateModal = () => {
    editingTag.value = null;
    form.reset();
    form.clearErrors();
    showCreateModal.value = true;
};

const openEditModal = (tag: Tag) => {
    editingTag.value = tag;
    form.name = tag.name;
    form.slug = tag.slug;
    form.description = tag.description || '';
    form.clearErrors();
    showCreateModal.value = true;
};

const closeModal = () => {
    showCreateModal.value = false;
    editingTag.value = null;
    form.reset();
    form.clearErrors();
};

const submit = () => {
    if (editingTag.value) {
        form.put(`/admin/tags/${editingTag.value.id}`, {
            onSuccess: () => {
                closeModal();
            },
        });
    } else {
        form.post('/admin/tags', {
            onSuccess: () => {
                closeModal();
            },
        });
    }
};

const handleDelete = (tag: Tag) => {
    if (confirm(`Tem certeza que deseja deletar a tag "${tag.name}"?`)) {
        router.delete(`/admin/tags/${tag.id}`, {
            preserveScroll: true,
        });
    }
};

const handleSearch = () => {
    router.get('/admin/tags', {
        search: search.value || undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Tags - Gerenciamento" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold">Tags</h1>
                    <p class="text-sm text-neutral-600 dark:text-neutral-400">
                        Gerencie as tags do blog
                    </p>
                </div>
                <Button @click="openCreateModal">
                    <Plus class="h-4 w-4" />
                    Nova Tag
                </Button>
            </div>

            <!-- Search -->
            <Card>
                <CardHeader>
                    <CardTitle>Buscar</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex gap-4">
                        <div class="relative flex-1">
                            <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-400" />
                            <Input
                                v-model="search"
                                placeholder="Buscar tags..."
                                class="pl-10"
                                @keyup.enter="handleSearch"
                            />
                        </div>
                        <Button @click="handleSearch">Buscar</Button>
                    </div>
                </CardContent>
            </Card>

            <!-- Tags List -->
            <Card>
                <CardHeader>
                    <CardTitle>Tags</CardTitle>
                    <CardDescription>
                        {{ tags?.meta?.total || 0 }} tag(s) cadastrada(s)
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-2">
                        <template v-if="tags?.data && tags.data.length > 0">
                            <div
                                v-for="tag in tags.data"
                                :key="tag.id"
                                class="flex items-center justify-between rounded-md p-3 hover:bg-neutral-50 dark:hover:bg-neutral-900"
                            >
                                <div class="flex items-center gap-3">
                                    <TagIcon class="h-5 w-5 text-neutral-500" />
                                    <div>
                                        <div class="font-medium">{{ tag.name }}</div>
                                        <div v-if="tag.description" class="text-sm text-neutral-500">
                                            {{ tag.description }}
                                        </div>
                                    </div>
                                    <Badge variant="outline" class="text-xs">
                                        {{ tag.posts_count || 0 }} post(s)
                                    </Badge>
                                </div>
                                <div class="flex items-center gap-2">
                                    <Button variant="ghost" size="sm" @click="openEditModal(tag)">
                                        <Edit class="h-4 w-4" />
                                    </Button>
                                    <Button variant="ghost" size="sm" @click="handleDelete(tag)">
                                        <Trash2 class="h-4 w-4 text-destructive" />
                                    </Button>
                                </div>
                            </div>
                        </template>
                        <p v-else class="text-sm text-neutral-500 p-4 text-center">
                            Nenhuma tag encontrada. Crie uma nova tag para começar.
                        </p>
                    </div>

                    <!-- Pagination -->
                    <div v-if="tags?.links && tags.links.length > 3" class="border-t mt-4 pt-4">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-neutral-500">
                                Mostrando {{ tags.meta?.from || 0 }} a {{ tags.meta?.to || 0 }} de {{ tags.meta?.total || 0 }} tags
                            </div>
                            <div class="flex gap-2">
                                <Button
                                    v-for="link in tags.links"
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

            <!-- Create/Edit Modal -->
            <Dialog :open="showCreateModal" @update:open="(val) => !val && closeModal()">
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>
                            {{ editingTag ? 'Editar Tag' : 'Nova Tag' }}
                        </DialogTitle>
                        <DialogDescription>
                            {{ editingTag ? 'Atualize as informações da tag' : 'Preencha os dados para criar uma nova tag' }}
                        </DialogDescription>
                    </DialogHeader>

                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <Label for="name" class="mb-2 block">Nome *</Label>
                            <Input
                                id="name"
                                v-model="form.name"
                                placeholder="Nome da tag"
                                required
                            />
                            <p v-if="form.errors.name" class="mt-1 text-sm text-destructive">
                                {{ form.errors.name }}
                            </p>
                        </div>

                        <div>
                            <Label for="slug" class="mb-2 block">Slug</Label>
                            <Input
                                id="slug"
                                v-model="form.slug"
                                placeholder="url-amigavel"
                            />
                            <p class="mt-1 text-xs text-neutral-500">
                                Deixe em branco para gerar automaticamente
                            </p>
                            <p v-if="form.errors.slug" class="mt-1 text-sm text-destructive">
                                {{ form.errors.slug }}
                            </p>
                        </div>

                        <div>
                            <Label for="description" class="mb-2 block">Descrição</Label>
                            <textarea
                                id="description"
                                v-model="form.description"
                                rows="3"
                                class="flex min-h-[60px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50"
                                placeholder="Descrição da tag"
                            />
                            <p v-if="form.errors.description" class="mt-1 text-sm text-destructive">
                                {{ form.errors.description }}
                            </p>
                        </div>

                        <div class="flex justify-end gap-2">
                            <Button type="button" variant="outline" @click="closeModal">
                                Cancelar
                            </Button>
                            <Button type="submit" :disabled="form.processing">
                                {{ form.processing ? 'Salvando...' : (editingTag ? 'Atualizar' : 'Criar') }}
                            </Button>
                        </div>
                    </form>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>

