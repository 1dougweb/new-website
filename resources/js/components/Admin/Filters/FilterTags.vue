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
    };
}

const props = defineProps<Props>();

const search = ref(props.filters.search || '');

const hasActiveFilters = computed(() => {
    return !!search.value;
});

const applyFilters = () => {
    const params: Record<string, string> = {};

    if (search.value) params.search = search.value;

    router.get('/admin/tags', params, {
        preserveState: true,
        preserveScroll: true,
    });
};

const clearFilters = () => {
    search.value = '';
    router.get('/admin/tags', {}, {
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
            <div class="grid gap-4 md:grid-cols-1">
                <div class="space-y-2">
                    <Label for="search">Buscar</Label>
                    <Input
                        id="search"
                        v-model="search"
                        placeholder="Buscar por nome..."
                        @keyup.enter="applyFilters"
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

