<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Badge } from '@/components/ui/badge';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Plus, Edit, Trash2, FolderTree } from 'lucide-vue-next';
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import CategoryTreeItem from '@/components/Admin/Categories/CategoryTreeItem.vue';
import FilterCategories from '@/components/Admin/Filters/FilterCategories.vue';

interface Category {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    parent_id: number | null;
    order: number;
    children?: Category[];
    parent?: Category;
}

interface Props {
    categories?: Category[];
    allCategories?: Category[];
    filters?: {
        search?: string;
        parent_id?: string;
    };
}

const props = withDefaults(defineProps<Props>(), {
    categories: () => [],
    allCategories: () => [],
});

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
    {
        title: 'Categorias',
        href: '/admin/categories',
    },
];

const showCreateModal = ref(false);
const editingCategory = ref<Category | null>(null);

const form = useForm({
    name: '',
    slug: '',
    description: '',
    parent_id: null as number | null,
    order: 0,
});

const openCreateModal = () => {
    editingCategory.value = null;
    form.reset();
    form.clearErrors();
    showCreateModal.value = true;
};

const openEditModal = (category: Category) => {
    editingCategory.value = category;
    form.name = category.name;
    form.slug = category.slug;
    form.description = category.description || '';
    form.parent_id = category.parent_id;
    form.order = category.order;
    form.clearErrors();
    showCreateModal.value = true;
};

const closeModal = () => {
    showCreateModal.value = false;
    editingCategory.value = null;
    form.reset();
    form.clearErrors();
};

const submit = () => {
    if (editingCategory.value) {
        form.put(`/admin/categories/${editingCategory.value.id}`, {
            onSuccess: () => {
                closeModal();
            },
        });
    } else {
        form.post('/admin/categories', {
            onSuccess: () => {
                closeModal();
            },
        });
    }
};

const handleDelete = (category: Category) => {
    if (confirm(`Tem certeza que deseja deletar a categoria "${category.name}"?`)) {
        router.delete(`/admin/categories/${category.id}`, {
            preserveScroll: true,
        });
    }
};

</script>

<template>
    <Head title="Categorias - Gerenciamento" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold">Categorias</h1>
                    <p class="text-sm text-neutral-600 dark:text-neutral-400">
                        Gerencie as categorias do blog
                    </p>
                </div>
                <Button @click="openCreateModal">
                    <Plus class="h-4 w-4" />
                    Nova Categoria
                </Button>
            </div>

            <!-- Filters -->
            <FilterCategories
                v-if="props.filters"
                :filters="props.filters"
                :categories="allCategories || []"
            />

            <!-- Categories List -->
            <Card>
                <CardHeader>
                    <CardTitle>Categorias</CardTitle>
                    <CardDescription>
                        Lista hierárquica de categorias
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="space-y-2">
                        <template v-if="categories && categories.length > 0">
                            <CategoryTreeItem
                                v-for="category in categories"
                                :key="category.id"
                                :category="category"
                                :all-categories="allCategories || []"
                                :level="0"
                                @edit="openEditModal"
                                @delete="handleDelete"
                            />
                        </template>
                        <p v-else class="text-sm text-neutral-500 p-4 text-center">
                            Nenhuma categoria cadastrada. Crie uma nova categoria para começar.
                        </p>
                    </div>
                </CardContent>
            </Card>

            <!-- Create/Edit Modal -->
            <Dialog :open="showCreateModal" @update:open="(val) => !val && closeModal()">
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>
                            {{ editingCategory ? 'Editar Categoria' : 'Nova Categoria' }}
                        </DialogTitle>
                        <DialogDescription>
                            {{ editingCategory ? 'Atualize as informações da categoria' : 'Preencha os dados para criar uma nova categoria' }}
                        </DialogDescription>
                    </DialogHeader>

                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <Label for="name" class="mb-2 block">Nome *</Label>
                            <Input
                                id="name"
                                v-model="form.name"
                                placeholder="Nome da categoria"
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
                                placeholder="Descrição da categoria"
                            />
                            <p v-if="form.errors.description" class="mt-1 text-sm text-destructive">
                                {{ form.errors.description }}
                            </p>
                        </div>

                        <div>
                            <Label for="parent_id" class="mb-2 block">Categoria Pai</Label>
                            <select
                                id="parent_id"
                                v-model="form.parent_id"
                                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50"
                            >
                                <option :value="null">Nenhuma (categoria raiz)</option>
                                <option
                                    v-for="cat in (allCategories || []).filter(c => !editingCategory || c.id !== editingCategory.id)"
                                    :key="cat.id"
                                    :value="cat.id"
                                >
                                    {{ cat.name }}
                                </option>
                            </select>
                            <p v-if="form.errors.parent_id" class="mt-1 text-sm text-destructive">
                                {{ form.errors.parent_id }}
                            </p>
                        </div>

                        <div>
                            <Label for="order" class="mb-2 block">Ordem</Label>
                            <Input
                                id="order"
                                v-model.number="form.order"
                                type="number"
                                min="0"
                            />
                            <p v-if="form.errors.order" class="mt-1 text-sm text-destructive">
                                {{ form.errors.order }}
                            </p>
                        </div>

                        <div class="flex justify-end gap-2">
                            <Button type="button" variant="outline" @click="closeModal">
                                Cancelar
                            </Button>
                            <Button type="submit" :disabled="form.processing">
                                {{ form.processing ? 'Salvando...' : (editingCategory ? 'Atualizar' : 'Criar') }}
                            </Button>
                        </div>
                    </form>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>
