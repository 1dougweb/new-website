<script setup lang="ts">
import { computed } from 'vue';
import { Label } from '@/components/ui/label';
import CategoryTreeItem from './CategoryTreeItem.vue';

interface Category {
    id: number;
    name: string;
    slug: string;
    parent_id: number | null;
}

interface Props {
    modelValue: number[];
    categories: Category[];
    label?: string;
}

const props = withDefaults(defineProps<Props>(), {
    label: 'Categorias',
});

const emit = defineEmits<{
    'update:modelValue': [value: number[]];
}>();

// Get root categories
const rootCategories = computed(() => {
    return props.categories.filter(cat => cat.parent_id === null);
});

// Toggle category selection
const toggleCategory = (categoryId: number) => {
    const newValue = [...props.modelValue];
    const index = newValue.indexOf(categoryId);
    
    if (index > -1) {
        newValue.splice(index, 1);
    } else {
        newValue.push(categoryId);
    }
    
    emit('update:modelValue', newValue);
};
</script>

<template>
    <div class="space-y-2">
        <Label class="block mb-2">{{ label }}</Label>
        
        <div class="max-h-64 space-y-1 overflow-y-auto rounded-md border border-neutral-200 dark:border-neutral-800 p-2">
            <template v-if="rootCategories.length > 0">
                <CategoryTreeItem
                    v-for="category in rootCategories"
                    :key="category.id"
                    :category="category"
                    :selected-ids="modelValue"
                    :all-categories="categories"
                    :level="0"
                    @toggle="toggleCategory"
                />
            </template>
            <p v-else class="text-sm text-neutral-500 p-2">
                Nenhuma categoria disponível. Crie categorias na página de gerenciamento de categorias.
            </p>
        </div>
    </div>
</template>
