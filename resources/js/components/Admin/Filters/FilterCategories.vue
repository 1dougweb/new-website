<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import { Search, X } from 'lucide-vue-next';
import { computed } from 'vue';

interface Category {
    id: number;
    name: string;
    slug: string;
    parent_id: number | null;
}

interface Props {
    filters: {
        search?: string;
        parent_id?: string;
    };
    categories?: Category[];
}

const props = withDefaults(defineProps<Props>(), {
    categories: () => [],
});

const search = ref(props.filters.search || '');
const parentId = ref(props.filters.parent_id || '');

const hasActiveFilters = computed(() => {
    return !!(search.value || parentId.value);
});

const applyFilters = () => {
    const params: Record<string, string> = {};

    if (search.value) params.search = search.value;
    if (parentId.value) params.parent_id = parentId.value;

    router.get('/admin/categories', params, {
        preserveState: true,
        preserveScroll: true,
    });
};

const clearFilters = () => {
    search.value = '';
    parentId.value = '';
    router.get('/admin/categories', {}, {
        preserveState: true,
        preserveScroll: true,
    });
};
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle class="flex items-center gap-2">
                <Search class="size-5" />
                Filtros
            </CardTitle>
        </CardHeader>
        <CardContent class="space-y-4">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-2">
                    <Label for="search">Buscar</Label>
                    <Input
                        id="search"
                        v-model="search"
                        placeholder="Buscar por nome..."
                        @keyup.enter="applyFilters"
                    />
                </div>

                <div class="space-y-2">
                    <Label for="parent_id">Categoria pai</Label>
                    <select
                        id="parent_id"
                        v-model="parentId"
                        class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <option value="">Todas as categorias</option>
                        <option
                            v-for="category in categories"
                            :key="category.id"
                            :value="category.id.toString()"
                        >
                            {{ category.name }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div v-if="hasActiveFilters" class="text-sm text-muted-foreground">
                    Filtros ativos
                </div>
                <div v-else class="text-sm text-muted-foreground">
                    Nenhum filtro aplicado
                </div>
                <Button
                    v-if="hasActiveFilters"
                    variant="outline"
                    size="sm"
                    @click="clearFilters"
                >
                    <X class="mr-2 size-4" />
                    Limpar filtros
                </Button>
            </div>
        </CardContent>
    </Card>
</template>

