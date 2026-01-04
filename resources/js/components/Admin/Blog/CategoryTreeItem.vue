<script setup lang="ts">
import { computed, ref } from 'vue';
import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';
import { ChevronRight } from 'lucide-vue-next';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import CategoryTreeItem from './CategoryTreeItem.vue';

interface Category {
    id: number;
    name: string;
    slug: string;
    parent_id: number | null;
}

interface Props {
    category: Category;
    selectedIds: number[];
    allCategories: Category[];
    level?: number;
}

const props = withDefaults(defineProps<Props>(), {
    level: 0,
});

const emit = defineEmits<{
    toggle: [categoryId: number];
}>();

const isOpen = ref(true);

const children = computed(() => {
    return props.allCategories.filter(cat => cat.parent_id === props.category.id);
});

const hasChildren = computed(() => children.value.length > 0);

const isSelected = computed(() => props.selectedIds.includes(props.category.id));

const toggleCategory = () => {
    emit('toggle', props.category.id);
};
</script>

<template>
    <div>
        <div
            class="flex items-center space-x-2 rounded-md p-2 hover:bg-neutral-50 dark:hover:bg-neutral-900"
            :style="{ paddingLeft: (level * 1.5) + 'rem' }"
        >
            <Checkbox :checked="isSelected" @update:checked="toggleCategory" />
            <Label class="flex-1 cursor-pointer text-sm" @click="toggleCategory">
                {{ category.name }}
            </Label>
            <Collapsible v-if="hasChildren" v-model:open="isOpen" class="ml-auto">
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
                <CollapsibleContent class="ml-0">
                    <CategoryTreeItem
                        v-for="child in children"
                        :key="child.id"
                        :category="child"
                        :selected-ids="selectedIds"
                        :all-categories="allCategories"
                        :level="level + 1"
                        @toggle="$emit('toggle', $event)"
                    />
                </CollapsibleContent>
            </Collapsible>
        </div>
    </div>
</template>

