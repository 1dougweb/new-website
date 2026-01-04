<script setup lang="ts">
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { ChevronRight, Edit, Trash2 } from 'lucide-vue-next';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import CategoryTreeItem from './CategoryTreeItem.vue';

interface Category {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    parent_id: number | null;
    order: number;
}

interface Props {
    category: Category;
    allCategories: Category[];
    level?: number;
}

const props = withDefaults(defineProps<Props>(), {
    level: 0,
});

const emit = defineEmits<{
    edit: [category: Category];
    delete: [category: Category];
}>();

const isOpen = ref(true);

const children = computed(() => {
    return props.allCategories.filter(cat => cat.parent_id === props.category.id);
});

const hasChildren = computed(() => children.value.length > 0);

const handleEdit = () => {
    emit('edit', props.category);
};

const handleDelete = () => {
    emit('delete', props.category);
};
</script>

<template>
    <div>
        <div
            class="flex items-center justify-between rounded-md p-2 hover:bg-neutral-50 dark:hover:bg-neutral-900"
            :style="{ paddingLeft: (level * 1.5) + 'rem' }"
        >
            <div class="flex items-center gap-2 flex-1">
                <Collapsible v-if="hasChildren" v-model:open="isOpen" class="mr-2">
                    <CollapsibleTrigger as-child>
                        <button
                            type="button"
                            class="p-1 hover:bg-neutral-200 dark:hover:bg-neutral-800 rounded transition-colors"
                        >
                            <ChevronRight
                                class="h-4 w-4 transition-transform"
                                :class="{ 'rotate-90': isOpen }"
                            />
                        </button>
                    </CollapsibleTrigger>
                </Collapsible>
                <span v-else class="w-6"></span>
                <span class="font-medium">{{ category.name }}</span>
                <Badge v-if="category.parent_id" variant="outline" class="text-xs">
                    Subcategoria
                </Badge>
            </div>
            <div class="flex items-center gap-2">
                <Button variant="ghost" size="sm" @click="handleEdit">
                    <Edit class="h-4 w-4" />
                </Button>
                <Button variant="ghost" size="sm" @click="handleDelete">
                    <Trash2 class="h-4 w-4 text-destructive" />
                </Button>
            </div>
        </div>
        <Collapsible v-if="hasChildren" v-model:open="isOpen">
            <CollapsibleContent class="ml-0">
                <CategoryTreeItem
                    v-for="child in children"
                    :key="child.id"
                    :category="child"
                    :all-categories="allCategories"
                    :level="level + 1"
                    @edit="$emit('edit', $event)"
                    @delete="$emit('delete', $event)"
                />
            </CollapsibleContent>
        </Collapsible>
    </div>
</template>

