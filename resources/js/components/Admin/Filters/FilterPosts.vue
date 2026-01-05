<script setup lang="ts">
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import { Search, X } from 'lucide-vue-next';

interface Props {
    filters: {
        search?: string;
        status?: string;
        date_from?: string;
        date_to?: string;
    };
}

const props = defineProps<Props>();

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');
const dateFrom = ref(props.filters.date_from || '');
const dateTo = ref(props.filters.date_to || '');

const hasActiveFilters = computed(() => {
    return !!(search.value || status.value || dateFrom.value || dateTo.value);
});

const applyFilters = () => {
    const params: Record<string, string> = {};

    if (search.value) params.search = search.value;
    if (status.value) params.status = status.value;
    if (dateFrom.value) params.date_from = dateFrom.value;
    if (dateTo.value) params.date_to = dateTo.value;

    router.get('/admin/blog', params, {
        preserveState: true,
        preserveScroll: true,
    });
};

const clearFilters = () => {
    search.value = '';
    status.value = '';
    dateFrom.value = '';
    dateTo.value = '';
    router.get('/admin/blog', {}, {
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
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <div class="space-y-2">
                    <Label for="search">Buscar</Label>
                    <Input
                        id="search"
                        v-model="search"
                        placeholder="Buscar por título..."
                        @keyup.enter="applyFilters"
                    />
                </div>

                <div class="space-y-2">
                    <Label for="status">Status</Label>
                    <select
                        id="status"
                        v-model="status"
                        class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <option value="">Todos os status</option>
                        <option value="draft">Rascunho</option>
                        <option value="published">Publicado</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <Label for="date_from">Data de publicação (de)</Label>
                    <Input
                        id="date_from"
                        v-model="dateFrom"
                        type="date"
                    />
                </div>

                <div class="space-y-2">
                    <Label for="date_to">Data de publicação (até)</Label>
                    <Input
                        id="date_to"
                        v-model="dateTo"
                        type="date"
                    />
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

