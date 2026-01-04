<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { X } from 'lucide-vue-next';

interface Tag {
    id: number;
    name: string;
    slug: string;
}

interface Props {
    modelValue: number[];
    availableTags: Tag[];
    label?: string;
}

const props = withDefaults(defineProps<Props>(), {
    label: 'Tags',
});

const emit = defineEmits<{
    'update:modelValue': [value: number[]];
}>();

const inputValue = ref('');
const showSuggestions = ref(false);
const selectedTags = computed(() => {
    return props.availableTags.filter(tag => props.modelValue.includes(tag.id));
});

const filteredSuggestions = computed(() => {
    if (!inputValue.value.trim()) {
        return props.availableTags.filter(tag => !props.modelValue.includes(tag.id)).slice(0, 5);
    }
    const query = inputValue.value.toLowerCase();
    return props.availableTags
        .filter(tag => 
            !props.modelValue.includes(tag.id) &&
            (tag.name.toLowerCase().includes(query) || tag.slug.toLowerCase().includes(query))
        )
        .slice(0, 5);
});

const addTag = (tagId: number) => {
    if (!props.modelValue.includes(tagId)) {
        emit('update:modelValue', [...props.modelValue, tagId]);
    }
    inputValue.value = '';
    showSuggestions.value = false;
};

const removeTag = (tagId: number) => {
    emit('update:modelValue', props.modelValue.filter(id => id !== tagId));
};

const handleInput = (event: Event) => {
    const target = event.target as HTMLInputElement;
    inputValue.value = target.value;
    showSuggestions.value = true;
};

const handleKeyDown = (event: KeyboardEvent) => {
    if (event.key === 'Enter' && inputValue.value.trim()) {
        event.preventDefault();
        // Try to find matching tag
        const matchingTag = props.availableTags.find(
            tag => tag.name.toLowerCase() === inputValue.value.toLowerCase().trim()
        );
        if (matchingTag) {
            addTag(matchingTag.id);
        }
    } else if (event.key === 'Escape') {
        showSuggestions.value = false;
    }
};

const handleBlur = () => {
    // Delay to allow click on suggestion
    setTimeout(() => {
        showSuggestions.value = false;
    }, 200);
};
</script>

<template>
    <div class="space-y-2">
        <Label class="block mb-2">{{ label }}</Label>
        
        <!-- Selected Tags -->
        <div v-if="selectedTags.length > 0" class="flex flex-wrap gap-2 mb-2">
            <Badge
                v-for="tag in selectedTags"
                :key="tag.id"
                variant="secondary"
                class="flex items-center gap-1 pr-1"
            >
                <span>{{ tag.name }}</span>
                <button
                    type="button"
                    @click="removeTag(tag.id)"
                    class="ml-1 rounded-full hover:bg-neutral-300 dark:hover:bg-neutral-700 p-0.5 transition-colors"
                    aria-label="Remover tag"
                >
                    <X class="h-3 w-3" />
                </button>
            </Badge>
        </div>

        <!-- Input with suggestions -->
        <div class="relative">
            <Input
                :model-value="inputValue"
                placeholder="Digite para buscar ou adicionar tags..."
                @input="handleInput"
                @keydown="handleKeyDown"
                @focus="showSuggestions = true"
                @blur="handleBlur"
            />
            
            <!-- Suggestions dropdown -->
            <div
                v-if="showSuggestions && filteredSuggestions.length > 0"
                class="absolute z-50 w-full mt-1 bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-md shadow-lg max-h-48 overflow-auto"
            >
                <button
                    v-for="tag in filteredSuggestions"
                    :key="tag.id"
                    type="button"
                    class="w-full px-3 py-2 text-left text-sm hover:bg-neutral-100 dark:hover:bg-neutral-800 transition-colors flex items-center gap-2"
                    @mousedown.prevent
                    @click="addTag(tag.id)"
                >
                    <span>{{ tag.name }}</span>
                </button>
            </div>
        </div>

        <p v-if="availableTags.length === 0" class="text-sm text-neutral-500">
            Nenhuma tag disponível. Crie tags na página de gerenciamento de tags.
        </p>
    </div>
</template>

