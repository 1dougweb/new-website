<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Plus, Edit, Trash2, Tag as TagIcon } from 'lucide-vue-next';
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import DataTable from '@/components/Admin/DataTable.vue';
import FilterTags from '@/components/Admin/Filters/FilterTags.vue';
import type { TableColumn, TableAction } from '@/types/table';
import { useToast } from '@/composables/useToast';
import { h } from 'vue';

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
            current_page?: number;
            last_page?: number;
            per_page?: number;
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
            current_page: 1,
            last_page: 1,
            per_page: 20,
        },
    }),
    filters: () => ({}),
});

const { success, error } = useToast();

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
                success('Tag atualizada com sucesso');
            },
            onError: () => {
                error('Erro ao atualizar tag');
            },
        });
    } else {
        form.post('/admin/tags', {
            onSuccess: () => {
                closeModal();
                success('Tag criada com sucesso');
            },
            onError: () => {
                error('Erro ao criar tag');
            },
        });
    }
};

const handleDelete = (tag: Tag) => {
    if (confirm(`Tem certeza que deseja deletar a tag "${tag.name}"?`)) {
        router.delete(`/admin/tags/${tag.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                success('Tag excluída com sucesso');
            },
            onError: () => {
                error('Erro ao excluir tag');
            },
        });
    }
};

const columns: TableColumn[] = [
    {
        key: 'name',
        label: 'Nome',
        sortable: true,
        render: (value, row: Tag) => {
            return h('div', { class: 'flex items-center gap-3' }, [
                h(TagIcon, { class: 'size-5 text-muted-foreground' }),
                h('div', [
                    h('div', { class: 'font-medium' }, row.name),
                    row.description
                        ? h('div', { class: 'text-sm text-muted-foreground' }, row.description)
                        : null,
                ]),
            ]);
        },
    },
    {
        key: 'posts_count',
        label: 'Posts',
        sortable: true,
        render: (value) => {
            return h(Badge, { variant: 'outline', class: 'text-xs' }, () => `${value || 0} post(s)`);
        },
    },
];

const actions: TableAction[] = [
    {
        label: 'Editar',
        icon: Edit,
        variant: 'ghost',
        onClick: (row: Tag) => openEditModal(row),
    },
    {
        label: 'Excluir',
        icon: Trash2,
        variant: 'destructive',
        onClick: (row: Tag) => handleDelete(row),
    },
];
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

            <!-- Filters -->
            <FilterTags :filters="filters || {}" />

            <!-- Tags Table -->
            <DataTable
                :data="tags.data"
                :columns="columns"
                :actions="actions"
                :pagination="tags.meta"
                :links="tags.links"
            />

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
