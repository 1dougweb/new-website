<script setup lang="ts">
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Button } from '@/components/ui/button';
import { Search, X } from 'lucide-vue-next';

interface Post {
    id: number;
    title: string;
}

interface Props {
    filters: {
        search?: string;
        status?: string;
        post_id?: string;
    };
    posts?: Post[];
}

const props = withDefaults(defineProps<Props>(), {
    posts: () => [],
});

const search = ref(props.filters.search || '');
const status = ref(props.filters.status || '');
const postId = ref(props.filters.post_id || '');

const hasActiveFilters = computed(() => {
    return !!(search.value || status.value || postId.value);
});

const applyFilters = () => {
    const params: Record<string, string> = {};

    if (search.value) params.search = search.value;
    if (status.value) params.status = status.value;
    if (postId.value) params.post_id = postId.value;

    router.get('/admin/comments', params, {
        preserveState: true,
        preserveScroll: true,
    });
};

const clearFilters = () => {
    search.value = '';
    status.value = '';
    postId.value = '';
    router.get('/admin/comments', {}, {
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
            <div class="grid gap-4 md:grid-cols-3">
                <div class="space-y-2">
                    <Label for="search">Buscar</Label>
                    <Input
                        id="search"
                        v-model="search"
                        placeholder="Buscar por conteúdo..."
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
                        <option value="pending">Pendente</option>
                        <option value="approved">Aprovado</option>
                        <option value="rejected">Rejeitado</option>
                        <option value="spam">Spam</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <Label for="post_id">Post</Label>
                    <select
                        id="post_id"
                        v-model="postId"
                        class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <option value="">Todos os posts</option>
                        <option
                            v-for="post in posts"
                            :key="post.id"
                            :value="post.id.toString()"
                        >
                            {{ post.title }}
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

